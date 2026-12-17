<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisits
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $contentType = strtolower((string) $response->headers->get('Content-Type'));

        if (
            ! $request->isMethod('GET')
            || ! $response->isSuccessful()
            || ! str_contains($contentType, 'text/html')
            || $request->user()?->is_admin
            || $this->isAutomatedRequest($request)
        ) {
            return $response;
        }

        $now = now('Africa/Dar_es_Salaam');
        $visitorId = $request->cookie('ahadun_visitor');
        $isNewVisitor = ! is_string($visitorId) || ! Str::isUuid($visitorId);

        if ($isNewVisitor) {
            $visitorId = (string) Str::uuid();
        }

        $visitorHash = hash_hmac('sha256', $visitorId, (string) config('app.key'));

        if ($isNewVisitor) {
            Cookie::queue(Cookie::forever(
                'ahadun_visitor',
                $visitorId,
                '/',
                config('session.domain'),
                $request->isSecure() || (bool) config('session.secure'),
                true,
                false,
                'lax',
            ));
        }

        try {
            DB::table('site_visits')->upsert(
                [[
                    'visitor_hash' => $visitorHash,
                    'visit_date' => $now->toDateString(),
                    'page_views' => 1,
                    'created_at' => $now->copy()->utc(),
                    'updated_at' => $now->copy()->utc(),
                ]],
                ['visitor_hash', 'visit_date'],
                [
                    'page_views' => DB::raw('page_views + 1'),
                    'updated_at' => $now->copy()->utc(),
                ],
            );
        } catch (QueryException $exception) {
            report($exception);
        }

        return $response;
    }

    private function isAutomatedRequest(Request $request): bool
    {
        return preg_match('/bot|crawler|spider|slurp|preview/i', $request->userAgent() ?? '') === 1;
    }
}
