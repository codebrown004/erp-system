<?php

use App\Livewire\Organization\OrganizationIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('organization', OrganizationIndex::class)
    ->middleware(['auth', 'verified', 'permission:organization.view'])
    ->name('organization.index');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
