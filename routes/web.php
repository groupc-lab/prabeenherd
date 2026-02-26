<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = [
        ['name' => 'Kung Pao Chicken', 'desc' => 'Wok-tossed chicken, peanuts, dried chili, Sichuan sauce.', 'price' => 12.99, 'tag' => 'Spicy'],
        ['name' => 'Vegetable Chow Mein', 'desc' => 'Stir-fried noodles with fresh vegetables and soy glaze.', 'price' => 10.49, 'tag' => 'Vegan'],
        ['name' => 'Peking Duck (Half)', 'desc' => 'Crispy duck with pancakes, scallions, and hoisin.', 'price' => 24.99, 'tag' => 'Signature'],
    ];

    return view('home', compact('featured'));
})->name('home');

Route::get('/menu', function () {
    $categories = [
        [
            'title' => 'Starters',
            'items' => [
                ['name' => 'Spring Rolls', 'desc' => 'Crispy rolls with veg filling.', 'price' => 5.99, 'badge' => 'Popular'],
                ['name' => 'Dumplings (8)', 'desc' => 'Pork or veg, steamed or pan-fried.', 'price' => 8.49, 'badge' => 'Chef'],
                ['name' => 'Hot & Sour Soup', 'desc' => 'Classic tangy, spicy soup.', 'price' => 4.99, 'badge' => ''],
            ],
        ],
        [
            'title' => 'Chef’s Specials',
            'items' => [
                ['name' => 'Kung Pao Chicken', 'desc' => 'Chicken, peanuts, chili, Sichuan style.', 'price' => 12.99, 'badge' => 'Spicy'],
                ['name' => 'Mapo Tofu', 'desc' => 'Silky tofu, chili bean sauce.', 'price' => 11.99, 'badge' => 'Spicy'],
                ['name' => 'Peking Duck (Half)', 'desc' => 'Crispy duck, pancakes, hoisin.', 'price' => 24.99, 'badge' => 'Signature'],
            ],
        ],
    ];

    return view('menu', compact('categories'));
})->name('menu');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/reservation', 'reservation')->name('reservation');
Route::view('/home', 'home')->name('home');
Route::view('/reviews', 'review')->name('reviews');