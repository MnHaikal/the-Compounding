<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);
        View::share('cspNonce', $nonce);

        /** @var Response $response */
        $response = $next($request);

        $isViteHot = app()->environment('local') && file_exists(public_path('hot'));
        $viteOrigins = '';
        if ($isViteHot) {
            $hotUrl = trim((string) @file_get_contents(public_path('hot')));
            $hotHost = parse_url($hotUrl, PHP_URL_HOST);
            $hotPort = parse_url($hotUrl, PHP_URL_PORT);
            $origins = [
                'http://127.0.0.1:5173',
                'http://localhost:5173',
                'http://[::1]:5173',
                'ws://127.0.0.1:5173',
                'ws://localhost:5173',
                'ws://[::1]:5173',
            ];
            if ($hotHost) {
                $hostAuthority = $hotPort ? "{$hotHost}:{$hotPort}" : $hotHost;
                $origins[] = "http://{$hostAuthority}";
                $origins[] = "ws://{$hostAuthority}";
            }
            $viteOrigins = ' ' . implode(' ', array_unique($origins));
        }

        $cspDirectives = [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'{$viteOrigins}",
            "style-src 'self' 'unsafe-inline'{$viteOrigins}",
            "img-src 'self' data: blob:",
            "font-src 'self' data:{$viteOrigins}",
            "connect-src 'self'{$viteOrigins}",
            "frame-ancestors 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives));
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=(), usb=(), interest-cohort=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->remove('X-Powered-By');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
