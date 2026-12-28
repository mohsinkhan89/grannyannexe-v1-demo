<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CanonicalRedirect
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) return $next($request);
        $original = parse_url($request->getRequestUri(), PHP_URL_PATH) ?: '/';
        $path = preg_replace('#^/index\.php(?:/|$)#', '/', $original);
        $path = rtrim($path, '/') ?: '/';
        $path = config('seo.redirects')[$path] ?? $path;
        $productionHost = in_array($request->getHost(), ['grannyannexecompany.co.uk', 'www.grannyannexecompany.co.uk'], true);
        $origin = $productionHost ? 'https://www.grannyannexecompany.co.uk' : $request->getSchemeAndHttpHost();
        if ($path !== $original || ($productionHost && (!$request->isSecure() || $request->getHost() !== 'www.grannyannexecompany.co.uk'))) {
            $query = $request->getQueryString();
            return redirect()->away($origin . $path . ($query ? '?' . $query : ''), 301);
        }
        return $next($request);
    }
}
