<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;

class JobPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Job::query();

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $jobs = $query->paginate(10)->withQueryString();


        return view('applicant.jobs', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Job $job)
    {
        return view('applicant.apply', ['job' => $job]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Job $job)
    {
        $validated = $request->validate([
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'address' => 'required|string|',
            'contact' => 'required|numeric',
            'gender' => 'required',
            'birthdate' => 'required|string',
            'education' => 'required|string',
            'resume' => ['nullable', File::types(['pdf'])],
        ]);

        if($request->hasFile('resume')) {
            $validated['resume'] = $request->file('resume')->store('resumes', 'public');
        }
        
        Auth::user()->profile()->updateOrCreate(
            [],        
            $validated
        );
        


        Auth::user()->applications()->updateOrCreate([
            'job_id' => $job->id,
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'address' => $validated['address'],
            'contact' => $validated['contact'],
            'gender' => $validated['gender'],
            'birthdate' => $validated['birthdate'],
            'education' => $validated['education'],
            'resume' => Auth::user()->profile()->first()->resume,
            'status' => 'Pending',
        ]);

        return redirect('/')->with('success', 'Your application has been submitted successfully.');        

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
