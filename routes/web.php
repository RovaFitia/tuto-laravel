<?php

use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome", [
        "greeting" => 'Hello, What\'s up :',
        "person" => request("person", "Guest"),
    ]);
});

Route::get("/about", function () {
    return view('about', [
        'tasks' => [
          'Go to the market',
          'walk the dog',
          'Watch a video tutorial'
        ]
    ]);
});
Route::view("/contact", "contact");
