<?php

use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {

    public $id;
    public $dateTime;
    public $location;

    public function submit() {

        $this->validate([
           'id' => 'required|exists:applications,id',
           'dateTime' => 'required|date',
           'location' => 'required|string|max:255',
        ]);
        $application = Application::find($this->id);
        $application->scheduled_interview = $this->dateTime;
        $application->location = $this->location;
        $application->status = 'Scheduled';
        $application->save();
        $this->reset();
        return redirect('applicants/interview')->with('success', 'Application status updated successfully.');

    } 
    
    public function getApplicants() {
        return Application::where('status', 'Pending Interview')->get();
    }
    
    public function with() {
        return [
            'applicants' => $this->getApplicants(),
        ];
    }
    
}; ?>

<div>
  <div x-show="sc"  x-cloak
       class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50"
       >
    <div @click.away="sc = false"
         class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">

      <!-- Header -->
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Schedule Interview</h2>

      <!-- Schedule Form -->
      <form wire:submit.prevent="submit" class="space-y-4">

            <div>
                <label for="type" class="block text-gray-700 font-medium">Applicant Name</label>
                <select id="type" name="type" wire:model='id' class="@error('id') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Select Candidate</option>
                    @forelse ($applicants as $applicant)
                        <option value="{{ $applicant->id }}">{{ $applicant->first_name . ' ' . $applicant->last_name }}</option>
                    @empty
                        <option value="">No Pending Interview</option>
                    @endforelse
                </select>
            </div>
            
            <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Interview Date</label>
            <input type="datetime-local" wire:model="dateTime"
                    class="@error('dateTime') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
            </div>


            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Location / Link</label>
                <input type="text" wire:model="location" placeholder="Enter interview location or link"
                        class=" @error('location') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
            </div>

            {{-- <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Notes</label>
            <textarea rows="3" placeholder="Add additional notes (optional)"
                        class="@error('notes') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500"></textarea>
            </div> --}}

            <!-- Actions -->
            <div class="flex justify-end gap-3 mt-6">
            <button type="button" @click="sc = false"
                    class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700">
                Cancel
            </button>
            <button type="submit"
                    class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                Save Schedule
            </button>
            </div>
      </form>

    </div>
  </div>
</div>
