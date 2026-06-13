<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum'])->prefix('api/v1/helpdesk')->group(function () {
    Route::get('/tickets', [\Dev3bdulrahman\Helpdesk\Http\Controllers\Api\TicketApiController::class, 'index']);
    Route::post('/tickets', [\Dev3bdulrahman\Helpdesk\Http\Controllers\Api\TicketApiController::class, 'store']);
    Route::post('/tickets/{id}/replies', [\Dev3bdulrahman\Helpdesk\Http\Controllers\Api\TicketApiController::class, 'addReply']);
});
