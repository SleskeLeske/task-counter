<?php

use App\Http\Controllers\API\APIController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


/*TODO: Add middleware to all routes */

Route::get('/', [App\Http\Controllers\PageController::class, 'index'])->name('pages.index');

Route::get('test', [App\Http\Controllers\TestController::class, 'index'])->name('test.index');

Route::get('/testtest', function () {
    $modelName = "Test";

    Artisan::call('make:model', [
        'name' => $modelName,
        '--migration' => true,
        '--controller' => true,
        '--resource' => true,
        '--force' => true,
    ]);
})->name('test.test');


/*course routes*/
Route::get('/course/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/users/send-new-login-info/{id}', [UserController::class, 'sendNewLoginInfo'])
    ->name('users.send-new-login-info')
    ->middleware('admin');




Route::get('/articles', [FrontController::class, 'index'])->middleware(CheckAdminMiddleware::class)->name('articles.index');
Route::get('/article/{article}', [FrontController::class, 'show'])->name('articles.show');

/*Component routes*/

/*Variant routes*/
Route::get('/{component}/variants/{variant}', [App\Http\Controllers\ComponentVariantController::class, 'show'])
    ->name('components.variants.show');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])
    ->name('cart.index');

/*keep this route at the bottom of the file*/
Route::get('/{page}', [App\Http\Controllers\PageController::class, 'show'])->name('pages.show');
