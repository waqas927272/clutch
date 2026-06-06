<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }

        // Defines the Blade directive for printing SEO meta tags
        Blade::directive('seo', function () {
            return "<?php echo isset(\$seoHtml) ? \$seoHtml : ''; ?>";
        });
    }
}
