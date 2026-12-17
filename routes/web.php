<?php

use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome", [
        "greeting" => 'Hello, What\'s up :',
        "person" => request("person", "Guest"),
    ]);
});

Route::view("/about", "about");
Route::view("/contact", "contact");
