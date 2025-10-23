<?php

use App\Models\Newhire;
use App\Models\Evaluation;
use Livewire\Volt\Component;

new class extends Component {

    public $id;
    public $rating;
    public $feedback;
    
    public function submit() {
        $this->validate([
           'id' => 'required|exists:newhires,id',
           'rating' => 'required|string',
           'feedback' => 'required|string|max:1000',
        ]);

        Evaluation::create([
            'newhire_id' => $this->id,
            'rating' => $this->rating,
            'feedback' => $this->feedback,
            'evaluator_name' => Auth::user()->name,
        ]);
        
        $this->reset();
        return redirect('newhire/evaluation')->with('success', 'Evaluation added successfully.');
    }

    public function getNewhire() {
        return Newhire::latest()->get();
    }

    public function with() {
        return [
            'newhires' => $this->getNewhire(),
        ];
    }
    
}; ?>

<div x-show="sc" x-cloak id="feedbackModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
  <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4">Add New Feedback</h2>
    <form wire:submit.prevent="submit" class="space-y-4">
      <label class="block mb-2 text-gray-700">Employee Name</label>
      <select wire:model="id" class="w-full border rounded p-2 mb-4">
        <option value="">Select Employee</option>
        @forelse ($newhires as $newhire)
            <option value="{{ $newhire->id }}">{{ $newhire->first_name . ' ' . $newhire->last_name }}</option>
        @empty
            
        @endforelse
      </select>
      <x-input-error :messages="$errors->get('id')" class="mt-2" />

      {{-- <label class="block mb-2 text-gray-700">Department</label>
      <input type="text" class="w-full border rounded p-2 mb-4" placeholder="Enter department"> --}}

      <label class="block mb-2 text-gray-700">Rating</label>
      <select wire:model="rating" class="w-full border rounded p-2 mb-4">
        <option value="">Select Rating</option>
        <option value="Excellent">Excellent</option>
        <option value="Good">Good</option>
        <option value="Need Improvement">Need Improvement</option>
      </select>
      <x-input-error :messages="$errors->get('rating')" class="mt-2" />

      <label class="block mb-2 text-gray-700">Feedback</label>
      <textarea wire:model="feedback" class="w-full border rounded p-2 mb-4" rows="3" placeholder="Write feedback..."></textarea>
      <x-input-error :messages="$errors->get('feedback')" class="mt-2" />

      <div class="flex justify-end gap-3">
        <button type="button" @click="sc = false" 
          class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">Cancel</button>
        <button type="submit" 
          class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Save</button>
      </div>
    </form>
  </div>
</div>
