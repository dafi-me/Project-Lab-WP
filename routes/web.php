<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ClothController;
use App\Http\Controllers\UserController;
use App\Models\Cloth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [ClothController::class, 'viewHome'])->name('home');

Route::get('/clothDetail/{id}', [ClothController::class, 'viewDetail']);
Route::get('/clothAdminDetail/{id}', [AdminController::class, 'viewDetail']);
Route::delete('/cloth/{id}', [AdminController::class, 'delete'])->name('cloths.delete');
Route::get('/delete/{id}', [AdminController::class, 'delete']);
Route::get('/remove/{id}', [CartController::class, 'delete']);

Route::get('/homeAdmin', [ClothController::class, 'viewHome']);

Route::get('/signUp', [UserController::class, 'signUp']);
Route::post('/signUp', [UserController::class, 'newUser']);

Route::get('/signIn', [UserController::class, 'signIn']);
Route::post('/signIn', [UserController::class, 'newSignin']);

Route::get('/signout', [UserController::class, 'signOut']);

Route::get('/cart/{id}', [CartController::class, 'viewCart']);
Route::post('/addCart/{id}', [CartController::class, 'addCart']);
Route::put('/editCart/{id}', [CartController::class, 'editCart']);
Route::post('/transaction/{id}',[CartController::class, 'transaction']);
Route::get('/historyTransaction/{id}',[CartController::class , 'historyPage']);

Route::get('/profile', [UserController::class, 'viewProfile']);

Route::get('/profileAdmin', [AdminController::class, 'viewProfile']);

Route::get('/editProfile/{id}', [UserController::class, 'viewEdit']);
Route::put('/edit/{id}', [UserController::class, 'edit']);
Route::get('/editPassword/{id}', [UserController::class, 'viewEditPass']);
Route::get('/editPasswordAdmin/{id}', [UserController::class, 'viewEditPassAdmin']);
Route::put('/editPass/{id}', [UserController::class, 'editPass']);

Route::get('/addItem', [AdminController::class, 'viewAddItem']);
Route::post('/storeCloth', [AdminController::class, 'store']);

Route::get('/userSearch', [ClothController::class, 'userSearch']);

Route::get('/search' , [ClothController::class , 'searchProduct'])->name('search');

Route::get('/adminSearch', [ClothController::class, 'adminSearch']);

Route::get('/searchAdmin' , [ClothController::class , 'searchProductAdmin'])->name('searchAdmin');

Route::get('/historyTransaction', function () {
    return view('historyTransaction');
});
