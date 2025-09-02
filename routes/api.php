<?php

use Illuminate\Http\Request;
use App\Http\Controllers\API\APIController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\APICourseController;


Route::prefix('v1/')
    ->name('api.')
    ->group(function () {



        Route::get('/test', [APIController::class, 'test'])->name('test');

        /*CRUD API ROUTES*/
        Route::get('/courses', [APICourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [APICourseController::class, 'show'])->name('courses.show');
        Route::post('/courses', [APICourseController::class, 'store'])->name('courses.store');
        Route::put('/courses/{course}', [APICourseController::class, 'edit'])->name('courses.update');
        Route::delete('/courses/{course}', [APICourseController::class, 'destroy'])->name('courses.destroy');


        /*UPDATE USER SPECIFIC COURSE DATA, SUCH AS PROGRESS, COMPLETION, ETC.*/

        Route::get('/courses/{course}/course-user-data/', [APICourseController::class, 'userData'])
            ->name('courses.userData');

        /*Login user data*/
        Route::get('/app/login', [APIController::class, 'appLogin'])->name('appLogin')->middleware('auth:sanctum');
    });
