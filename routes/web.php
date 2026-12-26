<?php

use Illuminate\Support\Facades\Route;

// abc.com/
// abc.com/bonjour
// abc.com/about-us  => return view about.blade.php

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

// abc.com/bonjour/omar
// abc.com/bonjour/ali
// abc.com/bonjour/zadazdnzadnzad

Route::get('/bonjour/{nom}', function ($nom) {

    return view('bonjour', compact('nom'));

    // compact('nom')
    // [
    //     'nom'=>$nom
    // ]

});

// a faire , creation d' 1 ROUTE  => 1 view
// bonjour/h/ali => bonjour Mr Ali
// bonjour/f/sanae => bonjour Madame sanae
// bonjour/xyz/mohamed => bonjour mohamed



//EXEMPLE :  bonjour/h/ali
Route::get('/bonjour/{gender}/{nom}',
 function ($gender, $nom) {
    
    //  $gender = "h"
    //  $nom = "ali"
    if ($gender == 'h') {
        $nom = "Mr " . $nom ;
        //  $nom = "Mr ali"
    }

    if ($gender == 'f') {
        $nom = "Madame " . $nom ;
    }

    return view("bonjour",compact("nom"));

});
