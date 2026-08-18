<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Reverb v1.10+ expects these keys. This fallback keeps older generated
        // config files from crashing `php artisan reverb:start`.
        config([
            'reverb.servers.reverb.pulse_ingest_interval' => config('reverb.servers.reverb.pulse_ingest_interval', env('REVERB_PULSE_INGEST_INTERVAL', 15)),
            'reverb.servers.reverb.telescope_ingest_interval' => config('reverb.servers.reverb.telescope_ingest_interval', env('REVERB_TELESCOPE_INGEST_INTERVAL', 15)),
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
