<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages/beranda');
});




Route::get('/about',function(){
    $biodata = [
      'nama'=>'indah dwi pancari',
        'umur'=>20,
        'alamat'=>'tanjung morawa, limau manis',
    ];
    return view('pages. about', $biodata);
});

Route::view('/contact', 'pages.contact');