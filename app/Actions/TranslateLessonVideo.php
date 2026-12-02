<?php

namespace App\Actions;

use App\Models\Course;
use App\Models\DescriptImport;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\User;
use App\Models\VideoTranslation;
use App\Services\Descript\DescriptClient;
use App\Services\Descript\DescriptException;
use App\Services\Translator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Translates the speech in an uploaded lesson video through Descript, and keeps
 * what comes back. See docs/descript-integration.md.
 *
 * The rules that stop credits being spent twice:
 *
 *   1. A video is imported once — every language is made from that one copy.
 *   2. A language is translated once. Done is reused; in progress is left
 *      alone; only a failed one is tried again, and only when someone asks.
 *   3. What Descript returns is stored the moment it arrives.
 *   4. A transcript somebody wrote is never overwritten.
 *   5. One translation runs per video at a time, so the new composition can be
 *      told apart from the others.
 *
 * Nothing here needs a queue worker. Each advance moves a job one step and is
 * safe to repeat; the lesson page and `descript:sync` call it.
 */
class TranslateLessonVideo
{
    /** job_id while one request is starting a dub or a publish, so a second cannot. */
    private const JOB_STARTING = 'starting';

    public function __construct(private DescriptClient $client) {}

    public function enabled(): bool
    {
        return $this->client->enabled();
    }

    /**
     * The uploaded videos in a lesson, path => a name an editor recognises.
     * YouTube videos are left out: Descript imports a file, and a YouTube link
     * is not one.
     *
     * @return array<string, string>
     */
    public static function uploadedVideos(Lesson $lesson): array
    {
        return collect($lesson->videoEntries())
            ->filter(fn (array $entry): bool => ($entry['type'] ?? null) === 'upload' && filled($entry['video_path'] ?? null))
            ->mapWithKeys(fn (array $entry): array => [$entry['video_path'] => basename((string) $entry['video_path'])])
            ->all();
    }

    /**
     * The uploaded videos across a course's lessons that this person may send:
     * a lesson shared in from another product is theirs to translate only if the
     * product is.
     *
     * @return array<int, array{lesson: Lesson, path: string}>
     */
    public static function courseVideos(Course $course, ?User $by): array
    {
        $videos = [];

        foreach ($course->lessons()->with('course')->get() as $lesson) {
            if (! $by?->canManageLesson($lesson)) {
                continue;
            }

            foreach (array_keys(static::uploadedVideos($lesson)) as $path) {
                $videos[] = ['lesson' => $lesson, 'path' => $path];
            }
        }

        return $videos;
    }

    /**
     * Every language this lesson can be translated into: the active ones, less
     * the language it is written in.
     *
     * @return array<string, string> code => native name
     */
    public static function targetLanguages(Lesson $lesson): array
    {
        return app(Translator::class)->activeLanguages()
            ->reject(fn (Language $language): bool => $language->code === $lesson->contentLanguageCode())
            ->mapWithKeys(fn (Language $language): array => [$language->code => $language->native_name])
            ->all();
    }

