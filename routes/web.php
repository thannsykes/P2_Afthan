<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/surat-lamaran');
});

Route::get('/surat-lamaran', function () {
    return view('surat');
});
