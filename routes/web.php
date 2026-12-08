<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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
Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localizationRedirect', 'localeViewPath', 'locale']], function () {
    Route::get('/', 'AppController@index')->name('homePage');
    Route::get('/events', 'AppController@events')->name('events');
    Route::get('/event/{id}/{slug?}', 'AppController@event')->name('event');
    Route::get('/news', 'AppController@news')->name('news');
    Route::get('/news-details/{id}/{slug?}', 'AppController@newsDetails')->name('news-details');
    Route::get('/announcements', 'AppController@announcements')->name('announcements');
    Route::get('announcement/{id}/{slug?}', 'AppController@announcement')->name('announcement');
    Route::get('/page/{id}/{slug?}', 'AppController@page')->name('page');

    Route::prefix('student-affairs')->group(function () {
        Route::get('/', 'StudentAffairsController@index');
        Route::get('/services', 'StudentAffairsController@services')->name('std.services');
        Route::get('/news', 'StudentAffairsController@news')->name('std.news');
        Route::get('/news-details/{id}/{slug?}', 'StudentAffairsController@newsDetails')->name('std.news-details');
        Route::get('/page/{id}/{slug?}', 'StudentAffairsController@page')->name('std.page');
    });

    Route::prefix('postgraduate-affairs')->group(function () {
        Route::get('/', 'PostgraduateAffairsController@index');
        Route::get('/services', 'PostgraduateAffairsController@services')->name('pstd.services');
        Route::get('/news', 'PostgraduateAffairsController@news')->name('pstd.news');
        Route::get('/news-details/{id}/{slug?}', 'PostgraduateAffairsController@newsDetails')->name('pstd.news-details');
        Route::get('/page/{id}/{slug?}', 'PostgraduateAffairsController@page')->name('pstd.page');
    });

    Route::prefix('environmental-sector')->group(function () {
        Route::get('/', 'CommunitySectorController@index');
        Route::get('/services', 'CommunitySectorController@services')->name('ce.services');
        Route::get('/news', 'CommunitySectorController@news')->name('ce.news');
        Route::get('/news-details/{id}/{slug?}', 'CommunitySectorController@newsDetails')->name('ce.news-details');
        Route::get('/page/{id}/{slug?}', 'CommunitySectorController@page')->name('ce.page');
    });

    Route::get('/postgraduateResults', 'ResultController@index')->name('results.index');
    Route::post('/postgraduateResults/result', 'ResultController@result')->name('results.result');
    Route::get('/postgraduateResults/result', function () {
        return redirect()->route('results.index');
    });

    Route::get('/sign-language', function () {
        return view('sign-language.index');
    });
    Route::get('/sign-language/dictionary', 'SignLanguageController@index');
    Route::get('/register-user',  'StdController@index');

    Route::post('/register-user',  'StdController@store')->name('user.register');

    Route::prefix('student')->name('student.')->group(function () {
        Route::middleware('guest:student')->group(function () {
            Route::get('/login', 'Auth\Student\StudentAuthController@showLoginForm')->name('login');

            Route::post('/login', 'Auth\Student\StudentAuthController@login')->name('login');

            Route::post('/logout', 'Auth\Student\StudentAuthController@logout')->name('logout');

            Route::get('/follow-register-status', 'StdController@followRegisterStatus')->name('followRegisterStatus');

            Route::get('/search', 'StdController@search')->name('search');
        });
    });

    Route::prefix('student-services')->middleware('auth:student')->name('student-services.')->group(function () {
        Route::prefix('availability')->name('availability-service.')->group(function () {
            Route::get('/','AvailabilityController@index')->name('index') ;
            Route::post('/store','AvailabilityController@store')->name('store') ;
        });
        Route::prefix('courses')->name('courses.')->group(function () {
            Route::get('/','CourseController@index')->name('index') ;
            Route::post('/store','CourseController@store')->name('store') ;
        });
        Route::prefix('devices')->name('devices.')->group(function () {
            Route::get('/','DeviceController@index')->name('index') ;
            Route::post('/store','DeviceController@store')->name('store') ;
        });


    });

});



Route::get('/get-departments/{faculty}', 'StdController@getDepartments')
    ->name('get.departments');

Route::prefix('dashboard')->group(function () {
    Auth::routes(['register' => 'false']);
});
