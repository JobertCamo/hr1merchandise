<?php

use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {
    public $dateTime;
    public $location;

    public function submit(Application $application) {
        
        $this->validate([
           'dateTime' => 'required|date',
           'location' => 'required|string|max:255',
        ]);

        $application->scheduled_interview = $this->dateTime;
        $application->location = $this->location;
        $application->save();
        $this->reset();
        return redirect('applicants/interview')->with('success', 'Application schedule updated successfully.');

    }
    
}; ?>

<form wire:submit="submit(`${selectedApplicant.id}`)" class="space-y-4">
        <div>
            <label for="type" class="block text-gray-700 font-medium mb-2">Applicant Name</label>
            <select id="type" readonly class="@error('id') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="" x-text="selectedApplicant.first_name"></option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Interview Date</label>
            <input type="datetime-local" wire:model="dateTime" class="@error('dateTime') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Location / Link</label>
            <input type="text" wire:model="location" placeholder="Enter interview location or link" class=" @error('location') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
        </div>
        <!-- Actions -->
        <div class="flex justify-end gap-3 mt-6">
            <button type="button" @click="showEdit = false" class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700">
                Cancel
            </button>
            <button type="submit" class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                Save Schedule
            </button>
        </div>
</form>
