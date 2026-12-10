<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Framework\Providers;

use Illuminate\Support\ServiceProvider;
use SpalatorieCovoare\Domain\ComandaCovoare;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ComandaCovoare::class, static fn (): ComandaCovoare => new ComandaCovoare());
    }
}
