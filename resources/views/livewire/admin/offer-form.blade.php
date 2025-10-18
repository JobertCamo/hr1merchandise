<?php

use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {
    public $id;
    public $offered_salary;
    public $notes;

    public function submit() {

        $this->validate([
           'id' => 'required|exists:applications,id',
           'offered_salary' => 'required|numeric',
           'notes' => 'required|string',
        ]);
        $application = Application::find($this->id);
        $application->offered_salary = $this->offered_salary;
        $application->notes = $this->notes;
        $application->status = 'Offered';
        $application->save();
        $this->reset();
        return redirect('applicants/offer')->with('success', 'Offer sent successfully.');

    } 
    
    public function getApplicants() {
        return Application::where('status', 'Passed Interview')->get();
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
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Send Offer</h2>

      <!-- Schedule Form -->
      <form wire:submit.prevent="submit" class="space-y-4">

            <div>
                <label for="type" class="block text-gray-700 font-medium mb-2">Applicant Name</label>
                <select id="type" name="type" wire:model='id' class="@error('id') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Select Candidate</option>
                    @forelse ($applicants as $applicant)
                        <option value="{{ $applicant->id }}">{{ $applicant->first_name . ' ' . $applicant->last_name }}</option>
                    @empty
                        <option value="">No Pending Offer</option>
                    @endforelse
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Offer Salary</label>
                <input type="number" wire:model="offered_salary" placeholder="Enter offer salary" class="@error('offered_salary') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500">
                <x-input-error :messages="$errors->get('offered_salary')" class="mt-2" />
            </div>


            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Notes</label>
                <textarea wire:model="notes" rows="3" placeholder="Add additional notes here..." class="@error('notes') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500"></textarea>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" @click="sc = false"
                        class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700">
                    Cancel
                </button>
                <button type="submit"
                        class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                    Send Offer
                </button>
            </div>
      </form>

    </div>
  </div>
</div>
