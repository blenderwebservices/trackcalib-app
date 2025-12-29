<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Models\CalibrationJob;

Route::get('/', function () {
    $jobs = CalibrationJob::with(['equipment', 'technician'])->latest()->get();
    $selectedJob = null;
    
    if (request()->has('job')) {
        $selectedJob = CalibrationJob::with(['equipment', 'technician'])->find(request('job'));
    }

    return view('welcome', compact('jobs', 'selectedJob'));
});
