<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Carbon::setLocale('id');

        Blade::directive('rp', fn ($e) => "<?php echo 'Rp '.number_format((float) ($e), 0, ',', '.'); ?>");

        View::composer(['layouts.app', 'auth.login'], function ($view) {
            try {
                $s = Setting::pluck('setting_value', 'setting_key');
                $view->with('appName', $s['app_name'] ?? 'GoFinance')->with('reduceMotion', ($s['reduce_motion'] ?? '0') === '1');
            } catch (\Throwable) {
                $view->with('appName', 'GoFinance')->with('reduceMotion', false);
            }
        });
    }
}
