<?php

namespace Dev3bdulrahman\Helpdesk\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class HelpdeskServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../Views', 'hd');

        // Load translations
        $this->loadTranslationsFrom(__DIR__ . '/../Translations', 'hd');

        // Register Livewire Components
        if (class_exists(Livewire::class)) {
            Livewire::component('hd-tickets-index', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Tickets\Index::class);
            Livewire::component('hd-canned-responses-index', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\CannedResponses\Index::class);
        }
    }
}
