<?php

namespace App\Providers;

use App\Models\SecurityEvent;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('manage-users', function ($user) {
            return $user?->role?->name === 'admin';
        });

        Gate::define('view-analytics', function ($user) {
            return in_array($user?->role?->name, ['admin', 'security_analyst'], true);
        });

        Event::listen(Login::class, function (Login $event): void {
            $event->user->forceFill(['last_login_at' => now()])->save();

            SecurityEvent::create([
                'user_id' => $event->user->id,
                'event_type' => 'login_success',
                'success' => true,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => [
                    'guard' => $event->guard,
                ],
            ]);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            SecurityEvent::create([
                'user_id' => $event->user?->id,
                'event_type' => 'login_failed',
                'success' => false,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => [
                    'guard' => $event->guard,
                    'credentials' => array_key_exists('email', $event->credentials ?? []) ? ['email' => $event->credentials['email']] : null,
                ],
            ]);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            SecurityEvent::create([
                'user_id' => $event->user?->id,
                'event_type' => 'logout',
                'success' => true,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });
    }
}
