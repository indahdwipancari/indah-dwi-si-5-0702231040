<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('about', function(){
    return view('about');
});

Route::get('mahasiswa', function (){
    $nim = [0702231040,0702231041,0702231042];
    $nama = ['Indah','Meiranda','Wilona'];
    $jumlah = count($nim);
    return view('mahasiswa', compact('nim', 'jumlah','nama'));
});

Route::get('profile', function(){
    $nama = 'indah dwi pancari';
    //return view('profile', compact('nama'));
    return view('profile')->with('nama', $nama);
});

//Route::get('array', function(){
   // $nilai_awal = 1;
    //while ($nilai_awal <= 5) {
         // echo 'Hallo Laravel ' . $nilai_awal . 'x<br>';
         // $nilai_awal++;
    //}
//});




