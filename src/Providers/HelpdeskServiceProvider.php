<?php

namespace Dev3bdulrahman\Helpdesk\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Dev3bdulrahman\Helpdesk\Events\TicketCreated;
use Dev3bdulrahman\Helpdesk\Events\TicketReplied;
use Dev3bdulrahman\Helpdesk\Listeners\SendTicketNotification;
use Dev3bdulrahman\Helpdesk\Listeners\LogTicketReply;
use Dev3bdulrahman\Helpdesk\Models\Ticket;
use Dev3bdulrahman\Helpdesk\Policies\TicketPolicy;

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

        // Register Policies
        Gate::policy(Ticket::class, TicketPolicy::class);

        // Register Event Listeners
        Event::listen(TicketCreated::class, SendTicketNotification::class);
        Event::listen(TicketReplied::class, LogTicketReply::class);

        // Register Livewire Components
        if (class_exists(Livewire::class)) {
            Livewire::component('hd-tickets-index', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Tickets\Index::class);
            Livewire::component('hd-canned-responses-index', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\CannedResponses\Index::class);
            Livewire::component('hd-email-accounts', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings\EmailAccounts::class);
        }
    }
}