    /**
     * Ask for translations of one video. Languages already done or under way
     * are not asked for again — that is the point of this class.
     *
     * @param  array<int, string>  $languages
     * @param  bool  $advance  false only for a whole course: record the requests, and let Check progress
     *                         and descript:sync start them a few at a time rather than in one web request.
     * @return array{requested: array<int, string>, done: array<int, string>, running: array<int, string>}
     */
    public function request(Lesson $lesson, string $videoPath, array $languages, ?User $by = null, bool $advance = true, string $kind = VideoTranslation::KIND_TRANSCRIPT): array
    {
        if (! array_key_exists($videoPath, static::uploadedVideos($lesson))) {
            throw new InvalidArgumentException('That video is not an uploaded video of this lesson.');
        }

        $allowed = array_keys(static::targetLanguages($lesson));
        $languages = array_values(array_intersect(array_unique($languages), $allowed));

        $import = DescriptImport::firstOrCreate(
            ['lesson_id' => $lesson->id, 'video_path' => $videoPath],
            [
                'file_size' => Storage::disk('public')->exists($videoPath) ? Storage::disk('public')->size($videoPath) : null,
                'source_language' => $lesson->contentLanguageCode(),
                'status' => DescriptImport::STATUS_PENDING,
            ],
        );

        // A failed import is tried again on request, like a failed translation.
        if ($import->status === DescriptImport::STATUS_FAILED) {
            $import->update(['status' => DescriptImport::STATUS_PENDING, 'job_id' => null, 'error' => null]);
        }

        $outcome = ['requested' => [], 'done' => [], 'running' => []];

        foreach ($languages as $code) {
            $row = VideoTranslation::firstOrCreate(
                ['descript_import_id' => $import->id, 'language' => $code, 'kind' => $kind === VideoTranslation::KIND_DUB ? VideoTranslation::KIND_DUB : VideoTranslation::KIND_TRANSCRIPT],
                ['lesson_id' => $lesson->id, 'status' => VideoTranslation::STATUS_PENDING, 'requested_by' => $by?->id],
            );

            if ($row->wasRecentlyCreated) {
                $outcome['requested'][] = $code;
            } elseif ($row->isDone()) {
                $outcome['done'][] = $code;
            } elseif ($row->status === VideoTranslation::STATUS_FAILED) {
                $row->update([
                    'status' => VideoTranslation::STATUS_PENDING,
                    'job_id' => null,
                    'composition_id' => null,
                    'compositions_before' => null,
                    'error' => null,
                    'requested_by' => $by?->id,
                ]);
                $outcome['requested'][] = $code;
            } else {
                $outcome['running'][] = $code;
            }
        }

        if ($advance && $outcome['requested'] !== []) {
            $this->advanceLesson($lesson);
        }

        return $outcome;
    }

    /**
     * Stop requests still under way. They are marked failed, saying who
     * cancelled them, so nothing more is asked of Descript for them, and
     * asking for that language again starts it afresh (see request()). A step
     * Descript is already running is not recalled; only the steps after it
     * are never started, which is where the dub's credits go.
     *
     * @param  Builder<VideoTranslation>  $rows  narrowed to the lesson or course and languages
     * @return int how many were cancelled
     */
    public function cancel(Builder $rows, ?User $by): int
    {
        return (clone $rows)->inFlight()->update([
            'status' => VideoTranslation::STATUS_FAILED,
            'error' => __t('admin_descript.cancel.cancelled_by', ['name' => $by?->name ?? '—']),
            'updated_at' => now(),
        ]);
    }

    /**
     * Make finished languages of one video again: their finished requests and
     * the files they saved are removed, and each language is asked for afresh
     * as a dub. This is the one way to spend credits twice on a language, so
     * it is a separate, deliberate action. Students get the original video
     * until the new dub is done.
     *
     * @param  array<int, string>  $languages
     * @return array{requested: array<int, string>, done: array<int, string>, running: array<int, string>}
     */
    public function remake(Lesson $lesson, string $videoPath, array $languages, ?User $by = null, bool $advance = true): array
    {
        $finished = VideoTranslation::query()
            ->where('lesson_id', $lesson->id)
            ->whereIn('language', $languages)
            ->where('status', VideoTranslation::STATUS_DONE)
            ->whereHas('descriptImport', fn ($query) => $query->where('video_path', $videoPath))
            ->get();

        foreach ($finished as $row) {
            foreach (array_filter([$row->dub_path, $row->subtitle_path]) as $path) {
                Storage::disk('public')->delete($path);
            }

            $row->delete();
        }

        return $this->request($lesson, $videoPath, $finished->pluck('language')->unique()->values()->all(), $by, $advance, VideoTranslation::KIND_DUB);
    }

    /** Move everything still in progress for one lesson along by a step. */
    public function advanceLesson(Lesson $lesson): void
    {
        VideoTranslation::query()
            ->where('lesson_id', $lesson->id)
            ->inFlight()
            ->orderBy('id')
            ->get()
            ->each(fn (VideoTranslation $translation) => $this->advance($translation));
    }

