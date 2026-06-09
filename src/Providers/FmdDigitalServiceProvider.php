<?php

declare(strict_types=1);

namespace Agenciafmd\FmdDigital\Providers;

use Illuminate\Support\ServiceProvider;
use Override;

final class FmdDigitalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        //
    }

    #[Override]
    public function register(): void
    {
        $this->registerConfigs();
    }

    private function registerConfigs(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/laravel-fmd-digital.php', 'laravel-fmd-digital');
    }
}
