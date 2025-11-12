<?php

use App\Exceptions\ConditionalRedirectException;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders()
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        // api: __DIR__.'/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        // channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(fn() => route('login'));
        $middleware->redirectUsersTo(AppServiceProvider::HOME);

        $middleware->prepend(\Omni\Log\Http\Middleware\AdditionalLogContext::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport([
            ConditionalRedirectException::class,
        ]);

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException|TokenMismatchException $e, Request $request) {
            if ($e instanceof TokenMismatchException || $e->getPrevious() instanceof TokenMismatchException) {
                if ($request->ajax()) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'You were inactive on the page for too long, so we could not process your request. Please refresh the page and try again.',
                    ], 500);
                }

                return redirect()->back()
                    ->withInput($request->except(['_token']))
                    ->withErrors('You were inactive on the page for too long, so we could not process your request. Please try again.');
            }
        });
    })->create();