    /**
     * Move translations along after the current page has been sent, so nobody
     * waits on Descript or has to stay to press Check progress. Called from
     * every admin panel page (AdvanceDescriptTranslations) at most once a
     * minute, and with $lesson right after someone asks for a translation.
     * There is no queue worker or scheduler on the server; this is what
     * keeps a dub going while people use the panel.
     */
    public function advanceInBackground(?Lesson $lesson = null): void
    {
        if (! $this->enabled()) {
            return;
        }

        if ($lesson === null && ! Cache::add('descript:advancing', true, now()->addMinute())) {
            return;
        }

        defer(function () use ($lesson): void {
            // An upload can take a while; the visitor already has their page.
            // Web requests only: in the console (and PHPUnit, one process for
            // the whole suite) it would cap everything that runs afterwards.
            if (! app()->runningInConsole()) {
                @set_time_limit(300);
            }

            $deadline = microtime(true) + 60;

            $rows = VideoTranslation::query()
                ->inFlight()
                ->when($lesson, fn (Builder $query) => $query->where('lesson_id', $lesson->id))
                ->orderBy('id')
                ->get();

            foreach ($rows as $translation) {
                if (microtime(true) > $deadline) {
                    break;
                }

                $this->advance($translation->fresh());
            }
        });
    }

    /**
     * Move everything in progress, everywhere, along by a step.
     *
     * @return int how many were looked at
     */
    public function advanceAll(): int
    {
        $rows = VideoTranslation::query()->inFlight()->orderBy('id')->get();

        $rows->each(fn (VideoTranslation $translation) => $this->advance($translation));

        return $rows->count();
    }

    public function advance(VideoTranslation $translation): void
    {
        if (! $this->enabled() || ! $translation->isInFlight()) {
            return;
        }

        try {
            match ($translation->status) {
                VideoTranslation::STATUS_PENDING => $this->start($translation),
                VideoTranslation::STATUS_TRANSLATING => $this->checkTranslation($translation),
                VideoTranslation::STATUS_DUBBING => $this->dub($translation),
                VideoTranslation::STATUS_EXPORTING => $this->export($translation),
                default => null,
            };
        } catch (DescriptException $e) {
            $this->failed($translation, $e);
        }
    }

    public function advanceImport(DescriptImport $import): void
    {
        if (! $this->enabled()) {
            return;
        }

        try {
            match ($import->status) {
                DescriptImport::STATUS_PENDING => $this->startImport($import),
                DescriptImport::STATUS_IMPORTING => $this->checkImport($import),
                default => null,
            };
        } catch (DescriptException $e) {
            // Busy or briefly down: try again on the next advance.
            if ($this->isTransient($e)) {
                $import->update(['error' => $e->getMessage()]);

                return;
            }

            $import->update(['status' => DescriptImport::STATUS_FAILED, 'error' => $e->getMessage()]);
        }
    }

