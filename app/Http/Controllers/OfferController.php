<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applicants = Application::with(['user', 'job'])
                        ->whereIn('status', ['Offered', 'Accepted'])
                        ->latest()
                        ->paginate(10);

        return view('admin.applicants.candidate-offer', compact('applicants'));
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        $application->update([
            'status' => 'Pending Interview',
            'offered_salary' => null,
            'notes' => null,
        ]);

        return redirect()->back()->with('success', 'Offer has been cancelled.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
