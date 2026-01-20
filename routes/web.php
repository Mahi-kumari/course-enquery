<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnquiryController;




Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');


Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');


Route::get('/enquiry', [EnquiryController::class, 'create'])->name('enquiry.create');

// 5. Submit Enquiry
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');

// 6. Thank You Page
Route::get('/enquiry/thank-you', [EnquiryController::class, 'thankYou'])->name('enquiry.thankyou');

// 7. Fallback Route 
Route::fallback(function ($url) {
    return view('errors.custom-404', ['url' => $url]);
});