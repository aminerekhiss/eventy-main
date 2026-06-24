<?php

use App\Http\Controllers\BannerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


Route::post('/send-message', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => [
            'required',
            'regex:/^\+216[0-9]{8}$/',
        ],
        'message' => 'required|string',
    ]);

    $details = [
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'], 
        'message' => $validated['message'],
    ];

    Mail::to('aminerkhis4@gmail.com')->send(new ContactMessage($details));

    return redirect()->back()->with('success', 'Your message has been sent successfully!');
});

Route::get('/', [PagesController::class,'home'])->name('home');
Route::get('/home', [PagesController::class,'home'])->name('home');
Route::get('/about',[PagesController::class,'about'])->name('about');
Route::get('/contact',[PagesController::class,'contact'])->name('contact');

Route::get('/viewpackage/{id}',[PagesController::class,'viewpackage'])->name('viewpackage');

Route::get('/viewshow/{id}',[PagesController::class,'viewshow'])->name('viewshow');

Route::get('/search',[PagesController::class,'search'])->name('search');

Route::middleware(['auth'])->group(function () {
    Route::get('/bookpackage/{id}',[PagesController::class,'bookpackage'])->name('bookpackage');
    Route::get('/bookevent/{id}',[App\Http\Controllers\ReservationController::class,'bookEvent'])->name('bookevent');
    Route::post('/reserve/event',[App\Http\Controllers\ReservationController::class,'storeEvent'])->name('reserve.event');
    Route::get('/bookshow/{id}',[App\Http\Controllers\ReservationController::class,'bookShow'])->name('bookshow');
    Route::post('/reserve/show',[App\Http\Controllers\ReservationController::class,'storeShow'])->name('reserve.show');
    Route::get('/checkout/reservation/{id}', [App\Http\Controllers\ReservationController::class, 'checkoutReservation'])->name('checkout.reservation');
    Route::post('/checkout/reservation/{id}', [App\Http\Controllers\ReservationController::class, 'finalizeReservation'])->name('checkout.reservation.finalize');

    Route::get('/cart',[CartController::class,'index'])->name('cart.index');
    Route::post('/addtocart',[CartController::class,'store'])->name('addtocart');
    Route::get('/deletecart/{id}',[CartController::class,'delete'])->name('deletecart');
    Route::get('/checkout/{cartid}',[CartController::class,'checkout'])->name('checkout');

    Route::get('/myorders',[PagesController::class,'myorders'])->name('myorders');

    Route::post('/order/{cartid}/{totalprice}',[OrderController::class,'store'])->name('order.store');

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', [DashboardController::class,'dashboard'])->middleware(['auth', 'isadmin'])->name('dashboard');

Route::middleware(['auth','isadmin'])->group(function () {

    
    
    Route::get('/items',[ItemController::class,'index'])->name('items.index');
    Route::get('/items/create',[ItemController::class,'create'])->name('items.create');
    Route::post('/items/store',[ItemController::class,'store'])->name('items.store');
    Route::get('/items/{id}/edit',[ItemController::class,'edit'])->name('items.edit');
    Route::post('/items/{id}/update',[ItemController::class,'update'])->name('items.update');
    Route::get('/items/{id}/destroy',[ItemController::class,'destroy'])->name('items.destroy');

    
    Route::get('/packages',[PackageController::class,'index'])->name('packages.index');
    Route::get('/packages/create',[PackageController::class,'create'])->name('packages.create');
    Route::post('/packages/store',[PackageController::class,'store'])->name('packages.store');
    Route::get('/packages/{id}/edit',[PackageController::class,'edit'])->name('packages.edit');
    Route::post('/packages/{id}/update',[PackageController::class,'update'])->name('packages.update');
    Route::get('/packages/{id}/destroy',[PackageController::class,'destroy'])->name('packages.destroy');

    
    Route::get('/shows',[App\Http\Controllers\ShowController::class,'index'])->name('shows.index');
    Route::get('/shows/create',[App\Http\Controllers\ShowController::class,'create'])->name('shows.create');
    Route::post('/shows/store',[App\Http\Controllers\ShowController::class,'store'])->name('shows.store');
    Route::get('/shows/{id}/edit',[App\Http\Controllers\ShowController::class,'edit'])->name('shows.edit');
    Route::post('/shows/{id}/update',[App\Http\Controllers\ShowController::class,'update'])->name('shows.update');
    Route::get('/shows/{id}/destroy',[App\Http\Controllers\ShowController::class,'destroy'])->name('shows.destroy');

    
    Route::get('/events',[App\Http\Controllers\EventController::class,'index'])->name('events.index');
    Route::get('/events/create',[App\Http\Controllers\EventController::class,'create'])->name('events.create');
    Route::post('/events/store',[App\Http\Controllers\EventController::class,'store'])->name('events.store');
    Route::get('/events/{id}/edit',[App\Http\Controllers\EventController::class,'edit'])->name('events.edit');
    Route::post('/events/{id}/update',[App\Http\Controllers\EventController::class,'update'])->name('events.update');
    Route::get('/events/{id}/destroy',[App\Http\Controllers\EventController::class,'destroy'])->name('events.destroy');

   
   
    Route::get('/orders',[OrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{id}/{status}',[OrderController::class,'status'])->name('orders.status');
    Route::patch('/orders/{id}/status',[OrderController::class,'updateStatus'])->name('orders.updateStatus');

   
    Route::get('/users',[PagesController::class,'users'])->name('users.index');
    Route::delete('/users/{id}', [PagesController::class, 'destroy'])->name('users.destroy');
        Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/categories/{id}/update', [CategoryController::class, 'update'])->name('category.update');
        Route::get('/categories/{id}/destroy', [CategoryController::class, 'destroy'])->name('category.destroy');


    
});

require __DIR__.'/auth.php';
