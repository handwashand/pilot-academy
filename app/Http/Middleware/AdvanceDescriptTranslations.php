<?php

namespace App\Http\Middleware;

use App\Actions\TranslateLessonVideo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * On signed-in admin panel pages, moves Descript translations along after the
 * page has been sent (at most once a minute; see
 * TranslateLessonVideo::advanceInBackground). The server runs no queue worker
 * or scheduler, so without this a dub only moved while someone stayed on the
 * lesson pressing Check progress.
 */
class AdvanceDescriptTranslations
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user()?->isAdmin() || $request->user()?->isCreator()) {
            app(TranslateLessonVideo::class)->advanceInBackground();
        }

        return $response;
    }
}
