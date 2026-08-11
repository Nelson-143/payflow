<?php

namespace app\Providers;

use Illuminate\Http\Request;
use app\Breadcrumbs\Breadcrumbs;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event; // Use the correct Event facade
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use app\Models\SystemAnnouncement;
use Illuminate\Support\Facades\Schema;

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
        Paginator::useBootstrapFive();

        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation): void {
            Log::warning('Lazy-loaded relationship detected', [
                'model' => $model::class,
                'model_id' => $model->getKey(),
                'relation' => $relation,
            ]);
        });

        Request::macro('breadcrumbs', function () {
            return new Breadcrumbs($this);
        });

        View::composer('*', function () {
            if (auth()->check()) {
                auth()->user()->loadMissing(['roles', 'account']);
            }
        });

        View::composer('layouts.tabler', function ($view) {
            $announcement = null;

            if (auth()->check() && Schema::hasTable('system_announcements')) {
                $announcement = SystemAnnouncement::query()
                    ->where('is_active', true)
                    ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                    ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
                    ->whereDoesntHave('dismissals', fn ($query) => $query->where('user_id', auth()->id()))
                    ->latest()
                    ->first();
            }

            $view->with('systemAnnouncement', $announcement);
        });

        // Track successful logins
        Event::listen(Login::class, function ($event) {
            $event->user->update([
                'last_login' => now(),
                'last_ip' => request()->ip(),
            ]);

            activity()
                ->causedBy($event->user)
                ->withProperties([
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ])
                ->log('Successful login');
        });

        // Track failed logins
        Event::listen(Failed::class, function ($event) {
            DB::table('failed_login_attempts')->insert([
                'email' => $event->credentials['email'],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            activity()
                ->withProperties([
                    'email' => $event->credentials['email'],
                    'ip' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ])
                ->log('Failed login attempt');
        });
    }
}
