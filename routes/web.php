<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Message;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\MessageController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/about', function () {
    return view('about');
})->name('about');


/*
|--------------------------------------------------------------------------
| Services
|--------------------------------------------------------------------------
*/

Route::get('/services', [ServiceController::class, 'index'])
    ->name('services');


/*
|--------------------------------------------------------------------------
| Services Categories
|--------------------------------------------------------------------------
*/

Route::get('/services/developpement-web', function () {
    return view('services.developpement-web');
})->name('service.web');


Route::get('/services/design-ui-ux', function () {
    return view('services.design-ui-ux');
})->name('service.uiux');


Route::get('/services/applications', function () {
    return view('services.applications');
})->name('service.applications');


Route::get('/services/conseil-informatique', function () {
    return view('services.conseil-informatique');
})->name('service.conseil');


Route::get('/services/support-technique', function () {
    return view('services.support-technique');
})->name('service.support');


/*
|--------------------------------------------------------------------------
| Service Detail
|--------------------------------------------------------------------------
*/

Route::get('/services/{service}', [ServiceController::class, 'show'])
    ->name('service.show');


/*
|--------------------------------------------------------------------------
| Portfolio
|--------------------------------------------------------------------------
*/

Route::get('/portfolio', [PortfolioController::class, 'index'])
    ->name('portfolio');


/*
|--------------------------------------------------------------------------
| Portfolio Categories
|--------------------------------------------------------------------------
*/

Route::get('/portfolio/developpement-web', function () {
    return view('categories.developpement-web');
})->name('dev.web');


Route::get('/portfolio/applications', function () {
    return view('categories.applications');
})->name('applications');


Route::get('/portfolio/cybersecurite', function () {
    return view('categories.cybersecurite');
})->name('cybersecurite');


Route::get('/portfolio/support-it', function () {
    return view('categories.support-it');
})->name('support.it');


/*
|--------------------------------------------------------------------------
| Portfolio Detail
|--------------------------------------------------------------------------
*/

Route::get('/portfolio/{portfolio}', [PortfolioController::class, 'show'])
    ->name('portfolio.show');


/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard', [
        'services' => Service::count(),
        'portfolios' => Portfolio::count(),
        'messages' => Message::count(),
    ]);
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Gestion des Services
    Route::resource('admin/services', AdminServiceController::class);

    // Gestion des Portfolios
    Route::resource('admin/portfolios', AdminPortfolioController::class);

    // Gestion des Messages
    Route::resource('admin/messages', MessageController::class);

});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/admin', function () {

        return view('admin.dashboard', [
            'services' => Service::count(),
            'portfolios' => Portfolio::count(),
            'messages' => Message::count(),
        ]);

    })->name('admin.dashboard');

});