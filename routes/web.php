<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route:: get('/about', function () {
    return view('about.about', ["name" => "Nagarjuna"]);
});


Route::get('teas', function () {
    $teas = ['Green Tea', 'Black Tea', 'Oolong Tea', 'White Tea'];
    return view('teas.index', ["teas" => $teas]);
});

Route::get('teas/{id}', function ($id) {
    $teas = ['Green Tea', 'Black Tea', 'Oolong Tea', 'White Tea'];
    // if ($id < 1 || $id > count($teas)) {
    //     abort(404);
    // }
    return view('teas.index', ["tea" => $teas[$id - 1]]);
});