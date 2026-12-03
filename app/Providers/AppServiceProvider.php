<?php

namespace App\Providers;

use App\Models\Poll;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        View::composer('layouts.app', function ($view): void {
            $activePoll = null;
            if (Schema::hasTable('polls')) {
                $activePoll = Poll::with('options')->where('is_active', true)->latest()->first();
            }
            $view->with('activePoll', $activePoll);
        });
    }
}
