<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\TitleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReadallController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Models\Student;
use App\Models\Course;


Route::get('/', [Pagecontroller::class, 'home']);
Route::get('/about', [Pagecontroller::class, 'about']);
Route::get('/contact', [Pagecontroller::class, 'contact']);
Route::post('/contact', [Pagecontroller::class, 'store'])->name('contact.store');
Route::get('/readall/{post}', [ReadallController::class, 'show'])->name('readall.show');



Route::get('students', [StudentController::class, 'index'])->name('students.index');
Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('students', [StudentController::class, 'store'])->name('students.store');
Route::get('students/{id}', [StudentController::class, 'show'])->name('students.show');
Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::DELETE('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy'); 

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('titles', TitleController::class); 

Route::resource('posts', PostController::class);

Route::get('posts/{id}', [PostController::class, 'show'])->name('posts.show');

Route::get('/', [Homecontroller::class, 'index'])->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('heroes', HeroController::class);

Route::resource('abouts', AboutController::class);

Route::resource('contacts', ContactController::class);
Route::get('contacts/{contact}/delete', [ContactController::class, 'destroy'])->name('contacts.delete');





