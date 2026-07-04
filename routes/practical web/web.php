<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return "Home Page";
});
Route::get('/about', function (){
    return "This is the About Page";
});

Route::get('/contact', function (){
    return "This is the Contact Page";
});

Route::get('user/{name}', function ($name){
    return "Hello, $name";
});

Route::get('product/{id}/{name}', function ($id, $name){
    return "Product ID: $id, Name: $name";
});

Route::get('/welcome/{name?}', function ($name = 'Guest') {
    return "Welcome, $name!";
});

Route::get('/dashboard', function () {
    return "This is the Dashboard";
})->name('dashboard');

Route::get('/home', function () {
    return redirect('dashboard');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/profile', function () {
    return "This is the my Profile Page";
});

Route::get('/student/{name}', function ($name) {
    return "Student Name: $name";
});

Route::get('/greeting/{name?}', function ($name = 'Guest') {
    return "Hello, $name!";
});

Route::get('contact', function () {
    return view('contact');
});