    private function start(VideoTranslation $translation): void
    {
        $import = $translation->descriptImport;

        if (! $import->isReady()) {
            $this->advanceImport($import);
            $import->refresh();

            if ($import->status === DescriptImport::STATUS_FAILED) {
                $translation->update(['status' => VideoTranslation::STATUS_FAILED, 'error' => $import->error]);
            }

            if (! $import->isReady()) {
                return;
            }
        }

        // Rule 5: one at a time per video.
        $busy = VideoTranslation::query()
            ->where('descript_import_id', $import->id)
            ->whereKeyNot($translation->id)
            ->whereIn('status', [VideoTranslation::STATUS_TRANSLATING, VideoTranslation::STATUS_DUBBING])
            ->exists();

        if ($busy) {
            return;
        }

        // This language may already be translated for this video (as subtitles,
        // or as a voice): use that composition instead of paying to translate
        // it again, and go straight to what this row still needs.
        $existing = VideoTranslation::query()
            ->where('descript_import_id', $import->id)
            ->where('language', $translation->language)
            ->whereKeyNot($translation->id)
            ->where('status', VideoTranslation::STATUS_DONE)
            ->whereNotNull('composition_id')
            ->value('composition_id');

        if ($existing !== null) {
            $next = $translation->isDub() ? VideoTranslation::STATUS_DUBBING : VideoTranslation::STATUS_EXPORTING;

            if ($this->claim($translation, VideoTranslation::STATUS_PENDING, $next)) {
                $translation->update(['composition_id' => $existing, 'job_id' => null, 'error' => null]);
                $translation->isDub() ? $this->dub($translation) : $this->export($translation);
            }

            return;
        }

        // Claim the row before spending anything: of two requests arriving
        // together, only one moves it out of pending, and only that one calls.
        if (! $this->claim($translation, VideoTranslation::STATUS_PENDING, VideoTranslation::STATUS_TRANSLATING)) {
            return;
        }

        $prompt = strtr((string) config('services.descript.translate_prompt'), [
            '{source}' => DescriptClient::ORIGINAL_COMPOSITION,
            '{language}' => $this->englishName($translation->language),
            '{name}' => $this->compositionName($translation),
        ]);

        try {
            $before = $this->compositionIds($import->project_id);
            $job = $this->client->agent($import->project_id, $prompt);
        } catch (DescriptException $e) {
            // Nothing was started, so a transient failure goes back in the queue.
            $translation->update(['status' => VideoTranslation::STATUS_PENDING]);

            throw $e;
        }

        $translation->update([
            'job_id' => $job['job_id'] ?? null,
            'compositions_before' => $before,
            'error' => null,
        ]);
    }

    /** Move a row from one status to another only if it is still in the first. */
    private function claim(VideoTranslation|DescriptImport $row, string $from, string $to): bool
    {
        $claimed = $row::query()->whereKey($row->getKey())->where('status', $from)->update(['status' => $to]) === 1;

        if ($claimed) {
            $row->status = $to;
            $row->syncOriginalAttribute('status');
        }

        return $claimed;
    }

    private function checkTranslation(VideoTranslation $translation): void
    {
        if (blank($translation->job_id)) {
            $translation->update(['status' => VideoTranslation::STATUS_FAILED, 'error' => __t('admin_descript.errors.translation_failed')]);

            return;
        }

        $job = $this->client->job((string) $translation->job_id);

        if (($job['job_state'] ?? null) === 'running') {
            return;
        }

        $result = $job['result'] ?? [];

        if (($job['job_state'] ?? null) !== 'stopped' || ($result['status'] ?? null) !== 'success') {
            $translation->update([
                'status' => VideoTranslation::STATUS_FAILED,
                'error' => $result['error_message'] ?? __t('admin_descript.errors.translation_failed'),
                'agent_response' => $result['agent_response'] ?? null,
            ]);

            return;
        }

        $compositionId = $this->findComposition($translation);

        if ($compositionId === null) {
            $translation->update([
                'status' => VideoTranslation::STATUS_FAILED,
                'error' => __t('admin_descript.errors.composition_not_found'),
                'agent_response' => $result['agent_response'] ?? null,
                'ai_credits_used' => (int) ($result['ai_credits_used'] ?? 0),
            ]);

            return;
        }

        $translation->update([
            'status' => $translation->isDub() ? VideoTranslation::STATUS_DUBBING : VideoTranslation::STATUS_EXPORTING,
            'composition_id' => $compositionId,
            // The translate job is finished with; from here job_id is the next
            // job's: the dub's, then the publish's.
            'job_id' => null,
            'agent_response' => $result['agent_response'] ?? null,
            'ai_credits_used' => (int) ceil((float) ($result['ai_credits_used'] ?? 0)),
        ]);

        $translation->refresh();
        $translation->isDub() ? $this->dub($translation) : $this->export($translation);
    }

    /**
     * Take the next job slot on a row: job_id null → a placeholder, atomically,
     * so of two requests arriving together only one goes on to call Descript.
     */
    private function claimJob(VideoTranslation $translation): bool
    {
        return VideoTranslation::query()
            ->whereKey($translation->getKey())
            ->where('status', $translation->status)
            ->whereNull('job_id')
            ->update(['job_id' => self::JOB_STARTING]) === 1;
    }

