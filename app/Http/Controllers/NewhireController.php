<?php

namespace App\Http\Controllers;

use App\Models\Newhire;
use Illuminate\Http\Request;

class NewhireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $newhires = Newhire::with('user')->latest()->paginate(10);
        // return view('admin.applicants.employee-list', compact('newhires'));

        
        $query = Newhire::with(['user']);

        // Apply filters dynamically
        if ($request->filled('first_name')) {
            $query->where('first_name', 'like', '%' . $request->first_name . '%');
        }

        $newhires = $query->paginate(10)->appends($request->query());

        return view('admin.applicants.employee-list', compact('newhires'));

        
        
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
