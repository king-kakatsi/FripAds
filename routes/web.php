<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;



// %%%%%%%%%% PAGE CONTROLLER %%%%%%%%%%%%

// HOME PAGE
// Route::get('/', function () {
//     return view('welcome');
//     // return view('products.index');
// })->name('home');
Route::get('/', [ProductController::class, 'index'])->name('home');
// })->name('home')->middleware('verified');

// ADMIN PAGE
Route::middleware(['auth', 'admin'])->group(function(){
    Route::get('/admin', [PageController::class, 'admin'])->name('admin');
});


// REGISTRATION PAGE
Route::get('/register',[PageController::class,'register'])->name('register');

// LOGIN PAGE
Route::get('/login',[PageController::class,'login'])->name('login');

// %%%%%%%%%% END - PAGE CONTROLLER %%%%%%%%%%%%




// %%%%%%%%%%%%%% USER CONTROLLER %%%%%%%%%%%%

Route::post('/register-controller',[UserController::class,'register'])->name('register_controller');
Route::post('/login_controller',[UserController::class,'login'])->name('login_controller');
 Route::get('/logout',[UserController::class, 'logout'])->name('logout');

// %%%%%%%%%%%%%% END - USER CONTROLLER %%%%%%%%%%%%




// %%%%%%%%%%% MAIL VERIFICATION %%%%%%%%%%%%%%
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/');
})->middleware(['auth', 'signed'])->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {

    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');

})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// %%%%%%%%%%% END - MAIL VERIFICATION %%%%%%%%%%%%%%




// %%%%%%%%%%%%%%%%%% CATEGORIES %%%%%%%%%%%%%%%%
Route::middleware(['auth', 'admin'])->group(function(){
    Route::resource('categories', CategoryController::class);
});
// %%%%%%%%%%%%%%%%%% END - CATEGORIES %%%%%%%%%%%%%%%%




// %%%%%%%%%%%%%%%%%% PRODUCTS %%%%%%%%%%%%%%%%
// Route::middleware(['auth'])->group(function(){
//     Route::resource('products', ProductController::class);
// });
    Route::resource('products', ProductController::class);
    // Route::delete('/products/{id}',[ProductController::class,'destroy'])->name('destroy');
    // Route::resource('products', [ProductController::class, "destroy"])->name();
// %%%%%%%%%%%%%%%%%% END - PRODUCTS %%%%%%%%%%%%%%%%



 Route::get('/header',function() {
    return view('components.header');
});

 Route::get('/footer',function() {
    return view('components.footer');
});

 Route::resource('users',UserController::class);

//Route::post('/store',[UserController::class,'store'])->name('store');
//Route::post('/update',[UserController::class,'update'])->name('update');

Route::get('/users/{user}/edit', [UserController::class,'edit'])->name('users.edit');

Route::resource('users',UserController::class);

Route::get('/profile', [UserController::class,'editprofile'])->middleware('auth')->name('profile.edit');

Route::put('/profile', [UserController::class,'updateprofile'])->middleware('auth')->name('profile.update');




//Route::post('/store',[UserController::class,'store'])->name('store');
//Route::post('/users/{user}',[UserController::class,'update'])->name('update');
//
//Route::get('/users/{user}/edit', [UserController::class,'edit'])->name('users.edit');
//Route::post('/store', [UserController::class,'store'])->name('users.store');
//Route::get('/show', [UserController::class,'show'])->name('users.show');


