<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApiRequest = fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();

        $exceptions->shouldRenderJsonWhen($isApiRequest);

        $exceptions->render(function (ValidationException $e, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Data yang dikirim tidak valid. Periksa kembali isian Anda.',
                    'errors' => $e->errors(),
                ], 422);
            }

            return null;
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Sesi login Anda tidak valid atau sudah kedaluwarsa. Silakan masuk kembali.',
                ], 401);
            }

            return null;
        });

        $exceptions->render(function (AuthorizationException|AccessDeniedHttpException $e, Request $request) use ($isApiRequest) {
            $message = $e->getMessage();
            $defaultMessage = 'Anda tidak memiliki izin untuk melakukan tindakan ini.';

            if (! $message || str_contains(strtolower($message), 'unauthorized') || str_contains(strtolower($message), 'forbidden')) {
                $message = $defaultMessage;
            }

            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => $message,
                ], 403);
            }

            return null;
        });

        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Data atau endpoint yang dicari tidak ditemukan.',
                ], 404);
            }

            return null;
        });

        $exceptions->render(function (ThrottleRequestsException|TooManyRequestsHttpException $e, Request $request) use ($isApiRequest) {
            $retryAfter = (int) ($e->getHeaders()['Retry-After'] ?? 60);
            $message = "Terlalu banyak percobaan. Silakan tunggu {$retryAfter} detik lalu coba lagi.";

            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => $message,
                ], 429, $e->getHeaders());
            }

            if ($request->header('X-Inertia')) {
                Inertia::flash('toast', [
                    'type' => 'error',
                    'message' => $message,
                ]);

                return back()->withErrors([
                    'email' => $message,
                ]);
            }

            return null;
        });

        $exceptions->render(function (HttpException $e, Request $request) use ($isApiRequest) {
            if ($e->getStatusCode() === 419 && ! $isApiRequest($request)) {
                Inertia::flash('toast', [
                    'type' => 'warning',
                    'message' => 'Sesi halaman telah berakhir. Silakan muat ulang dan coba lagi.',
                ]);

                return back();
            }

            return null;
        });

        $exceptions->render(function (Throwable $e, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request) && ! config('app.debug')) {
                return response()->json([
                    'message' => 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.',
                ], 500);
            }

            return null;
        });
    })->create();
