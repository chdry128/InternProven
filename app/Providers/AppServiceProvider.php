<?php

namespace App\Providers;

use App\Models\Certificate;
use App\Models\Notification;
use App\Models\Resume;
use App\Models\Submission;
use App\Models\SupportTicket;
use App\Policies\CertificatePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\ResumePolicy;
use App\Policies\SubmissionPolicy;
use App\Policies\SupportTicketPolicy;
use App\Services\SkillPassportService;
use App\Services\ResumeAutoFillService;
use App\Services\ResumePdfService;
use App\Services\PaymentService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SkillPassportService::class, function ($app) {
            return new SkillPassportService();
        });

        $this->app->singleton(ResumeAutoFillService::class, function ($app) {
            return new ResumeAutoFillService();
        });

        $this->app->singleton(ResumePdfService::class, function ($app) {
            return new ResumePdfService();
        });

        $this->app->singleton(PaymentService::class, function ($app) {
            return new PaymentService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole() && ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://'))) {
            URL::forceScheme('https');
        }

        Gate::policy(Resume::class, ResumePolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);
        Gate::policy(Notification::class, NotificationPolicy::class);
        Gate::policy(Certificate::class, CertificatePolicy::class);
        Gate::policy(SupportTicket::class, SupportTicketPolicy::class);

        RateLimiter::for('certificate_verification', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });
    }
}

