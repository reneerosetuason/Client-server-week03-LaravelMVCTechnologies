<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;

// Home page: displays the landing page with hero banner, company intro, featured services, and call-to-action.
Route::get('/', [CompanyController::class, 'home'])->name('home');

// About page: displays company history, mission, vision, core values, and team introduction.
Route::get('/about', [CompanyController::class, 'about'])->name('about');

// Services page: displays the six services offered by the company.
Route::get('/services', [CompanyController::class, 'services'])->name('services');

// Contact page: displays the contact form, address, email, phone, and social media links.
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');