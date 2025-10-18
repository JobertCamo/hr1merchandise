<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::with('applications')->latest()->paginate(10);
        return view('admin.jobs.job-posting', ['jobs' => $jobs]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $applicants = $job->applications()->with('user')->latest()->paginate(10);
        return view('admin.jobs.job-applicants', ['job' => $job, 'applicants' => $applicants]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        return view('admin.jobs.job-edit', ['job' => $job]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'job_sched' => 'required|string',
            'job_type' => 'required|string',
            'location' => 'required|string',
            'salary' => 'required|string',
            'requirements' => 'required|string',
            'description' => 'required|string',
        ]);
        
        $job->update($data);

        return redirect('job-posting')->with('success', 'Job Updated Successfully');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        $job->delete();
        return redirect('job-posting')->with('success', 'Job Deleted Successfully');
    }
}
