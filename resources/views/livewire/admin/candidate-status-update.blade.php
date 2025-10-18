<?php

use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {

    public $application;

    
    
}; ?>

<div x-show="op1 === 'upd'" x-cloak class="fixed inset-0  bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <form action="/applicant/edit/ }}" method="POST">
            @csrf
            @method('PUT')
            <h2 class="text-xl sm:text-2xl font-bold mb-4">Update Candidate {{ $application }}</h2>
            <input type="text" id="candidateName" value="applicant.first_name . ' ' . applicant.last_name" readonly
                class="w-full border border-gray-300 rounded-lg p-2 mb-3 text-sm sm:text-base" 
                placeholder="Candidate Name">
            <select id="candidateStatus" name="status"
                class="w-full border border-gray-300 rounded-lg p-2 mb-3 text-sm sm:text-base">
                <option :value=" $applicant.status "></option>
                <option value="Pending Interview">Pending Interview</option>
                <option value="Under Review">Under Review</option>
                <option value="Rejected">Rejected</option>
            </select>
            <div class="flex justify-between gap-3">
                <button type="submit"
                    class="w-1/2 bg-blue-500 text-white py-2 text-sm sm:text-base rounded-lg hover:bg-blue-600 transition">
                    Save Changes
                </button>
                <button @click="op1 = ' '"  type="button"
                    class="w-1/2 bg-red-500 text-white py-2 text-sm sm:text-base rounded-lg hover:bg-red-600 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
