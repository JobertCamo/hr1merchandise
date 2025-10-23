<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Newhire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Auth::user()
            ->applications()
            ->with(['user', 'job']); // eager load relationships

        // Filter by application status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by job title
        if ($request->filled('title')) {
            $query->whereHas('job', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->title . '%');
            });
        }

        // Pagination with query string preserved
        $applications = $query->paginate(10)->withQueryString();

        return view('applicant.home.my-applications', compact('applications'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function interviews(){
        $applications = Auth::user()->applications()
            ->where('status', 'Scheduled')
            ->latest()
            ->paginate(10);
        return view('applicant.home.my-interviews', compact('applications'));
    }


    public function jobOffers()
    {
        $applications = Auth::user()->applications()
            ->with('job')
            ->whereIn('status', ['Offered', 'Accepted', 'Hired'])
            ->latest()
            ->paginate(10);
        return view('applicant.home.my-job-offers', compact('applications'));
    }

    public function offerUpdate(Application $application)
    {
        $application->update([
            'status' => 'Accepted',
        ]);

        return redirect('/myOffers')->with('success', 'Job offer has been accepted wait for next step.');

    }

    public function evaluations()
    {
        $newhires = Newhire::with('evaluations')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->paginate(10);

        return view('applicant.home.evaluation-list', compact('newhires'));
    }
    
    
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
