<?php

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

Route::prefix('student/dashboard/')->group(function() {
    Route::get('/', 'StudentController@index')->name('student.dashboard');
    Route::prefix('profile')->group(function() {
        Route::get('/', 'ProfileController@index')->name('student.profile');
        Route::put('/update', 'ProfileController@update')->name('student.profile.update');
        Route::put('/update-password', 'ProfileController@updatePassword')->name('student.profile.updatePassword');
    });

});
