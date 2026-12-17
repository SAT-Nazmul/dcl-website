<?php

use App\Http\Middleware\EnsurePermission;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('reminders:send')->hourly();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');
        $middleware->alias([
            'permission' => EnsurePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson(),
        );

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            if ($request->is('enquiries') && $request->isMethod('post')) {
                $message = 'Too many messages were sent. Wait a minute and try again.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429);
                }

                return redirect()->back()
                    ->withInput()
                    ->with('form_error', $message);
            }

            if (! $request->is('admin/login')) {
                return null;
            }

            $message = 'Too many sign-in attempts. Wait a minute and try again.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 429);
            }

            return redirect()->route('login')
                ->withErrors(['email' => $message])
                ->withInput($request->only('email'));
        });
    })->create();
