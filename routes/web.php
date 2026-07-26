<?php

use App\Livewire\Reports\ActiveOrders;
use App\Livewire\Reports\InactiveOrders;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::get('active-orders', [ActiveOrders::class, '__invoke'])->name('active-orders');
Route::get('inactive-orders', [InactiveOrders::class, '__invoke'])->name('inactive-orders');
