<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\etalasescontroller;

Route::resource('/etalases', etalasescontroller::class);
