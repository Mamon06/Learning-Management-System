<?php

use App\Livewire\Backend\Dashboard\Admin\Category\IndexComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// category
Route::get('/categories', IndexComponent::class)->name('category.index');
Route::get('/courses', IndexComponent::class)->name('course.index');