    /**
     * A dub: ask the agent to give the translated composition a voice, then
     * wait for it. One call starts it, later calls check it.
     */
    private function dub(VideoTranslation $translation): void
    {
        $import = $translation->descriptImport;

        if ($translation->job_id === self::JOB_STARTING) {
            return;
        }

        if ($translation->job_id === null) {
            if (! $this->claimJob($translation)) {
                return;
            }

            $prompt = strtr((string) config('services.descript.dub_prompt'), [
                '{source}' => DescriptClient::ORIGINAL_COMPOSITION,
                '{language}' => $this->englishName($translation->language),
                '{name}' => $this->compositionName($translation),
            ]);

            try {
                $job = $this->client->agent($import->project_id, $prompt);
            } catch (DescriptException $e) {
                $translation->update(['job_id' => null]);

                throw $e;
            }

            $translation->update(['job_id' => $job['job_id'] ?? null]);

            return;
        }

        $job = $this->client->job((string) $translation->job_id);

        if (($job['job_state'] ?? null) === 'running') {
            return;
        }

        $result = $job['result'] ?? [];

        if (($job['job_state'] ?? null) !== 'stopped' || ($result['status'] ?? null) !== 'success') {
            $translation->update([
                'status' => VideoTranslation::STATUS_FAILED,
                'error' => $result['error_message'] ?? __t('admin_descript.errors.dub_failed'),
            ]);

            return;
        }

        $translation->update([
            'status' => VideoTranslation::STATUS_EXPORTING,
            'job_id' => null,
            // What the agent said matters here: it names the voice it chose.
            'agent_response' => $result['agent_response'] ?? $translation->agent_response,
            'ai_credits_used' => $translation->ai_credits_used + (int) ceil((float) ($result['ai_credits_used'] ?? 0)),
        ]);

        $this->export($translation->refresh());
    }

