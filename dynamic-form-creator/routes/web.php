<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Admin\FormController;

use App\Http\Controllers\User\FormSubmissionController;

 Route::get('/', [ LoginController::class, 'showLoginForm'])->name('login-form');

     Route::post('/', [ LoginController::class, 'login'])->name('login');


    Route::get('/register', [ RegisterController::class, 'showRegistrationForm'])->name('register-form');

     Route::post('/register', [ RegisterController::class, 'register'])->name('register');


     Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {


              Route::get('/forms', [FormController::class, 'index'])->name('forms.index');

              Route::get('/forms/create', [FormController::class, 'create'])->name('forms.create');

               Route::post('/forms', [FormController::class, 'store'])->name('forms.store');

                 Route::get('/forms/{form}/responses', [FormController::class, 'responses'])->name('forms.responses');

                Route::delete('/forms/{form}', [FormController::class, 'destroy'])->name('forms.destroy');
     });


     Route::prefix('forms')->name('user.')->group(function () {

        Route::get('/', [FormSubmissionController::class, 'index'])->name('forms.index');

        Route::get('/{form}', [FormSubmissionController::class, 'show'])->name('forms.show');

        Route::post('/{formId}', [FormSubmissionController::class, 'submit'])->name('forms.submit');

     });