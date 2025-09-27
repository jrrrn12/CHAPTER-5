<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobsController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['employer', 'tags'])->get();

        return view('jobs', [
            'jobs' => $jobs,
            'heading' => 'Available Jobs', // ✅ Fix: pass $heading to view
        ]);
    }

    public function show($id)
    {
        $job = Job::with(['employer', 'tags'])->findOrFail($id);

        return view('job', [
            'job' => $job,
            'heading' => $job->title, // ✅ Optional: use job title as heading
        ]);
    }
}