    /**
     * Rule 3: store what comes back. Rule 4: never over a person's work.
     *
     * The translated words are not in Descript's transcript export (that returns
     * the original script — found on the live run). They are the subtitles of a
     * published page, so the composition is published once, privately and as
     * audio, and its WebVTT is stored. One call starts the publish, later calls
     * wait for it; the claim means two clicks cannot publish twice.
     */
    private function export(VideoTranslation $translation): void
    {
        $import = $translation->descriptImport;

        if ($translation->job_id === self::JOB_STARTING) {
            return;
        }

        if ($translation->job_id === null) {
            if (! $this->claimJob($translation)) {
                return;
            }

            try {
                // A dub is published with its picture: that file is the lesson video in this language.
                $job = $this->client->publish($import->project_id, (string) $translation->composition_id, withPicture: $translation->isDub());
            } catch (DescriptException $e) {
                $translation->update(['job_id' => null]);

                throw $e;
            }

            $translation->update(['job_id' => $job['job_id'] ?? null]);

            // Publishing takes a few seconds; the next check collects it.
            return;
        }

        $job = $this->client->job($translation->job_id);

        if (($job['job_state'] ?? null) !== 'stopped') {
            return;
        }

        $result = $job['result'] ?? [];
        $slug = ($result['status'] ?? null) === 'success' && filled($result['share_url'] ?? null)
            ? basename((string) parse_url((string) $result['share_url'], PHP_URL_PATH))
            : null;

        if (! $slug) {
            $translation->update([
                'status' => VideoTranslation::STATUS_FAILED,
                'error' => $result['error_message'] ?? __t('admin_descript.errors.translation_failed'),
            ]);

            return;
        }

        $vtt = trim((string) ($this->client->publishedProject($slug)['subtitles'] ?? ''));

        if ($translation->isDub()) {
            // A dub's first caption opens with the name of the voice Descript
            // chose ("Julien: Bienvenue…", seen on the live run). Not the lesson's words.
            $vtt = (string) preg_replace('/(-->[^\n]*\n)\p{Lu}[\p{L}\'’ .-]{0,30}: /u', '$1', $vtt, 1);
        }

        $text = VideoTranslation::textFromVtt($vtt);
        $disk = Storage::disk('public');
        $base = sprintf('video-translations/lesson-%d/%d-%s', $translation->lesson_id, $import->id, $translation->language);
        $dubPath = null;

        if ($translation->isDub()) {
            // The voice is the point of a dub: no file, no translation. The link
            // expires, so the file is fetched now and kept as the app's own.
            if (blank($result['download_url'] ?? null)) {
                $translation->update(['status' => VideoTranslation::STATUS_FAILED, 'error' => __t('admin_descript.errors.dub_failed')]);

                return;
            }

            $dubPath = $base.'-dub.'.(($result['media_type'] ?? null) === 'Audio' ? 'm4a' : 'mp4');
            $disk->makeDirectory(dirname($dubPath));
            $this->client->download((string) $result['download_url'], $disk->path($dubPath));
        } elseif ($text === '') {
            $translation->update([
                'status' => VideoTranslation::STATUS_FAILED,
                'error' => __t('admin_descript.errors.no_subtitles'),
            ]);

            return;
        }

        $subtitlePath = null;

        if ($text !== '') {
            $subtitlePath = $base.'.vtt';
            $disk->put($subtitlePath, $vtt."\n");
        }

        $translation->update([
            'status' => VideoTranslation::STATUS_DONE,
            'transcript' => $text !== '' ? $text : null,
            'subtitle_path' => $subtitlePath,
            'dub_path' => $dubPath,
            'error' => null,
            'completed_at' => now(),
        ]);

        $lesson = $translation->lesson;
        $language = app(Translator::class)->activeLanguage($translation->language);

        $alreadyWritten = $language && $lesson->contentTranslations()
            ->where('field', 'transcript')
            ->where('language_id', $language->id)
            ->exists();

        if ($text !== '' && ! $alreadyWritten) {
            $lesson->setTranslation('transcript', $translation->language, $text);
        }
    }

    private function startImport(DescriptImport $import): void
    {
        $lesson = $import->lesson;
        $disk = Storage::disk('public');

        if (! $disk->exists($import->video_path)) {
            throw new DescriptException(__t('admin_descript.errors.file_missing'), 0, 'file_missing');
        }

        $mediaName = basename($import->video_path);
        $projectName = Str::limit(sprintf('Lesson %d — %s', $lesson->id, $lesson->title), 120, '');

        // Descript fetches the file itself from a public address; PHP never
        // streams it. A local machine has no public address, so it uploads.
        $media = $this->canFetchFromUrl()
            ? ['url' => $disk->url($import->video_path)]
            : ['content_type' => $disk->mimeType($import->video_path) ?: 'video/mp4', 'file_size' => $disk->size($import->video_path)];

        $media['language'] = $import->source_language;

        // Rule 1, held under concurrency: whichever request claims the row is
        // the only one that imports.
        if (! $this->claim($import, DescriptImport::STATUS_PENDING, DescriptImport::STATUS_IMPORTING)) {
            return;
        }

        try {
            $job = $this->client->createImport($projectName, $mediaName, $media);
        } catch (DescriptException $e) {
            $import->update(['status' => DescriptImport::STATUS_PENDING]);

            throw $e;
        }

        $import->update([
            'job_id' => $job['job_id'] ?? null,
            'project_id' => $job['project_id'] ?? null,
            'error' => null,
        ]);

        $uploadUrl = $job['upload_urls'][$mediaName]['upload_url'] ?? null;

        if ($uploadUrl) {
            $this->client->upload($uploadUrl, $disk->path($import->video_path));
        }
    }

