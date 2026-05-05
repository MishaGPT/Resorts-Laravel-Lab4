<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ToursController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\HomeController;

Auth::routes();

Route::get('/', [PagesController::class, 'home']);
Route::get('/about', [PagesController::class, 'about']);
Route::get('/tours', [ToursController::class, 'index'])->name('resorts.index');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('resorts', ToursController::class)->except(['index', 'show']);

    Route::get('/resorts/{id}/booking', [ToursController::class, 'bookingForm'])->name('resorts.booking');
    Route::post('/resorts/{id}/booking', [ToursController::class, 'storeBooking'])->name('resorts.booking.store');

    Route::resource('resorts.images', ImageController::class)->shallow()->except(['index', 'show', 'edit', 'update']);
    Route::post('/images/{image}/move', [ImageController::class, 'move'])->name('images.move');

    Route::post('/resorts/{id}/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    
    Route::get('/all-tours', [App\Http\Controllers\ToursController::class, 'allTours'])->name('tours.all');
});

Route::get('/resorts/{resort}', [ToursController::class, 'show'])->name('resorts.show');

Route::get('/fix', function() {
    $admin = App\Models\Role::firstOrCreate(array('name' => 'admin'));
    App\Models\Role::firstOrCreate(array('name' => 'user'));

    $user = Auth::user();
    
    if ($user) {
        $user->roles()->sync(array($admin->id));
        return "Все готово! Ви тепер Адмін. Перевірте меню вгорі.";
    }
    
    return "Спершу зареєструйся або увійди на сайті!";
});