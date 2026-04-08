<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


//yha hum signal route se sabhi method ko call krte hai
// Route::resource('users',UserController::class);  

//Hum Chahte hai ki UserController ke under me sabhi method ka user nhi  karu to yha pr kuchh aise likh skte hai
// Route::resource('users',UserController::class)->only([
//     'create','update','show'
// ]);

//hum Chahte hai ki kewal ye method chhor ke sabhi user karu to 
// Route::resource('users',UserController::class)->except([
//     'update'
// ]);

//Ab Hum Chahte hai Route Name Change krna to 
// Route::resource('users',UserController::class)->names([
//     'create' => 'users.build',
//     'show' => 'users.view'
// ]); 


Route::resource('users',UserController::class);
//Nested Resource Controller
Route::resource('users.comments',CommentController::class)->shallow();   //shallow() function id bata hai kiska lena hai kiska nhi