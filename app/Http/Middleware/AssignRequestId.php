<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class AssignRequestId
{
    public const HEADER = 'X-Request-Id';

    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $requestId = $request->headers->get(self::HEADER)
            ?: (string) Str::uuid();

        $request->headers->set(
            self::HEADER,
            $requestId
        );

        $response = $next($request);

        $response->headers->set(
            self::HEADER,
            $requestId
        );

        return $response;
    }
}
