<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BedController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HotelReviewController;
use App\Http\Controllers\CustomerReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// })->name('welcome');
// web.php
Route::get('/', [GuestController::class, 'welcome'])->name('welcome');
Route::get('/welcome', [GuestController::class, 'welcome'])
    ->middleware('customer.only')
    ->name('customer.welcome'); 
Route::get('/filter',[GuestController::class,'filter'])
->name('filter');
Route::get('/bed',[GuestController::class,'bed'])
->name('bed');
Route::get('/about', function () {
    return view('about');
})->name('about');
// Route::get('/about',[GuestController::class, 'about'])->name('about');
Route::get('/room-access/{id}', [RoomController::class, 'checkAccess'])->name('room.access');
Route::get('/advertise', function () {
    return view('guest/image');
})->name('advertise');

Route::middleware(['auth','verified','role:admin'])
->group (function()
{
    Route::get('/admin/dashboard',fn()=>view('admin.dashboard'))->name('admin.dashboard');
});

Route::get('/contact', [CustomerReviewController::class, 'create'])->name('contact');
Route::middleware(['auth','verified','role:customer'])
->group (function()
{
    Route::get('/customer/dashboard',fn()=>view('customer.dashboard'))->name('customer.dashboard');
});

Route::middleware(['auth', 'role:customer'])
    ->name('customer.')
    ->group(function () {
        Route::post('customer/reviews', [CustomerReviewController::class, 'store'])
            ->name('reviews.store');
        Route::get('/room-details/{id}', [RoomController::class, 'showDetails'])
            ->name('room-details');
         Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'index'])->name('cart.index');
            Route::post('/add/{room_id}', [CartController::class, 'addToCart'])->name('cart.add');
            Route::get('/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
        });

    });

    
Route::middleware(['auth','role:admin'])
->name('admin.')
->group(function()
{
    Route::get('/admin/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/admin/customers/{customerId}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/admin/customers/{customerId}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/admin/customers/{customerId}/{userId}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/admin/customers/find', [CustomerController::class, 'find'])->name('customers.find');

    Route::get('/admin/hotels', [HotelController::class, 'index'])->name('hotels.index');
    Route::get('/hotels/create', [HotelController::class,'create'])->name('hotels.create');
    Route::post('/hotels/store', [HotelController::class,'store'])->name('hotels.store');
    Route::get('/admin/hotels/{hotelID}/edit', [HotelController::class, 'edit'])->name('hotels.edit');
    Route::put('/admin/hotels/{hotelID}', [HotelController::class, 'update'])->name('hotels.update');
    Route::delete('/admin/hotels/{hotelID}', [HotelController::class, 'destroy'])->name('hotels.destroy');
    Route::get('/admin/hotels/find', [HotelController::class, 'find'])->name('hotels.find');

    Route::resource('/admin/reviews',HotelReviewController::class);
    Route::get('/admin/reviews/find', [HotelReviewController::class, 'find'])->name('reviews.find');
    Route::resource('/admin/facilities',FacilityController::class);
    Route::get('/admin/facilities/find', [FacilityController::class, 'find'])->name('facilities.find');
    Route::resource('/admin/rooms',RoomController::class);
    Route::get('/admin/rooms/find', [RoomController::class, 'find'])->name('rooms.find');
    Route::resource('/admin/beds',BedController::class);
    Route::get('/admin/beds/find', [BedController::class, 'find'])->name('beds.find');
    Route::resource('/admin/amenities',AmenityController::class);
    Route::get('/admin/amenities/find', [AmenityController::class, 'find'])->name('amenities.find');

    Route::get('/admin/images/{id}', [ImageController::class, 'index'])->name('images.index');
    Route::get('admin/images/{id}/create', [ImageController::class, 'create'])
    ->name('images.create');
    Route::post('admin/images/{id}/store', [ImageController::class, 'store'])
    ->name('images.store');
    Route::delete('/admin/images/destroy/{image}', [ImageController::class, 'destroy'])
    ->name('images.destroy');
    Route::get('/admin/images/find', [ImageController::class, 'find'])->name('images.find');

});
  
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::  class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
