<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('admin/helpdesk')->name('admin.helpdesk.')->group(function () {
    Route::get('/tickets', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\Tickets\Index::class)->name('tickets.index');
    Route::get('/canned-responses', \Dev3bdulrahman\Helpdesk\Http\Controllers\Web\Admin\CannedResponses\Index::class)->name('canned-responses.index');
});
