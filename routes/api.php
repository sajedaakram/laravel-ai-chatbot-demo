<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::prefix('chat')->middleware('throttle:60,1')->group(function () {
    Route::get('/conversations', [ChatController::class, 'index']);
    Route::post('/conversations', [ChatController::class, 'startConversation']);
    Route::post('/message', [ChatController::class, 'sendMessage'])->middleware('throttle:20,1');
    Route::patch('/conversations/{conversation}/language', [ChatController::class, 'toggleLanguage']);
    Route::delete('/conversations/{conversation}/messages', [ChatController::class, 'clearConversation']);
    Route::get('/presets', [ChatController::class, 'getPresets']);
    Route::post('/presets/{key}', [ChatController::class, 'switchPreset']);
});
