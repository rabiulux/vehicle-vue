<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::get('/home', function () {
    return Inertia::render('Home');
});


Route::get('/subscriptions', function () {
    return Inertia::render('subscriptions/Index');
});

Route::get('/subscriptions/create', function () {
    return Inertia::render('subscriptions/Create');
});

Route::get('/contracts', function () {
    return Inertia::render('contracts/Index');
});

Route::get('/contracts/create', function () {
    return Inertia::render('contracts/Create');
});
Route::get('/contracts/show', function () {
    return Inertia::render('contracts/Show');
});


Route::get('/vehicles', function () {
    return Inertia::render('vehicles/Index');
});

Route::get('/vehicles/create', function () {
    return Inertia::render('vehicles/Create');
});

Route::get('/payments', function () {
    return Inertia::render('payments/Index');
});
Route::get('/payments/create', function () {
    return Inertia::render('payments/Create');
});

Route::get('/reports', function () {
    return Inertia::render('reports/Index');
});

Route::get('/drivers', function () {
    return Inertia::render('drivers/Index');
});
Route::get('/drivers/create', function () {
    return Inertia::render('drivers/Create');
});

Route::get('/drivers/show', function () {
    return Inertia::render('drivers/Show');
});

Route::get('/issues/create', function () {
    return Inertia::render('issues/Create');
});


