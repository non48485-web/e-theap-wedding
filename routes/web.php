<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

// Public Marketing, Templates Catalog, Pricing & Locale Switch
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/templates', [LandingController::class, 'templates'])->name('templates.index');
Route::get('/price', [LandingController::class, 'pricing'])->name('pricing');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');
Route::get('/templates/{template:slug}/preview', [InvitationController::class, 'previewTemplate'])
    ->name('templates.preview');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Panel
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('events', EventController::class)->except(['show']);

        Route::get('/events/{event}/guests', [GuestController::class, 'index'])
            ->name('events.guests.index');
        Route::post('/events/{event}/guests', [GuestController::class, 'store'])
            ->name('events.guests.store');
        Route::post('/events/{event}/guests/import', [GuestController::class, 'import'])
            ->name('events.guests.import');
        Route::delete('/events/{event}/guests/{guest}', [GuestController::class, 'destroy'])
            ->name('events.guests.destroy');
    });

// Public Invitation, Guest Link Generator & AJAX RSVP (keep at bottom so wildcard does not shadow reserved routes)
Route::get('/generate', [InvitationController::class, 'linkGenerator'])
    ->name('invitations.generate');

Route::get('/{slug}/generate', [InvitationController::class, 'linkGenerator'])
    ->where('slug', '^(?!admin|login|logout|lang|templates|price|generate|invitations|up|storage|build|images|audio).*$')
    ->name('invitations.event.generate');

Route::post('/invitations/{slug}/rsvp', [InvitationController::class, 'submitRsvp'])
    ->name('invitations.rsvp');

Route::get('/{slug}/{guest}', [InvitationController::class, 'showWithGuest'])
    ->where('slug', '^(?!admin|login|logout|lang|templates|price|generate|invitations|up|storage|build|images|audio).*$')
    ->name('invitations.show.guest');

Route::get('/{slug}', [InvitationController::class, 'show'])
    ->where('slug', '^(?!admin|login|logout|lang|templates|price|generate|invitations|up|storage|build|images|audio).*$')
    ->name('invitations.show');
