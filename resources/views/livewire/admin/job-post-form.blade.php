<?php

use App\Models\Job;
use Livewire\Volt\Component;

new class extends Component {

    public $title;
    public $location;
    public $job_type;
    public $job_sched;
    public $salary;
    public $requirements;
    public $description;

    public function submit() {
        $job = $this->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|string',
            'job_sched' => 'required|string',
            'salary' => 'required|string|max:255',
            'requirements' => 'required|string',
            'description' => 'required|string',
        ]);

        Job::create($job);

        $this->reset();

        return redirect('job-posting')->with('success', 'Job posted successfully!');


    }
    
}; ?>

<form wire:submit.prevent="submit">
    <div class="grid grid-cols-2 gap-5">
        <div>
            <label class="block font-medium text-sm sm:text-base">Job Title</label>
            <input wire:model="title" type="text" class="w-full @error('title') border-red-500 placeholder-red-500 @enderror border border-gray-300 border p-2 rounded text-sm sm:text-base" placeholder="Enter job title">
        </div>

        <div>
            <label class="block  font-medium text-sm sm:text-base">Location</label>
            <input wire:model="location" type="text" class="w-full @error('location') border-red-500 placeholder-red-500 @enderror border border-gray-300 border p-2 rounded text-sm sm:text-base" placeholder="Enter job title">
        </div>

        <div>
            <label for="type" class="block text-gray-700 font-medium">Job Schedule</label>
            <select id="type" name="type" wire:model='job_sched'
              class="@error('job_sched') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="">Select</option>
              <option value="On-site">On-site</option>
              <option value="WFH">WFH</option>
              <option value="Hybrid">Hybrid</option>
            </select>
        </div>

        <div>
            <label for="type" class="block text-gray-700 font-medium">Job Type</label>
            <select id="type" name="type" wire:model='job_type'
              class="@error('job_type') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="">Select</option>
              <option value="Full-Time">Full-Time</option>
              <option value="Part-Time">Part-Time</option>
              <option value="Internship">Internship</option>
            </select>
        </div>

    </div>

    <label class="block  font-medium text-sm sm:text-base">Salary</label>
    <input type="text" wire:model="salary" class="w-full @error('salary') border-red-500 placeholder-red-500 @enderror border border-gray-300 border p-2 rounded text-sm sm:text-base" placeholder="Enter job title">

    <label class="block mb-2 font-medium text-sm sm:text-base">Requirements</label>
    <textarea wire:model="requirements" class="w-full @error('requirements') border-red-500 placeholder-red-500 @enderror border border-gray-300 border p-2 rounded mb-3 text-sm sm:text-base" rows="3" placeholder="Enter job requirements"></textarea>

    <label class="block mb-2 font-medium text-sm sm:text-base">Description</label>
    <textarea wire:model="description" class="w-full @error('description') border-red-500 placeholder-red-500 @enderror border border-gray-300 border p-2 rounded mb-3 text-sm sm:text-base" rows="3" placeholder="Enter job description"></textarea>
    {{-- <x-input-error :messages="$errors->get('description')" class="mt-2" /> --}}

    <div class="flex gap-2">
        <button type="submit" class="flex-1 bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition text-sm sm:text-base">Save</button>
        <button type="button" onclick="closeJobModal()" class="flex-1 bg-gray-400 text-white py-2 rounded-lg hover:bg-gray-500 transition text-sm sm:text-base">Cancel</button>
    </div>
</form>
