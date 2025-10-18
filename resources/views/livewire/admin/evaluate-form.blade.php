<?php

use Livewire\Volt\Component;

new class extends Component {

    public $status;

    public function submit($applicationId) {

        $msg = '';
        
        $this->validate([
           'status' => 'required|string',
        ]);

        if($this->status === 'Rejected') {
            $msg = 'Application rejected successfully.';
        } else {
            $msg = 'Application passed the interview successfully.';
        }

        $application = \App\Models\Application::find($applicationId);
        $application->status = $this->status;
        $application->save();
        $this->reset();
        return redirect('applicants/interview')->with('success', $msg);

    }
    
}; ?>

<div>
    <div x-show="showEval"  x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div @click.away="showEdit = false" class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
            <!-- Header -->
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Evaluate Candidate</h2>
            <form wire:submit="submit(`${selectedApplicant.id}`)" class="space-y-4">
                    <div>
                        <label for="type" class="block text-gray-700 font-medium mb-2">Applicant Name</label>
                        <select id="type" readonly class="@error('id') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="" x-text="selectedApplicant.first_name"></option>
                        </select>
                    </div>
                    <label for="type" class="block text-gray-700 font-medium mb-2">Evaluate to proceed or not</label>
                    <select name="status" wire:model="status" class="w-full border rounded p-2 mb-3">
                        <option value="">Select</option>
                        <option value="Passed Interview">Passed Interview</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                    <!-- Actions -->
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="showEval = false" class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                            Save Schedule
                        </button>
                    </div>
            </form>
        </div>
    </div>
</div>