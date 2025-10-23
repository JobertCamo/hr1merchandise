<?php

use App\Models\Job;
use App\Models\Newhire;
use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {

    public function with() {
        return [
            'totalApplicants' => Application::count(),
            'totalJobPosts' => Job::count(),
            'hiredApplicants' => Newhire::count(),
            'pendingRequests' => Application::where('status', 'Pending')->count(),
        ];
    }
    
}; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white shadow rounded-lg p-5 text-center">
        <h2 class="text-lg font-semibold text-gray-700">Total Applicants</h2>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalApplicants }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-5 text-center">
        <h2 class="text-lg font-semibold text-gray-700">Total Job Posts</h2>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalJobPosts }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-5 text-center">
        <h2 class="text-lg font-semibold text-gray-700">Hired</h2>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $hiredApplicants }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-5 text-center">
        <h2 class="text-lg font-semibold text-gray-700">Pending Requests</h2>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $pendingRequests }}</p>
    </div>
</div>
