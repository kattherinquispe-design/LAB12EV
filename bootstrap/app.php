<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'autenticado' => \App\Http\Middleware\AuthenticateMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'usuario' => \App\Http\Middleware\UsuarioMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            if ($e instanceof HttpException && $e->getStatusCode() === 403) {
                return response()->view('errors.403', [
                    'exception' => $e,
                ], 403);
            }

            return null;
        });
    })->create();
