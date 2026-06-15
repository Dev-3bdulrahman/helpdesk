<?php

use Illuminate\Support\Facades\Route;
use Dev3bdulrahman\Helpdesk\Http\Controllers\Api\TicketApiController;

Route::middleware(['auth:sanctum', 'throttle:60,1', 'api.tenant'])->prefix('api/v1/helpdesk')->group(function () {
    // Tickets
    Route::get('/tickets', [TicketApiController::class, 'index'])->name('api.v1.helpdesk.tickets.index');
    Route::post('/tickets', [TicketApiController::class, 'store'])->name('api.v1.helpdesk.tickets.store');
    Route::get('/tickets/{ticket}', [TicketApiController::class, 'show'])->name('api.v1.helpdesk.tickets.show');
    Route::put('/tickets/{ticket}', [TicketApiController::class, 'update'])->name('api.v1.helpdesk.tickets.update');
    Route::delete('/tickets/{ticket}', [TicketApiController::class, 'destroy'])->name('api.v1.helpdesk.tickets.destroy');

    // Replies
    Route::post('/tickets/{ticket}/replies', [TicketApiController::class, 'addReply'])->name('api.v1.helpdesk.replies.store');
});
