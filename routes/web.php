<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('tickets/form');
});

Route::get('/edit', function () {
    return view('tickets/editForm');
});


