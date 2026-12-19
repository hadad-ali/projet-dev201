<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    return view('welcome');

});

Route::get('/bonjour', function () {

    return view('bonjour');

});

Route::get('/about-us', function () {

    return view('about');

});

Route::get('/contact', function () {

    return view('contact');

});

Route::get('/bonjour/{nom}', function ($nom) {
    return view('bonjour', compact('nom'));
    // compact('nom')
    // [
    //     'nom'=>$nom
    // ]

});

// 404

// a faire , creation d' 1 ROUTE  => 1 view
// bonjour/h/ali => bonjour Mr Ali
// bonjour/f/sanae => bonjour Madame sanae
// bonjour/xyz/mohamed => bonjour mohamed

