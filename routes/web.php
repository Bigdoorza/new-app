<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get("/", function () {
    return view("welcome");
});

Route::get("/home", function () {
    return view("home");
});

Route::get("/show", [PostController::class, "show"])->name("posts.show");
Route::get('/posts/{$id}', [PostController::class, "index"]);
Route::get("/posts/message", [PostController::class, "message"])->name(
    "posts.message",
);
Route::get("/posts/create", [PostController::class, "create"])->name(
    "posts.create",
);

Route::post("/posts", [PostController::class, "store"])->name("posts.store");
