<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




//shared Routes
Route::middleware(['auth','role:admin,company-owner'])->group(function () {
    Route::get('/',[DashboardController::class, 'index'])->name('dashboard');
      
        //job application
         Route::resource('job-application',JobApplicationController::class);
          Route::put('job-application/{id}/restore',[JobApplicationController::class,'restore'])->name('job-application.restore');
   
         //job category
        Route::resource('job-categories',JobCategoryController::class,);
        Route::put('job-categories/{id}/restore',[JobCategoryController::class,'restore'])->name('job-categories.restore');
   
        //job vacancy 
        Route::resource('job-vacancies',JobVacancyController::class);
        Route::put('job-vacancies/{id}/restore',[JobVacancyController::class,'restore'])->name('job-vacancies.restore');
    
       
       
   
   
});

Route::middleware(['auth','role:company-owner'])->group(function(){

    //company routes
    Route::get('/my-company',[CompanyController::class,'show'])->name('my-company.show');
    Route::get('/my-company/edit',[CompanyController::class,'edit'])->name('my-company.edit');
    Route::put('/my-company',[CompanyController::class,'update'])->name('my-company.update');
});

Route::middleware(['auth','role:admin'])->group(function(){
     //users 
     Route::resource('users',UserController::class);
     Route::put('users/{id}/restore',[UserController::class,'restore'])->name('users.restore');

      //job category
     Route::resource('job-categories',JobCategoryController::class,);
     Route::put('job-categories/{id}/restore',[JobCategoryController::class,'restore'])->name('job-categories.restore');

        //companies
        Route::resource('companies',CompanyController::class);
        Route::put('companies/{id}/restore',[CompanyController::class,'restore'])->name('companies.restore');

});

require __DIR__.'/auth.php';
