<?php

use Illuminate\Support\Facades\Route;
use App\Models\JOBSMODEL;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Jobs\TransalateJob;

Route::get('/test', function () {

    $job = JOBSMODEL::find(1);

    TransalateJob::dispatch($job);

    return 'Done';
});


Route::view('/', 'home');

Route::controller(JobController::class)->group(function () {
    Route::get('/jobs', 'index');
    Route::get('/jobs/create', 'create');
    Route::post('/jobs', 'store')
    ->middleware('auth');
    Route::get('/jobs/{job}', 'show');
    Route::get('/jobs/{job}/edit', 'edit')
    ->middleware(['auth' , 'can:edit,job']);
    Route::patch('/jobs/{job}', 'update');
    Route::delete('/jobs/{job}', 'destroy');
});

Route::view('/contact','contact');
Route::get('/register' , [RegisterUserController::class, 'create']);
Route::post('/register' , [RegisterUserController::class, 'store']);
Route::get('/login' , [SessionController::class, 'create'])->name('login');
Route::post('/login' , [SessionController::class, 'store']);
Route::post('/logout' , [SessionController::class, 'destroy']);