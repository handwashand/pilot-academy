<?php

namespace Tests\Feature;

use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Lessons\Pages\EditLesson;
use App\Models\AiProvider;
use App\Models\Course;
use App\Models\DescriptImport;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\User;
use App\Models\VideoTranslation;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\PilotQuickStartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Translating a whole course: every lesson video through Descript, and the
 * course's and lessons' text through the chosen engine, in one window.
 */
class CourseTranslationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LanguageSeeder::class);
        $this->seed(PilotQuickStartSeeder::class);
        Storage::fake('public');
        Http::fake(function (Request $request) {
            if (str_contains($request->url(), 'api.openai.com')) {
                $texts = json_decode($request->data()['messages'][1]['content'], true);

                return Http::response(['choices' => [['message' => ['content' => json_encode(
                    collect($texts)->map(fn (string $text): string => '[gpt] '.$text)->all(),
                    JSON_UNESCAPED_UNICODE,
                )]]]]);
            }

            return Http::response(['error' => 'unexpected'], 500);
        });
    }

    /** The dotted path to the text node holding $text in a rich-editor state, or null. */
    private function pathTo(mixed $node, string $text, string $prefix = ''): ?string
    {
        if (is_object($node)) {
            $node = (array) $node;
        }

        if (! is_array($node)) {
            return null;
        }

        if (($node['text'] ?? null) === $text) {
            return ltrim($prefix.'.text', '.');
        }

        foreach ($node as $key => $child) {
            if ($found = $this->pathTo($child, $text, $prefix.'.'.$key)) {
                return $found;
            }
        }

        return null;
    }

    private function admin(string ...$rights): User
    {
        $admin = User::firstOrCreate(['email' => 'admin@pilot.local'], [
            'name' => 'Pilot Admin',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        foreach ($rights as $right) {
            $admin->permissions()->firstOrCreate(['permission' => $right]);
        }

        return $admin;
    }

    /** The seeded course, with a video in each of its first two lessons. */
    private function courseWithVideos(): Course
    {
        $course = Course::first();

        foreach ($course->lessons()->take(2)->get() as $i => $lesson) {
            Storage::disk('public')->put("lesson-videos/v{$i}.mp4", 'video');
            $lesson->update(['video_sources' => [['type' => 'upload', 'video_path' => "lesson-videos/v{$i}.mp4"]]]);
        }

        return $course;
    }

    private function descriptOn(): void
    {
        config(['services.descript.enabled' => true, 'services.descript.token' => 'tok']);
    }

    public function test_every_lesson_video_in_the_course_is_queued_for_each_language_and_nothing_is_sent(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();

        Livewire::actingAs($this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateCourseVideosWithDescript', data: ['languages' => ['fr', 'es'], 'confirmed' => true])
            ->assertHasNoActionErrors();

        $this->assertSame(2, DescriptImport::count(), 'One import per video.');
        $this->assertSame(4, VideoTranslation::count(), '2 videos × 2 languages.');
        $this->assertSame(4, VideoTranslation::where('status', VideoTranslation::STATUS_PENDING)->count());
        Http::assertNothingSent();
    }

    public function test_asking_again_queues_nothing_new(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();
        $editor = $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE);
        $data = ['languages' => ['fr'], 'confirmed' => true];

        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateCourseVideosWithDescript', data: $data);
        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateCourseVideosWithDescript', data: $data);

        $this->assertSame(2, VideoTranslation::count());
    }

    public function test_the_acknowledgement_is_required(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();

        Livewire::actingAs($this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateCourseVideosWithDescript', data: ['languages' => ['fr'], 'confirmed' => false])
            ->assertHasActionErrors(['confirmed']);

        $this->assertSame(0, VideoTranslation::count());
    }

    // --- Cancelling (owner's request, 2026-11-26: one language first, the rest later) ---

    private function queue(Course $course, User $editor, array $languages): void
    {
        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateCourseVideosWithDescript', data: ['languages' => $languages, 'confirmed' => true])
            ->assertHasNoActionErrors();
    }

    public function test_cancelling_a_language_on_the_course_stops_only_that_language(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();
        $editor = $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE);
        $this->queue($course, $editor, ['pt', 'es']);

        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionVisible('cancelDescriptCourseTranslations')
            ->callAction('cancelDescriptCourseTranslations', data: ['languages' => ['es']])
            ->assertHasNoActionErrors();

        $this->assertSame(2, VideoTranslation::where('language', 'es')->where('status', VideoTranslation::STATUS_FAILED)->count());
        $this->assertStringContainsString('Pilot Admin', (string) VideoTranslation::where('language', 'es')->value('error'));
        $this->assertSame(2, VideoTranslation::where('language', 'pt')->where('status', VideoTranslation::STATUS_PENDING)->count());
        Http::assertNothingSent();
    }

    public function test_a_cancelled_language_can_be_asked_for_again_later(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();
        $editor = $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE);
        $this->queue($course, $editor, ['es']);
        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('cancelDescriptCourseTranslations', data: ['languages' => ['es']]);

        $this->queue($course, $editor, ['es']);

        $this->assertSame(2, VideoTranslation::where('language', 'es')->where('status', VideoTranslation::STATUS_PENDING)->count());
        $this->assertSame(2, VideoTranslation::count(), 'The same rows start again; nothing is duplicated.');
    }

    public function test_one_lesson_can_cancel_its_own_and_leaves_other_lessons_alone(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();
        $editor = $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE);
        $this->queue($course, $editor, ['es']);
        $lesson = $course->lessons()->first();

        Livewire::actingAs($editor)->test(EditLesson::class, ['record' => $lesson->getRouteKey()])
            ->callAction('cancelDescriptTranslations', data: ['languages' => ['es']])
            ->assertHasNoActionErrors();

        $this->assertSame(VideoTranslation::STATUS_FAILED, VideoTranslation::where('lesson_id', $lesson->id)->value('status'));
        $this->assertSame(1, VideoTranslation::where('status', VideoTranslation::STATUS_PENDING)->count());
    }

    public function test_cancel_needs_the_right_and_something_under_way(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();

        Livewire::actingAs($this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('cancelDescriptCourseTranslations');

        $this->queue($course, $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE), ['es']);
        $plain = User::create(['name' => 'Other Admin', 'email' => 'other@pilot.local', 'password' => 'password', 'role' => User::ROLE_ADMIN]);

        Livewire::actingAs($plain)
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('cancelDescriptCourseTranslations');
    }

    public function test_the_course_button_needs_the_right_and_a_video(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('translateCourseVideosWithDescript');
    }

    public function test_the_whole_course_button_needs_its_own_right_on_top_of_descripts(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();

        // One video at a time is the normal way (2026-12-02).
        Livewire::actingAs($this->admin(User::PERMISSION_DESCRIPT_TRANSLATE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('translateCourseVideosWithDescript');
    }

    public function test_a_course_without_uploaded_videos_has_no_video_button(): void
    {
        $this->descriptOn();
        $course = Course::first();

        Livewire::actingAs($this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('translateCourseVideosWithDescript');
    }

    public function test_check_progress_on_a_course_shows_only_while_something_is_under_way(): void
    {
        $this->descriptOn();
        $course = $this->courseWithVideos();
        $editor = $this->admin(User::PERMISSION_DESCRIPT_TRANSLATE, User::PERMISSION_DESCRIPT_COURSE);

        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionHidden('checkDescriptCourseProgress')
            ->callAction('translateCourseVideosWithDescript', data: ['languages' => ['fr'], 'confirmed' => true]);

        Livewire::actingAs($editor)->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertActionVisible('checkDescriptCourseProgress');
    }

    public function test_the_whole_course_is_saved_from_one_window(): void
    {
        $course = Course::first();
        $lesson = $course->lessons()->first();

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateWholeCourse', data: [
                'scope' => 'whole',
                'language' => 'fr',
                'engine' => 'manual',
                'course' => ['title' => 'Démarrage rapide', 'description' => 'Tout pour commencer.'],
                "lesson_{$lesson->id}" => ['title' => 'Première leçon'],
            ])
            ->assertHasNoActionErrors();

        $this->assertSame('Démarrage rapide', $course->fresh()->translated('title', 'fr'));
        $this->assertSame('Première leçon', $lesson->fresh()->translated('title', 'fr'));
        $this->assertSame($course->title, $course->fresh()->translated('title', 'es'), 'Another language is untouched.');
    }

    /**
     * Production, 2026-11-24: saving the whole-course window failed with
     * MaxNestingDepthExceededException when a lesson had a list inside a list.
     * The editor sends each change by its full path, well past ten levels.
     */
    public function test_the_whole_course_saves_with_a_list_inside_a_list(): void
    {
        $course = Course::first();
        $lesson = $course->lessons()->first();
        $lesson->update(['content' => '<ul><li><p>One</p><ul><li><p>Two</p></li></ul></li></ul>']);
        // A draft already in the box, as after DeepL, ChatGPT or DeepSeek filled it.
        $lesson->setTranslation('content', 'fr', '<ul><li><p>Un</p><ul><li><p>Two</p></li></ul></li></ul>');

        $component = Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->mountAction('translateWholeCourse')
            ->setActionData(['scope' => 'whole', 'language' => 'fr', 'engine' => 'manual'])
            ->goToNextWizardStep();

        // The editor's own path to "Two", exactly as the browser sends it.
        $root = "mountedActions.0.data.lesson_{$lesson->id}.content";
        $path = $this->pathTo($component->get($root), 'Two');
        $this->assertNotNull($path);
        $this->assertGreaterThan(10, substr_count("{$root}.{$path}", '.') + 1, 'The path must be deeper than the old limit.');

        $component->set("{$root}.{$path}", 'Deux')
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertStringContainsString('Deux', (string) $lesson->fresh()->translated('content', 'fr'));
    }

    public function test_drafting_the_whole_course_sends_all_empty_boxes_together_and_stores_nothing(): void
    {
        $row = AiProvider::for('chatgpt');
        $row->fill(['enabled' => true, 'api_key' => 'sk-test'])->save();
        $course = Course::first();
        $lesson = $course->lessons()->first();
        // One box is already written by a person: it must not go out.
        $course->setTranslation('title', 'fr', 'Écrit par une personne');

        $component = Livewire::actingAs($this->admin(User::PERMISSION_AI_TRANSLATE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->mountAction('translateWholeCourse')
            ->setActionData(['scope' => 'whole', 'language' => 'fr', 'engine' => 'translateWithChatgpt'])
            ->goToNextWizardStep();

        $component->assertSet('mountedActions.0.data.course.title', 'Écrit par une personne');
        $component->assertSet("mountedActions.0.data.lesson_{$lesson->id}.title", '[gpt] '.$lesson->title);

        Http::assertSent(fn (Request $request): bool => ! str_contains($request->data()['messages'][1]['content'], 'course.title'));
        $this->assertSame(1, $course->contentTranslations()->count(), 'Only the person’s own text is stored.');
        $this->assertNull(Lesson::find($lesson->id)->contentTranslations()->first());
    }

    /** The whole course takes in each lesson's quiz and the final quiz, answers included. */
    public function test_the_whole_course_includes_lesson_quizzes_and_the_final_quiz(): void
    {
        $course = Course::first();
        $lesson = $course->lessons()->first();
        $lessonQuestion = $lesson->questions()->create(['prompt' => 'Where are GeoZones drawn?', 'type' => Question::TYPE_SINGLE]);
        $lessonOption = $lessonQuestion->options()->create(['text' => 'On the map', 'is_correct' => true]);
        $final = Question::create(['prompt' => 'What does a report show?', 'type' => Question::TYPE_SINGLE]);
        $finalOption = $final->options()->create(['text' => 'History', 'is_correct' => true]);
        $course->finalQuestions()->attach($final->id);

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateWholeCourse', data: [
                'scope' => 'whole',
                'language' => 'fr',
                'engine' => 'manual',
                "question_{$lessonQuestion->id}" => ['prompt' => 'Où dessine-t-on les GeoZones ?'],
                "option_{$lessonOption->id}" => ['text' => 'Sur la carte'],
                "question_{$final->id}" => ['prompt' => 'Que montre un rapport ?'],
                "option_{$finalOption->id}" => ['text' => 'L’historique'],
            ])
            ->assertHasNoActionErrors();

        $this->assertSame('Où dessine-t-on les GeoZones ?', $lessonQuestion->fresh()->translated('prompt', 'fr'));
        $this->assertSame('Sur la carte', $lessonOption->fresh()->translated('text', 'fr'));
        $this->assertSame('Que montre un rapport ?', $final->fresh()->translated('prompt', 'fr'));
        $this->assertSame('L’historique', $finalOption->fresh()->translated('text', 'fr'));
    }

    /** "This course" is the course's own title and description, nothing else. */
    public function test_the_course_only_choice_leaves_the_lessons_alone(): void
    {
        $course = Course::first();
        $lesson = $course->lessons()->first();

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateWholeCourse', data: [
                'scope' => 'course',
                'language' => 'fr',
                'engine' => 'manual',
                'course' => ['title' => 'Démarrage rapide'],
                "lesson_{$lesson->id}" => ['title' => 'Ignorée'],
            ])
            ->assertHasNoActionErrors();

        $this->assertSame('Démarrage rapide', $course->fresh()->translated('title', 'fr'));
        $this->assertNull(Lesson::find($lesson->id)->contentTranslations()->first());
    }

    /** Every language at once: drafted and saved into empty boxes, a person's text kept. */
    public function test_all_languages_at_once_saves_drafts_into_every_language(): void
    {
        AiProvider::for('chatgpt')->fill(['enabled' => true, 'api_key' => 'sk-test'])->save();
        $course = Course::first();
        $course->setTranslation('title', 'fr', 'Écrit par une personne');

        Livewire::actingAs($this->admin(User::PERMISSION_AI_TRANSLATE))
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateWholeCourse', data: [
                'scope' => 'course',
                'engine' => 'translateWithChatgpt',
                'language' => '*all',
            ])
            ->assertHasNoActionErrors();

        $course = $course->fresh();
        $this->assertSame('Écrit par une personne', $course->translated('title', 'fr'), 'A person’s text is kept.');
        $this->assertSame('[gpt] '.$course->description, $course->translated('description', 'fr'), 'The empty French box is drafted.');

        foreach (['ru', 'es', 'pt', 'ar'] as $code) {
            $this->assertSame('[gpt] '.$course->title, $course->translated('title', $code), "Drafted into {$code}.");
        }
    }

    public function test_all_languages_at_once_needs_an_engine(): void
    {
        $course = Course::first();

        Livewire::actingAs($this->admin())
            ->test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->callAction('translateWholeCourse', data: [
                'scope' => 'course',
                'engine' => 'manual',
                'language' => '*all',
            ])
            ->assertHasActionErrors(['language']);

        $this->assertSame(0, $course->contentTranslations()->count());
    }
}
