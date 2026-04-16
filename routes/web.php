<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Ecommerce;
use App\Http\Controllers\SchollController;
use App\Http\Controllers\ItemController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', function () {
    return view('products');
});
Route::get('/test', function () {
   return ('welcome');
});

route::get('/tuwaiq/satr', function () {
   return "Welcome To Tuwaiq";
});

Route::get('/firstcode',[HomeController::class,'first_code']);

Route::get('/show/{id}',[HomeController::class,'ShowValue']);

Route::get('/add/{n1}/{n2}',[HomeController::class,'Add']);

Route::get('/items',[HomeController::class,'Items'])->name('x');

Route::get('/student/{name}/{age}/{degree}', [SchollController::class, 'StudentInfo']);

Route::get('/item', [ItemController::class, 'show']);

Route::get('/senddata/{firstname}/{lastname}',[HomeController::class,'print_data'])->name('send');

Route::get('/student/{st_name}/{phone}/{bus_no}', [HomeController::class, 'student_data'])->name('student_data');

Route::get('/cmp',[HomeController::class,'cmp'])->name('cmp');

Route::get('/camps',[HomeController::class,'camps'])->name('camps');

Route::get('/depts',[HomeController::class,'my_depts']);

Route::get('/cars',[Ecommerce::class,'List_Cars'])->name('cars');

