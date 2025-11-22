<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use App\Jobs\TranslateJob;
use App\Models\Job;
use App\Http\Controllers\HomeController;
 
Route::get('test',function(){
    $job=Job::first();
    TranslateJob::dispatch($job);
//     \Illuminate\Support\Facades\Mail::to('mmdizedino@gmail.com')->send(
//         new \App\Mail\JobPosted()
//     );
     return 'done';
 });


Route::get('/', [JobController::class, 'home']);
Route::view('/contacts','contacts');

Route::Resource('jobs',JobController::class);
Route::middleware('auth')->group(function () {
    
    Route::resource('jobs', JobController::class)->except(['index', 'show']);
    Route::get('/myJobs', [JobController::class, 'myJobs'])->name('jobs.myJobs')->middleware('auth');

});


Route::get('/register',[RegisteredUserController::class,'create']);
Route::post('/register',[RegisteredUserController::class,'store']);

Route::get('/login',[SessionController::class,'create'])->name('login');
Route::post('/login',[SessionController::class,'store']);
Route::post('/logout',[SessionController::class,'destroy']);

Route::middleware('auth')->group(function () {
    Route::get('/jobs/{job}/apply', [ApplicantController::class, 'create'])->name('apply.form');
    Route::post('/jobs/{job}/apply', [ApplicantController::class, 'store'])->name('apply.store');
});


