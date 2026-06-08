<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        $appUrl = (string) config('app.url');
        $forceHttps = filter_var(env('APP_FORCE_HTTPS', false), FILTER_VALIDATE_BOOL);

        if ($forceHttps || Str::startsWith($appUrl, 'https://')) {
            URL::forceScheme('https');
        }

        if ($this->shouldForceRootUrl($appUrl)) {
            URL::forceRootUrl($appUrl);
        }
    }

    private function shouldForceRootUrl(string $appUrl): bool
    {
        $host = parse_url($appUrl, PHP_URL_HOST);

        if (! is_string($host)) {
            return false;
        }

        return ! in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }
}
