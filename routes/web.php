<?php

use App\Http\Controllers\CalMarkController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
            // Calculator

Route::get('/cal', function(){
    return view('cal');
});

Route::get('/calinput',[CalMarkController::class,'calinput']);

            // Marksheet

Route::get('/mark', function(){
    return view('mark');
});

Route::get('/markinput',[CalMarkController::class,'markinput']);


            // Calculator Ajax

Route::get('/calajax',function(){
    return view('calajax');
});

Route::get('/ajaxinputCal',[CalMarkController::class,'ajaxinputCal']);

            // Marksheet Ajax

Route::get('/markajax',function(){
    return view('markajax');
});

Route::get('/ajaxinputMark',[CalMarkController::class,'ajaxinputMark']);