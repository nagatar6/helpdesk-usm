<?php

namespace App\Providers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (! $this->app->environment('local')) {
            URL::forceScheme('https');
        }

        Gate::define('manage-ticket', function ($user, Ticket $ticket) {
            return (int) $user->id === (int) $ticket->user_id;
        });
    }
}
