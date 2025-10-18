<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $applicants = Application::with(['user', 'job'])
                        ->where('status', 'Scheduled')
                        ->latest()
                        ->paginate(10);

        return view('admin.applicants.candidate-schedule', compact('applicants'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        $application->update([
            'scheduled_interview' => null,
            'location' => null,
            'status' => 'Pending Interview',
        ]);

        return redirect()->route('interview.index')->with('success', 'Interview schedule has been cancelled.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        $request->validate([
            'dateTime' => 'required|date',
            'location' => 'required|string',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
