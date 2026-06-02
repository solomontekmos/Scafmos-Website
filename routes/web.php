<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\EmailController;

Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/services', 'services');
Route::view('/projects', 'projects');
Route::view('/contact', 'contact');
Route::view('/career', 'career');

Route::view('/design-engineering', 'design-engineering');
Route::view('/installation-dismantling', 'installation-dismantling');
Route::view('/rental', 'rental');
Route::view('/safety-inspection', 'safety-inspection');

Route::view('/blog-advantages', 'blog-advantages');
Route::view('/blog-selecting-scaffolding-companies', 'blog-selecting-scaffolding-companies');
Route::view('/blog-best-scaffolding-suppliers', 'blog-best-scaffolding-suppliers');
Route::view('/blog-best-scaffolding-strategies', 'blog-best-scaffolding-strategies');

// Form Submissions
Route::post('/send-email', [EmailController::class, 'sendEmail'])->middleware('throttle:5,1')->name('send.email');
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return 'All caches cleared successfully!';
});
