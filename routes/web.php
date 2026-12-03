<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get("/", [ProductController::class, "index"])->name("Products.index");

Route::get("/create", [ProductController::class, "create"])->name("Products.create");

Route::post("/store", [ProductController::class, "store"])->name("Products.store");


Route::delete("/delete/{product}", [ProductController::class, "destroy"])->name("Products.delete");


Route::get("/edit/{product}", [ProductController::class, "edit"])->name("Products.edit-page");

Route::put("/product/edit/{product}", [ProductController::class, "update"])->name("Products.update");



