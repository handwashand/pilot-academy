@extends('academy.layout')

@section('title', __t('academy.meta.lesson_title', ['lesson' => $lesson->translated('title')]))

@php
    $metaDescription = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($lesson->translated('summary') ?: $lesson->translated('content')))), 155)
        ?: ($course
            ? __t('academy.meta.lesson_description', ['lesson' => $lesson->translated('title'), 'course' => $course->translated('title')])
            : $lesson->translated('title'));
@endphp

@section('content')
    @php
        $isDone = in_array($lesson->id, $completed, true);
        $results = session('quiz_results', []);
        $passed = session('quiz_passed');
        $failed = session('quiz_failed');
    @endphp

    <div class="{{ $course ? 'grid lg:grid-cols-[1fr_280px] gap-6 lg:gap-8' : '' }}">
        {{-- Main column. min-w-0: a grid item otherwise grows to its widest
             content (a lesson table), which pushed phones 46px sideways. --}}
        <div class="min-w-0">
            @if($course)
                <a href="{{ route('academy.course', $course) }}" class="text-sm text-brand font-semibold"><span class="inline-block rtl:rotate-180">&larr;</span> {{ $course->translated('title') }}</a>
            @else
                <a href="{{ route('academy.tutorials') }}" class="text-sm text-brand font-semibold"><span class="inline-block rtl:rotate-180">&larr;</span> {{ __t('academy.tutorials.title') }}</a>
            @endif

            @if($course && (! $course->isPublished() || ! $lesson->isPublished()))
                <div class="mt-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <strong>{{ ! $lesson->isPublished() ? __t('academy.lesson.preview_lesson', ['status' => $lesson->statusLabel()]) : __t('academy.lesson.preview_course', ['status' => $course->statusLabel()]) }}</strong>
                    {{ __t('academy.lesson.admin_preview') }}
                </div>
            @elseif(! $course && ! $lesson->isPublished())
                <div class="mt-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <strong>{{ __t('academy.lesson.preview_lesson', ['status' => $lesson->statusLabel()]) }}</strong>
                    {{ __t('academy.lesson.admin_preview') }}
                </div>
            @endif

            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy mt-2">{{ $lesson->translated('title') }}</h1>
            @if($lesson->translated('summary'))
                <p class="text-slate-500 mt-1">{{ $lesson->translated('summary') }}</p>
            @endif
            @if($lesson->durationLabel())
                <p class="text-sm text-slate-400 mt-1">{{ $lesson->durationLabel() }}</p>
            @endif

            {{-- Videos, up to five, in the order the lesson lists them. Only
                 block-form PHP sections here — see the Blade trap in agents.md.
                 (Never write the directive's name in a Blade comment: the
                 compiler matches it before comments are removed.) --}}
            @php
                $videoEntries = $lesson->videoEntries();
                // One saved position per lesson, so only the first uploaded
                // video resumes where the student left off and remembers it.
                $resumeIndex = collect($videoEntries)->search(fn (array $entry): bool => ($entry['type'] ?? '') === 'upload' && filled($entry['video_path'] ?? null));
                // A reader of another language whose video has no dub or version
                // in it is told so, rather than left wondering why it is English.
                $videoLanguage = $lesson->contentLanguageCode();
                $languageNames = collect($locale['available'] ?? [])->pluck('native_name', 'code');
                $notInLanguage = app()->getLocale() !== $videoLanguage
                    ? __t('academy.lesson.video_not_in_language', [
                        'language' => $languageNames[app()->getLocale()] ?? strtoupper(app()->getLocale()),
                        'original' => $languageNames[$videoLanguage] ?? strtoupper($videoLanguage),
                    ])
                    : null;
            @endphp
            @if(! empty($videoEntries))
                @foreach($videoEntries as $videoIndex => $video)
                    @php
                        $type = $video['type'] ?? (filled($video['youtube_url'] ?? null) ? 'youtube' : 'upload');
                    @endphp

                    @if($type === 'upload' && filled($video['video_path'] ?? null))
                        @php
                            // Dubbed in the reader's language where Descript made one; ?audio=original goes back.
                            $dub = $dubs[$videoIndex] ?? null;
                            $playsDub = $dub && request('audio') !== 'original';
                            $videoUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($playsDub ? $dub->dub_path : $video['video_path']);
                            $remembersPosition = $videoIndex === $resumeIndex;
                        @endphp
                        <div class="mt-6 rounded-2xl overflow-hidden border border-slate-200 shadow-sm aspect-video bg-black">
                            {{-- Without the right, the browser's own "Download" entry is left out of the player menu. --}}
                            <video id="lesson-video-{{ $videoIndex }}" class="w-full h-full" controls playsinline preload="metadata"{!! $canDownloadVideos ? '' : ' controlsList="nodownload"' !!}>
                                <source src="{{ $videoUrl }}">
                                @foreach(($captionTracks[$videoIndex] ?? []) as $track)
                                    <track kind="captions" src="{{ $track['url'] }}" srclang="{{ $track['code'] }}" label="{{ $track['label'] }}"{{ $track['default'] ? ' default' : '' }}>
                                @endforeach
                                {{ __t('academy.lesson.no_video_support') }}
                            </video>
                        </div>

                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="text-xs text-slate-400" id="speed-label-{{ $videoIndex }}">{{ __t('academy.lesson.playback_speed') }}</span>
                            @foreach([['1', __t('academy.lesson.speed_normal')], ['1.25', '1.25×'], ['1.5', '1.5×'], ['2', '2×']] as [$rate, $caption])
                                <button type="button" data-speed="{{ $rate }}" data-video-index="{{ $videoIndex }}" aria-describedby="speed-label-{{ $videoIndex }}"
                                        class="inline-flex items-center h-11 px-3 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 active:bg-slate-100">
                                    {{ $caption }}
                                </button>
                            @endforeach
                            @if($dub)
                                <a href="{{ $playsDub ? url()->current().'?audio=original' : url()->current() }}"
                                   class="inline-flex items-center h-11 px-3 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 active:bg-slate-100">
                                    {{ __t($playsDub ? 'academy.lesson.original_audio' : 'academy.lesson.translated_audio') }}
                                </a>
                            @endif
                            @if($canDownloadVideos)
                                @php
                                    $downloadRoute = $course
                                        ? route('academy.lesson.video.download', [$course, $lesson, $videoIndex] + ($dub && ! $playsDub ? ['audio' => 'original'] : []))
                                        : route('academy.standalone.lesson.video.download', [$lesson, $videoIndex] + ($dub && ! $playsDub ? ['audio' => 'original'] : []));
                                @endphp
                                <a href="{{ $downloadRoute }}"
                                   class="inline-flex items-center h-11 px-3 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 active:bg-slate-100">
                                    {{ __t('academy.lesson.download_video') }}
                                </a>
                            @endif
                        </div>
                        @if(! $dub && $notInLanguage)
                            <p class="mt-2 text-sm text-slate-500" data-video-language-note>{{ $notInLanguage }}</p>
                        @endif

                        @php
                            $positionRoute = $remembersPosition
                                ? ($course
                                    ? route('academy.lesson.position', [$course, $lesson])
                                    : route('academy.standalone.lesson.position', $lesson))
                                : null;
                        @endphp

                        <script>
                            (function () {
                                var video = document.getElementById('lesson-video-{{ $videoIndex }}');
                                if (!video) return;

                                var startAt = {{ $remembersPosition ? (int) ($videoPosition ?? 0) : 0 }};
                                var saveUrl = @json($positionRoute);
                                var token = document.querySelector('meta[name="csrf-token"]');

                                if (startAt > 0) {
                                    video.addEventListener('loadedmetadata', function () {
                                        if (isFinite(video.duration) && startAt < video.duration - 15) {
                                            video.currentTime = startAt;
                                        }
                                    }, { once: true });
                                }

                                if (saveUrl && token) {
                                    var lastSaved = -1;
                                    var save = function () {
                                        var at = Math.floor(video.currentTime || 0);
                                        if (at === lastSaved) return;
                                        lastSaved = at;
                                        fetch(saveUrl, {
                                            method: 'POST',
                                            keepalive: true,
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': token.content,
                                            },
                                            body: JSON.stringify({ seconds: at }),
                                        }).catch(function () { /* losing a position is not worth an error */ });
                                    };

                                    video.addEventListener('timeupdate', function () {
                                        if (Math.floor(video.currentTime) % 10 === 0) save();
                                    });
                                    video.addEventListener('pause', save);
                                    window.addEventListener('pagehide', save);
                                }

                                function read(key) { try { return window.localStorage.getItem(key); } catch (e) { return null; } }
                                function write(key, value) { try { window.localStorage.setItem(key, value); } catch (e) {} }

                                var savedVolume = parseFloat(read('pa.video.volume'));
                                if (!isNaN(savedVolume) && savedVolume >= 0 && savedVolume <= 1) video.volume = savedVolume;
                                if (read('pa.video.muted') === '1') video.muted = true;

                                var savedRate = parseFloat(read('pa.video.rate'));
                                if (!isNaN(savedRate) && savedRate >= 0.5 && savedRate <= 2) video.playbackRate = savedRate;

                                video.addEventListener('volumechange', function () {
                                    write('pa.video.volume', video.volume);
                                    write('pa.video.muted', video.muted ? '1' : '0');
                                });

                                var buttons = document.querySelectorAll('[data-video-index="{{ $videoIndex }}"][data-speed]');
                                function mark() {
                                    buttons.forEach(function (button) {
                                        var on = parseFloat(button.dataset.speed) === video.playbackRate;
                                        button.setAttribute('aria-pressed', on ? 'true' : 'false');
                                        button.classList.toggle('bg-slate-100', on);
                                        button.classList.toggle('text-navy', on);
                                    });
                                }
                                buttons.forEach(function (button) {
                                    button.addEventListener('click', function () {
                                        video.playbackRate = parseFloat(button.dataset.speed);
                                        write('pa.video.rate', video.playbackRate);
                                        mark();
                                    });
                                });
                                video.addEventListener('ratechange', mark);
                                mark();
                            })();
                        </script>
                    @elseif($type === 'youtube' && filled($video['youtube_url'] ?? null))
                        @php
                            // The link added for the reader's language on the lesson form, if any;
                            // ?audio=original goes back to the original, as for an uploaded video.
                            $languageVersion = \App\Models\Lesson::languageVersion($video, app()->getLocale());
                            $playsVersion = $languageVersion && request('audio') !== 'original';
                            $youtubeId = \App\Models\Lesson::youtubeIdFrom($playsVersion ? $languageVersion['youtube_url'] : $video['youtube_url'])
                                ?? \App\Models\Lesson::youtubeIdFrom($video['youtube_url']);
                        @endphp
                        @if($youtubeId)
                            <div class="mt-6 rounded-2xl overflow-hidden border border-slate-200 shadow-sm aspect-video bg-black">
                                <iframe class="w-full h-full"
                                        src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?rel=0"
                                        title="{{ $lesson->translated('title') }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                            @if($languageVersion)
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <a href="{{ $playsVersion ? url()->current().'?audio=original' : url()->current() }}"
                                       class="inline-flex items-center h-11 px-3 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 active:bg-slate-100">
                                        {{ __t($playsVersion ? 'academy.lesson.original_audio' : 'academy.lesson.translated_audio') }}
                                    </a>
                                </div>
                            @elseif($notInLanguage)
                                <p class="mt-2 text-sm text-slate-500" data-video-language-note>{{ $notInLanguage }}</p>
                            @endif
                        @endif
                    @endif
                @endforeach
            @endif

            {{-- Transcript. Collapsed so it never buries the lesson, but present
                 in the page for anyone who cannot use the audio, wants to skim
                 rather than scrub, or uses Ctrl+F. --}}
            @if($lesson->translated('transcript'))
                <details class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <summary class="font-bold text-navy cursor-pointer">
                        {{ __t('academy.lesson.transcript') }}
                        <span class="text-sm font-medium text-slate-500">{{ __t('academy.lesson.transcript_hint') }}</span>
                    </summary>
                    <div class="transcript mt-4 text-slate-700">{{ $lesson->translated('transcript') }}</div>
                </details>
            @endif

            {{-- Lesson text --}}
            @if($lesson->translated('content'))
                <div class="prose-lesson mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    {!! $lesson->translated('content') !!}
                </div>
            @endif

            {{-- Documentation links --}}
            @if(! empty($lesson->doc_links))
                <div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-brand text-xl">📖</span>
                        <h2 class="text-xl font-extrabold text-navy">{{ __t('academy.lesson.documentation') }}</h2>
                    </div>
                    <p class="text-slate-500 text-sm mb-4">{{ __t('academy.lesson.documentation_intro') }}</p>
                    <ul class="space-y-2">
                        @foreach($lesson->doc_links as $link)
                            @if(! empty($link['url']) && ! empty($link['title']))
                                <li>
                                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                                       class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-200 text-slate-700 font-medium hover:bg-slate-50 hover:border-brand/40 active:bg-slate-100">
                                        <span class="text-slate-400 flex-none">↗</span>
                                        <span class="min-w-0 break-words">{{ $link['title'] }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Quiz --}}
            @if($lesson->questions->isNotEmpty())
                @php
                    $mode = $quiz['mode'] ?? 'open';
                    $timeup = session('quiz_timeup');
                    $showForm = in_array($mode, ['open', 'active'], true);
                    $secondsRemaining = $quiz['secondsRemaining'] ?? null;
                @endphp
                <div id="quiz" class="mt-8 scroll-mt-20 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center justify-between gap-2 mb-1 flex-wrap">
                        <div class="flex items-center gap-2">
                            <span class="text-violet-600 text-xl">❓</span>
                            <h2 class="text-xl font-extrabold text-navy">{{ __t('academy.lesson.knowledge_check') }}</h2>
                        </div>
                        @if($mode === 'active' && $secondsRemaining !== null)
                            <span id="quiz-timer" class="text-sm font-bold px-3 py-1.5 rounded-lg bg-slate-100 text-navy">
                                ⏱ <span id="quiz-countdown">--:--</span>
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-500 text-sm mb-2">{{ __t('academy.lesson.knowledge_intro') }}</p>

                    {{-- What the quiz costs, before it starts rather than after.
                         Attempts remaining is only known once someone is logged
                         in and the lesson sets limits. --}}
                    @php
                        // Block form, not @php(...): the inline form silently
                        // emitted an unterminated "<?php(" here and swallowed
                        // the rest of the template.
                        $questionCount = $lesson->questions->count();
                    @endphp
                    <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-5">
                        <span>{{ __tc('academy.lesson.questions', $questionCount) }}</span>
                        @if($lesson->quiz_time_limit_minutes)
                            <span aria-hidden="true">·</span>
                            <span>{{ __t('academy.lesson.time_limit_short', ['minutes' => $lesson->quiz_time_limit_minutes]) }}</span>
                        @endif
                        @if(($quiz['attemptsRemaining'] ?? null) !== null)
                            <span aria-hidden="true">·</span>
                            <span>{{ __tc('academy.common.attempts_left', $quiz['attemptsRemaining']) }}</span>
                        @elseif($lesson->quiz_max_attempts)
                            <span aria-hidden="true">·</span>
                            <span>{{ __tc('academy.lesson.max_attempts', $lesson->quiz_max_attempts) }}</span>
                        @endif
                    </div>

                    {{-- Status banners. role="status" so the result is announced
                         rather than left to the green tint and a ✓. --}}
                    @if($passed || $isDone)
                        <div role="status" class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-5 py-4 mb-5 flex items-center gap-3">
                            <span aria-hidden="true" class="w-8 h-8 rounded-full bg-ok text-white flex items-center justify-center flex-none">✓</span>
                            <div>
                                <div class="font-bold">{{ __t('academy.lesson.complete') }}</div>
                                <div class="text-sm text-green-700">{{ $next ? __t('academy.lesson.nice_work_next') : __t('academy.lesson.nice_work_done') }}</div>
                            </div>
                        </div>
                    @elseif($timeup)
                        <div role="status" class="rounded-xl bg-red-50 border border-eed-200 text-red-700 px-5 py-4 mb-5">
                            ⏱ <strong>{{ __t('academy.lesson.times_up') }}</strong> {{ __t('academy.lesson.times_up_body') }}
                        </div>
                    @elseif($failed)
                        <div role="status" class="rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 mb-5">
                            {{ __t('academy.lesson.unsuccessful') }}
                            @if(session('quiz_score'))
                                {{ __t('academy.lesson.score', ['score' => session('quiz_score')]) }}
                            @endif
                            —
                            @if($mode === 'open')
                                {{ __t('academy.lesson.marked_below') }}
                            @else
                                {{ __t('academy.lesson.review_and_retry') }}
                            @endif
                        </div>
                    @endif

                    @unless($passed || $isDone)
                        @if($mode === 'prestart')
                            {{-- Pre-start: warn about time and attempts --}}
                            <div class="rounded-xl bg-amber-50 border border-amber-200 text-amber-900 px-5 py-4 mb-5">
                                <div class="font-semibold mb-1">{{ __t('academy.common.before_you_start') }}</div>
                                <ul class="text-sm space-y-1 list-disc ps-5">
                                    @if($quiz['timeLimit'])
                                        <li><strong>{{ __t('academy.lesson.time_limit', ['minutes' => $quiz['timeLimit']]) }}</strong> {{ __t('academy.lesson.time_limit_body') }}</li>
                                    @endif
                                    @if($quiz['attemptsRemaining'] !== null)
                                        <li>{{ __tc('academy.common.you_have_attempts', $quiz['attemptsRemaining']) }}</li>
                                    @endif
                                    <li>{{ __t('academy.lesson.enough_time') }}</li>
                                </ul>
                            </div>
                            <form method="POST" action="{{ $course ? route('academy.quiz.start', [$course, $lesson]) : route('academy.standalone.quiz.start', $lesson) }}">
                                @csrf
                                <button class="w-full sm:w-auto rounded-lg bg-brand text-white font-semibold px-6 py-3 hover:bg-blue-700">
                                    {{ __t('academy.lesson.start_quiz') }}
                                </button>
                            </form>
                        @elseif($mode === 'exhausted')
                            <div class="rounded-xl bg-slate-100 border border-slate-200 text-slate-600 px-5 py-4">
                                <strong>{{ __t('academy.common.no_attempts_remaining') }}</strong> {{ __t('academy.lesson.used_all_attempts', ['count' => $quiz['maxAttempts']]) }}
                            </div>
                        @endif

                        @if($showForm)
                            <form method="POST" action="{{ $course ? route('academy.quiz', [$course, $lesson]) : route('academy.standalone.quiz', $lesson) }}" id="quiz-form" class="space-y-6">
                                @csrf
                                @foreach($lesson->questions as $qn => $question)
                                    @php
                                        $qResult = $mode === 'open' ? ($results[$question->id] ?? null) : null;
                                    @endphp
                                    @php($multiple = $question->type === \App\Models\Question::TYPE_MULTIPLE)
                                    <fieldset class="border border-slate-200 rounded-xl p-5">
                                        <legend class="px-2 font-semibold text-navy">
                                            {{ $qn + 1 }}. {{ $question->translated('prompt') }}
                                            {{-- Correctness was carried by colour and a glyph alone. --}}
                                            @if($qResult === true)
                                                <span class="text-ok" aria-hidden="true">✓</span><span class="vh">{{ __t('academy.lesson.correct') }}</span>
                                            @elseif($qResult === false)
                                                <span class="text-red-500" aria-hidden="true">✗</span><span class="vh">{{ __t('academy.lesson.incorrect') }}</span>
                                            @endif
                                        </legend>
                                        @if($multiple)
                                            <p class="px-2 text-xs text-slate-400 mb-1">{{ __t('academy.common.select_all') }}</p>
                                        @endif
                                        <div class="space-y-2 mt-2">
                                            @foreach($question->options as $option)
                                                @php($oldAnswer = (array) old("answers.{$question->id}", []))
                                                <label class="flex items-center gap-3 px-3 py-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50 active:bg-slate-100">
                                                    @if($multiple)
                                                        <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}"
                                                               class="text-brand w-4 h-4 flex-none rounded"
                                                               {{ $mode === 'open' && in_array((string) $option->id, $oldAnswer, true) ? 'checked' : '' }}>
                                                    @else
                                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                                                               class="text-brand w-4 h-4 flex-none"
                                                               {{ $mode === 'open' && (int) old("answers.{$question->id}") === $option->id ? 'checked' : '' }} required>
                                                    @endif
                                                    <span>{{ $option->translated('text') }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </fieldset>
                                @endforeach

                                <button class="w-full sm:w-auto rounded-lg bg-brand text-white font-semibold px-6 py-3 hover:bg-blue-700">
                                    {{ __t('academy.lesson.submit') }}
                                </button>
                            </form>

                            @if($mode === 'active' && $secondsRemaining !== null)
                                <script>
                                    (function () {
                                        var total = {{ (int) $secondsRemaining }};
                                        var out = document.getElementById('quiz-countdown');
                                        var badge = document.getElementById('quiz-timer');
                                        var form = document.getElementById('quiz-form');
                                        var done = false;
                                        function fmt(s) { var m = Math.floor(s / 60), x = s % 60; return m + ':' + (x < 10 ? '0' : '') + x; }
                                        function tick() {
                                            if (out) out.textContent = fmt(Math.max(0, total));
                                            if (badge && total <= 30) { badge.classList.remove('bg-slate-100', 'text-navy'); badge.classList.add('bg-red-100', 'text-red-700'); }
                                            if (total <= 0) { if (!done && form) { done = true; form.submit(); } return; }
                                            total--; setTimeout(tick, 1000);
                                        }
                                        tick();
                                    })();
                                </script>
                            @endif
                        @endif
                    @endunless
                </div>
            @endif

            {{-- Lesson nav --}}
            @if($course)
                <div class="flex justify-between gap-3 mt-8">
                    <div>
                        @if($prev)
                            <a href="{{ route('academy.lesson', [$course, $prev]) }}"
                               class="inline-block rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-600 hover:bg-white">
                                <span class="inline-block rtl:rotate-180">&larr;</span> {{ __t('academy.lesson.previous') }}
                            </a>
                        @endif
                    </div>
                    <div>
                        @if($next && ($passed || $isDone))
                            <a href="{{ route('academy.lesson', [$course, $next]) }}"
                               class="inline-block rounded-lg bg-navy text-white px-5 py-2.5 font-semibold hover:bg-slate-800">
                                {{ __t('academy.lesson.next_lesson') }} <span class="inline-block rtl:rotate-180">&rarr;</span>
                            </a>
                        @elseif(! $next && ($passed || $isDone))
                            @if($course->final_quiz_enabled && $certificate)
                                <a href="{{ route('certificates.index') }}"
                                   class="inline-block rounded-lg bg-ok text-white px-5 py-2.5 font-semibold hover:bg-green-700">
                                    {{ __t('academy.lesson.view_certificate') }} ✓
                                </a>
                            @elseif($course->final_quiz_enabled && $finalUnlocked)
                                <a href="{{ route('academy.final.show', $course) }}"
                                   class="inline-block rounded-lg bg-brand text-white px-5 py-2.5 font-semibold hover:bg-blue-700">
                                    {{ __t('academy.home.take_final') }} <span class="inline-block rtl:rotate-180">&rarr;</span>
                                </a>
                            @else
                                <a href="{{ route('academy.course', $course) }}"
                                   class="inline-block rounded-lg bg-ok text-white px-5 py-2.5 font-semibold hover:bg-green-700">
                                    {{ __t('academy.lesson.finish_course') }} ✓
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            @else
                <div class="mt-8">
                    <a href="{{ route('academy.tutorials') }}"
                       class="inline-block rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-600 hover:bg-white">
                        <span class="inline-block rtl:rotate-180">&larr;</span> {{ __t('academy.tutorials.title') }}
                    </a>
                </div>
            @endif
        </div>

        {{-- Sidebar: lesson list (course lessons only). min-w-0 for the same
             reason as the main column: its truncated titles would otherwise
             widen the one-column grid on a phone to the longest title. --}}
        @if($course)
            <aside class="min-w-0 lg:sticky lg:top-20 self-start">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-400 px-2 mb-2">{{ __t('academy.lesson.lessons') }}</div>
                    <ol class="space-y-1">
                        @foreach($lessons as $i => $l)
                            @php($lDone = in_array($l->id, $completed, true))
                            <li>
                                <a href="{{ route('academy.lesson', [$course, $l]) }}"
                                   @if($l->id === $lesson->id) aria-current="page" @endif
                                   class="flex items-center gap-3 px-2 py-2 rounded-lg text-sm {{ $l->id === $lesson->id ? 'bg-blue-50 text-brand font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                                    <span class="w-6 h-6 flex-none rounded-full flex items-center justify-center text-xs {{ $lDone ? 'bg-ok text-white' : 'bg-slate-100 text-slate-500' }}">
                                        <span aria-hidden="true">{{ $lDone ? '✓' : $i + 1 }}</span>
                                        @if($lDone)
                                            <span class="vh">{{ __t('academy.common.completed') }}</span>
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate">{{ $l->translated('title') }}</span>
                                        @if($l->durationLabel())
                                            <span class="block text-xs text-slate-400">{{ $l->durationLabel() }}</span>
                                        @endif
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>

                    @if($course->final_quiz_enabled)
                        @php($remaining = $lessons->whereNotIn('id', $completed)->count())
                        <div class="mt-2 pt-2 border-t border-slate-100">
                            @auth
                                @if($certificate)
                                    <a href="{{ route('certificates.index') }}"
                                       class="flex items-center gap-3 px-2 py-2.5 rounded-lg text-sm text-ok font-semibold hover:bg-green-50">
                                        <span class="w-6 h-6 flex-none rounded-full bg-ok text-white flex items-center justify-center text-xs">🎓</span>
                                        <span class="truncate">{{ __t('academy.lesson.certificate_ready') }}</span>
                                    </a>
                                @elseif($finalUnlocked)
                                    <a href="{{ route('academy.final.show', $course) }}"
                                       class="flex items-center gap-3 px-2 py-2.5 rounded-lg text-sm text-brand font-semibold bg-blue-50 hover:bg-blue-100">
                                        <span class="w-6 h-6 flex-none rounded-full bg-brand text-white flex items-center justify-center text-xs">★</span>
                                        <span class="truncate">{{ __t('academy.lesson.final_start') }}</span>
                                    </a>
                                @else
                                    <div class="flex items-center gap-3 px-2 py-2.5 rounded-lg text-sm text-slate-400">
                                        <span class="w-6 h-6 flex-none rounded-full bg-slate-100 flex items-center justify-center text-xs">🔒</span>
                                        <span class="min-w-0">{{ __t('academy.common.final_quiz') }} · <span class="text-slate-500 font-medium">{{ __tc('academy.lesson.final_lessons_left', $remaining) }}</span></span>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="flex items-center gap-3 px-2 py-2.5 rounded-lg text-sm text-slate-500 hover:bg-slate-50">
                                    <span class="w-6 h-6 flex-none rounded-full bg-slate-100 flex items-center justify-center text-xs">🔒</span>
                                    <span class="truncate">{{ __t('academy.lesson.final_login') }}</span>
                                </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </aside>
        @endif
    </div>
@endsection
