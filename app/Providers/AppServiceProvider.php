<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Models\DocumentRequest;
use App\Models\Student;
use App\Policies\DocumentRequestPolicy;
use App\Policies\StudentPolicy;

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
        // Register model policies explicitly.
        Gate::policy(DocumentRequest::class, DocumentRequestPolicy::class);
        Gate::policy(Student::class, StudentPolicy::class);

        // Default password policy used by password reset (and future forms).
        \Illuminate\Validation\Rules\Password::defaults(function () {
            return \Illuminate\Validation\Rules\Password::min(8)
                ->letters()
                ->numbers()
                ->mixedCase();
        });
    }
}
