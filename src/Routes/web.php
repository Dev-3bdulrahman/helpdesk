<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('admin/helpdesk')->name('admin.helpdesk.')->group(function () {
    Route::get('/tickets', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Tickets\Index::class)->name('tickets.index');
    Route::get('/canned-responses', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\CannedResponses\Index::class)->name('canned-responses.index');
    
    // Settings
    Route::get('/settings/categories', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings\Categories::class)->name('settings.categories.index');
    Route::get('/settings/priorities', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings\Priorities::class)->name('settings.priorities.index');
    Route::get('/settings/statuses', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings\Statuses::class)->name('settings.statuses.index');
    Route::get('/settings/email-accounts', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Settings\EmailAccounts::class)->name('settings.email-accounts.index');
});
