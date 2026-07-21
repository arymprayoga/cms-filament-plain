<?php

namespace App\Http\Middleware;

use App\Models\Domain;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class SetDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $domainSlug = $request->route('domainSlug');

        if (! $domainSlug) {
            return $next($request);
        }

        $domain = Cache::remember("domain:{$domainSlug}", now()->addHour(), fn () => Domain::withoutGlobalScope('domain')->where('slug', $domainSlug)->first());

        if (! $domain) {
            abort(404, 'Invalid domain.');
        }

        $request->attributes->set('current_domain', $domain);

        $response = $next($request);

        return $response;
    }
}
