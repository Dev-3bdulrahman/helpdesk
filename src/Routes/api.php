<?php

use Illuminate\Support\Facades\Route;
use Dev3bdulrahman\Helpdesk\Http\Controllers\Api\TicketApiController;

Route::middleware(['auth:sanctum', 'throttle:60,1', 'api.tenant'])->prefix('api/v1/helpdesk')->group(function () {
    // Tickets
    Route::get('/tickets', [TicketApiController::class, 'index'])->middleware('can:helpdesk.tickets.view')->name('api.v1.helpdesk.tickets.index');
    Route::post('/tickets', [TicketApiController::class, 'store'])->middleware('can:helpdesk.tickets.create')->name('api.v1.helpdesk.tickets.store');
    Route::get('/tickets/{ticket}', [TicketApiController::class, 'show'])->middleware('can:helpdesk.tickets.view')->name('api.v1.helpdesk.tickets.show');
    Route::put('/tickets/{ticket}', [TicketApiController::class, 'update'])->middleware('can:helpdesk.tickets.edit')->name('api.v1.helpdesk.tickets.update');
    Route::delete('/tickets/{ticket}', [TicketApiController::class, 'destroy'])->middleware('can:helpdesk.tickets.delete')->name('api.v1.helpdesk.tickets.destroy');

    // Replies
    Route::post('/tickets/{ticket}/replies', [TicketApiController::class, 'addReply'])->middleware('can:helpdesk.tickets.create')->name('api.v1.helpdesk.replies.store');
});
