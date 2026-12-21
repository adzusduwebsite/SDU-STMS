<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.unit-director', 'layouts.office-head', 'layouts.staff'], function ($view) {
            $user = auth()->user();
            $recipients = collect();

            if ($user) {
                if ($user->isDirector()) {
                    $recipients = User::with('office')
                        ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
                        ->where('status', User::STATUS_ACTIVE)
                        ->orderBy('name')
                        ->get(['id', 'name', 'role', 'office_id']);
                } elseif ($user->isOfficeHead()) {
                    $recipients = User::with('office')
                        ->where('office_id', $user->office_id)
                        ->where('role', User::ROLE_STAFF)
                        ->where('status', User::STATUS_ACTIVE)
                        ->orderBy('name')
                        ->get(['id', 'name', 'role', 'office_id']);
                }
            }

            $view->with('notificationRecipients', $recipients);
        });
    }
}
