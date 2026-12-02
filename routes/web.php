<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\productsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('home');})->name(name:'hm');

Route::get('/about-us',[PagesController::class,'aboutUs'])->name(name:'abt');


Route::get('/hello',[PagesController::class,'hello']);

Route::get('/hello/{nom}',[PagesController::class,'bonjourNom']);

Route::get('/hello/{gender}/{nom}',[PagesController::class,'bonjourGender']);

Route::get('/users',[PagesController::class,'usersList'])->name(name:'usr');

Route::get('/products',[productsController::class,'productsList'])->name(name:'prd');

Route::get('/product/{id}',[productsController::class,'afficherProd']);

Route::get('products/add',[productsController::class,'addProd'])->name(name:'nvprd');

Route::post('/store',[productsController::class, 'store'] );

Route::get('/product/edit/{id}',[productsController::class,'editProd'])->name('edit');

Route::post('/product/update/{id}',[productsController::class,'updateProd'])->name('update');

Route::post('/product/delete/{id}',[productsController::class, 'deleteProd'])->name('deleteProd');
// auther methode Route::delete
