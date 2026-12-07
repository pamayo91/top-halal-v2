<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicaliseFrontController
{
    /**
     * Redirect only an explicit client request for index.php. Symfony can
     * otherwise retain it as the request base URL and Laravel would generate
     * a complete second public URL tree from route(), url() and asset().
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $this->explicitFrontControllerPath($request);

        if ($path !== null) {
            if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
                abort(404);
            }

            return redirect()->to($this->canonicalOrigin().$path.$this->querySuffix($request), 301);
        }

        if ($this->isConfiguredWwwHost($request)) {
            if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
                abort(404);
            }

            return redirect()->to($this->canonicalOrigin().$request->getRequestUri(), 301);
        }

        return $next($request);
    }

    private function explicitFrontControllerPath(Request $request): ?string
    {
        $requestTarget = $this->originalRequestTarget($request);
        $path = (string) (parse_url($requestTarget, PHP_URL_PATH) ?? '');
        $remaining = ltrim($path, '/');
        $matched = false;

        while (strtolower($remaining) === 'index.php' || str_starts_with(strtolower($remaining), 'index.php/')) {
            $matched = true;
            $remaining = ltrim(substr($remaining, strlen('index.php')), '/');
        }

        if (! $matched) {
            return null;
        }

        return $remaining === '' ? '/' : '/'.rtrim($remaining, '/');
    }

    private function originalRequestTarget(Request $request): string
    {
        $theRequest = (string) $request->server('THE_REQUEST', '');
        if (preg_match('/^[A-Z]+\s+([^\s]+)/', $theRequest, $matches) === 1) {
            return $matches[1];
        }

        return (string) $request->server('REQUEST_URI', $request->getRequestUri());
    }

    private function canonicalOrigin(): string
    {
        $url = (string) config('app.url');
        abort_unless(filter_var($url, FILTER_VALIDATE_URL), 500);

        return rtrim($url, '/');
    }

    private function querySuffix(Request $request): string
    {
        $query = $request->getQueryString();

        return $query === null || $query === '' ? '' : '?'.$query;
    }

    private function isConfiguredWwwHost(Request $request): bool
    {
        $configuredHost = strtolower((string) parse_url($this->canonicalOrigin(), PHP_URL_HOST));

        return $configuredHost !== '' && strtolower($request->getHost()) === 'www.'.$configuredHost;
    }
}