    private function checkImport(DescriptImport $import): void
    {
        if (blank($import->job_id)) {
            $import->update(['status' => DescriptImport::STATUS_FAILED, 'error' => __t('admin_descript.errors.import_failed')]);

            return;
        }

        $job = $this->client->job((string) $import->job_id);

        if (($job['job_state'] ?? null) === 'running') {
            return;
        }

        $result = $job['result'] ?? [];
        $mediaOk = collect($result['media_status'] ?? [])->contains(fn ($media): bool => ($media['status'] ?? null) === 'success');

        if (($job['job_state'] ?? null) === 'stopped' && in_array($result['status'] ?? null, ['success', 'partial'], true) && $mediaOk) {
            $import->update([
                'status' => DescriptImport::STATUS_READY,
                'media_seconds_used' => (int) ($result['media_seconds_used'] ?? 0),
                'error' => null,
            ]);

            return;
        }

        $import->update([
            'status' => DescriptImport::STATUS_FAILED,
            'error' => $result['error_message'] ?? __t('admin_descript.errors.import_failed'),
        ]);
    }

    /**
     * The composition the translation made: by the name it was asked to use,
     * and failing that, the only one that was not there before.
     */
    private function findComposition(VideoTranslation $translation): ?string
    {
        $compositions = $this->compositions($translation->descriptImport->project_id);
        $wanted = Str::lower($this->compositionName($translation));
        $isNamed = fn (array $c): bool => Str::lower(trim((string) ($c['name'] ?? ''))) === $wanted;

        // What appeared since the request started comes first: an older
        // translation of the same language must never be taken for this one.
        if ($translation->compositions_before !== null) {
            $new = $compositions->reject(fn (array $c): bool => in_array($c['id'] ?? null, $translation->compositions_before, true));

            if ($new->filter($isNamed)->count() === 1) {
                return (string) $new->filter($isNamed)->first()['id'];
            }

            if ($new->count() === 1) {
                return (string) $new->first()['id'];
            }
        }

        $named = $compositions->filter($isNamed);

        return $named->count() === 1 ? (string) $named->first()['id'] : null;
    }

    /** @return Collection<int, array{id: string, name?: string}> */
    private function compositions(string $projectId)
    {
        $project = $this->client->project($projectId);

        // A single project's shape is not yet confirmed on a live account;
        // the projects list wraps its rows in "data", so accept both.
        return collect($project['compositions'] ?? $project['data']['compositions'] ?? [])
            ->filter(fn ($c): bool => is_array($c) && filled($c['id'] ?? null))
            ->values();
    }

    /** @return array<int, string> */
    private function compositionIds(string $projectId): array
    {
        return $this->compositions($projectId)->pluck('id')->map(fn ($id): string => (string) $id)->all();
    }

    /**
     * The name the translated composition is given, and later looked up by.
     * It carries the request's id: a language made again would otherwise share
     * the old composition's name, and the voice instruction, which names it,
     * could dub the old one.
     */
    private function compositionName(VideoTranslation $translation): string
    {
        return 'Pilot Academy — '.$translation->language.' #'.$translation->id;
    }

    /** Descript is told the language in English, e.g. "Portuguese (Brazil)". */
    /** The language as the instructions to Descript name it (services.translation.language_names first). */
    private function englishName(string $code): string
    {
        return config("services.translation.language_names.{$code}")
            ?? app(Translator::class)->activeLanguage($code)?->name
            ?? strtoupper($code);
    }

    private function canFetchFromUrl(): bool
    {
        $host = (string) parse_url((string) config('app.url'), PHP_URL_HOST);

        return $host !== ''
            && ! in_array($host, ['localhost', '127.0.0.1', '0.0.0.0'], true)
            && ! Str::endsWith($host, ['.test', '.local', '.localhost']);
    }

    private function failed(VideoTranslation $translation, DescriptException $e): void
    {
        // Busy or briefly down: leave it where it is for the next advance.
        if ($this->isTransient($e)) {
            $translation->update(['error' => $e->getMessage()]);

            return;
        }

        $translation->update(['status' => VideoTranslation::STATUS_FAILED, 'error' => $e->getMessage()]);
    }

    private function isTransient(DescriptException $e): bool
    {
        return $e->status === 429 || $e->status >= 500 || $e->errorCode === 'connection';
    }
}
