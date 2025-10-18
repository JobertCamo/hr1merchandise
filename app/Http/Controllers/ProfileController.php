<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Newhire;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(Application $application)
    {
        return view('admin.applicants.candidate-profile', ['application' => $application]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        $application->update([
            'scheduled_interview' => null,
            'location' => null,
            'status' => 'Hired',
        ]);

        Newhire::create([
            'user_id' => $application->user->id,
            'first_name' => $application->first_name,
            'middle_name' => $application->middle_name,
            'last_name' => $application->last_name,
            'position' => $application->job->title,
            'salary' => $application->offered_salary,
            'contact' => $application->contact,
            'address' => $application->address,
            'gender' => $application->gender,
            'birthdate' => $application->birthdate,
        ]);
        // return redirect()->route('profile.show', $application->id)->with('success', 'Applicant has been hired and added to New Hires.');
        return redirect('/applicants/interview')->with('success', 'Applicant has been hired and added to New Hires.');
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
