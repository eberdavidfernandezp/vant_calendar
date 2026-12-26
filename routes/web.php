<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VantEcosystemController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// MÓDULO PÚBLICO VANT | VENEZUELA
// =========================================================================
Route::get('/', [VantEcosystemController::class, 'home'])->name('vant.home');
Route::get('/quienes-somos', [VantEcosystemController::class, 'about'])->name('vant.about');
Route::get('/portfolio', [VantEcosystemController::class, 'portfolio'])->name('vant.portfolio');
Route::get('/portfolio/{project}', [VantEcosystemController::class, 'portfolioShow'])->name('vant.portfolio.show');
Route::get('/chat-cotizacion', [VantEcosystemController::class, 'chatQuote'])->name('vant.chat');

// Endpoint para el despacho del Chat a WhatsApp o Gmail
Route::post('/vant/dispatch-lead', [VantEcosystemController::class, 'dispatchLead'])->middleware('throttle:5,1')->name('vant.dispatch.lead');

Route::post('/vant/service-request', [\App\Http\Controllers\ServiceRequestController::class, 'store'])
    ->middleware('throttle:5,1')->name('vant.service_request.store');

foreach (['start', 'pro', 'premium'] as $plan) {
    Route::view("/planes/$plan", "vant.plans.$plan")->name("vant.plans.$plan");
}

Route::controller(\App\Http\Controllers\MercadoPagoController::class)->prefix('payments/mercadopago')->name('mp.')->group(function () {
    Route::post('/create', 'create')->middleware('throttle:5,1')->name('create');
    Route::get('/success', 'success')->name('success');
    Route::get('/failure', 'failure')->name('failure');
    Route::post('/webhook', 'webhook')->name('webhook');
});
Route::controller(\App\Http\Controllers\PayPalController::class)->prefix('payments/paypal')->name('paypal.')->group(function () {
    Route::post('/create-order', 'create')->middleware('throttle:5,1')->name('create');
    Route::get('/capture', 'capture')->name('capture');
    Route::get('/cancel', 'cancel')->name('cancel');
});

Route::middleware(['auth', 'can:manage-portfolio'])->prefix('admin/portfolio')->name('admin.portfolio.')->controller(\App\Http\Controllers\PortfolioAdminController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{project}/edit', 'edit')->name('edit');
    Route::put('/{project}', 'update')->name('update');
    Route::delete('/{project}', 'destroy')->name('destroy');
    Route::patch('/{project}/toggle-visibility', 'toggleVisibility')->name('toggle');
});

Route::get('/terminos', [VantEcosystemController::class, 'terms'])->name('vant.terms');
Route::get('/privacidad', [VantEcosystemController::class, 'privacy'])->name('vant.privacy');
Route::get('/contacto', [VantEcosystemController::class, 'contact'])->name('vant.contact');

// Redirección dinámica de Códigos QR / Placas NFC
Route::get('/q/{slug}', [VantEcosystemController::class, 'redirectQr'])->name('vant.qr.redirect');



// =========================================================================
// RUTAS PROTEGIDAS POR AUTENTICACIÓN (SISTEMA INTERNO VANT)
// =========================================================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Principal del Calendario
    Route::get('/dashboard', [CalendarController::class, 'dashboard'])->name('dashboard');
    
    // Vista de Tablero (Apple Style)
    Route::get('/board', [CalendarController::class, 'board'])->name('calendar.board');
    
    // CRUD del Calendario (index, create, store, show, edit, update, destroy)
    Route::resource('calendar', CalendarController::class);
    
    // Alternar Estado (Publicado / En Proceso)
    Route::patch('/calendar/{id}/toggle-status', [CalendarController::class, 'toggleStatus'])->name('calendar.toggleStatus');

    // Publicación inmediata en Instagram (solo admins: es la cuenta oficial)
    Route::post('/calendar/{id}/publish-instagram', [CalendarController::class, 'publishToInstagram'])
        ->middleware('can:manage-portfolio')->name('calendar.publishInstagram');

    // Perfil de Usuario (Autenticación Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación (Login, Registro, Password Reset)
require __DIR__.'/auth.php';