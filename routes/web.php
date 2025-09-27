<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;

Route::get('/', function () {
    return view('home'); 
});

Route::get('/jobs', function () {
    return view('jobs', [
        
        'jobs' => Job::with('employer')->paginate(5)
    ]);
});
