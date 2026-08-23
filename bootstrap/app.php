<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Database\QueryException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            if (!$request->is('api/*') && !$request->expectsJson()) {
                return null;
            }

            $status = Response::HTTP_INTERNAL_SERVER_ERROR;
            $message = 'Something went wrong';
            $errors = null;

            if ($e instanceof AuthenticationException) {
                $status = Response::HTTP_UNAUTHORIZED;
                $message = 'Unauthenticated';
            } elseif ($e instanceof AuthorizationException) {
                $status = Response::HTTP_FORBIDDEN;
                $message = 'This action is unauthorized';
            } elseif ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                $status = Response::HTTP_NOT_FOUND;
                $message = $e instanceof ModelNotFoundException ? 'Resource not found' : 'Endpoint not found';
            } elseif ($e instanceof ValidationException) {
                $status = Response::HTTP_UNPROCESSABLE_ENTITY;
                $message = 'Validation failed';
                $errors = $e->errors();
            } elseif ($e instanceof QueryException) {
                $status = Response::HTTP_INTERNAL_SERVER_ERROR;
                $message = config('app.debug') ? $e->getMessage() : 'Something went wrong';
            }

            return response()->json([
                'status' => 'error',
                'message' => $message,
                'errors' => $errors,
            ], $status);
        });
    })->create();
