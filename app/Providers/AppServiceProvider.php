<?php

namespace App\Providers;

use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        View::composer([
            'components.desktop-navigation',
            'components.navigation-links',
            'components.footer',
        ], function ($view): void {
            static $academy;
            static $resolved = false;

            if (! $resolved) {
                try {
                    $academy = Schema::hasTable('programs')
                        ? Program::published()->where('slug', 'spark-teacher-academy')->first()
                        : null;
                } catch (Throwable) {
                    $academy = null;
                }
                $resolved = true;
            }

            $view->with('navigationSparkTeacherAcademy', $academy);
        });

        try {
            if (! Schema::hasTable('site_settings')) {
                return;
            }

            $settings = SiteSetting::query()->first();

            if ($settings === null) {
                return;
            }

            foreach (['name', 'tagline', 'mission', 'email', 'phones', 'whatsapp', 'address', 'map_query'] as $key) {
                config()->set("site.{$key}", $settings->{$key});
            }
        } catch (Throwable) {
            // Keep the verified configuration defaults available when the database is offline.
        }
    }
}
