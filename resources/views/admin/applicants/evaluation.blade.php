<x-layouts.admin>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif

    <div class="p-6" x-data="{ sc: false, showEdit: false, showDelete: false, selectedApplicant: {} }">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-700">Candidate Evaluation</h1>
            <button @click="sc = true" 
            class="bg-blue-500 text-white px-4 py-2 rounded-md shadow hover:bg-blue-600 transition">
            + Create Evaluation
            </button>
        </div>

         <!-- Interview List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" >

            <!-- Interview Card -->
            @forelse ($evaluates as $evaluated)
            <div class="bg-white rounded-lg shadow-md p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ $evaluated->newhire->first_name . ' ' . $evaluated->newhire->last_name }}</h2>
                <span class="bg-green-100 text-green-600 px-3 py-1 text-sm rounded-full">{{ $evaluated->rating }}</span>
            </div>
            <p class="text-gray-600 text-sm">Position: {{ $evaluated->newhire->position }}</p>
            <p class="text-gray-600 text-sm">Evaluator: {{ $evaluated->evaluator_name }}</p>
            <p class="text-gray-600 text-sm">Date: {{ $evaluated->created_at->format('M d, Y') }}</p>
            <div class="mt-4 flex justify-between">
                <a href="/applicant/profile/{{ $evaluated->id }}"><button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">
                View
                </button></a>
                <button @click=" selectedApplicant = {{ $evaluated->toJson() }}; showDelete = true" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                Cancel
                </button>
            </div>
            </div>
            @empty
                
            @endforelse

        </div>

        {{-- Cancel Modal --}}
            <div x-show="showDelete" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/20">
                <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                    <h2 class="text-lg font-semibold mb-4">Offer Cancellation</h2>
                    <p>Are you sure you want to cancel offer for
                        <strong x-text="selectedApplicant.first_name + ' ' + selectedApplicant.last_name"></strong>?
                    </p>
                    <div class="flex justify-end gap-3 mt-4">
                        <button @click="showDelete = false" class="px-4 py-2 border rounded">Cancel</button>

                        <form :action="`/applicants/offer/cancel/${selectedApplicant.id}`" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        
        {{-- edit schedule --}}
        <div>
            <div x-show="showEdit"  x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div @click.away="showEdit = false" class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
                    <!-- Header -->
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Reschedule Interview</h2>

                    <!-- Schedule Form -->
                    <livewire:admin.reschedule-form/>
                </div>
            </div>
        </div>
        {{-- edit schedule --}}
        
        {{-- schedule modal --}}
        <livewire:admin.feedback-form />
        {{-- schedule modal --}}
        
    </div>
    
</x-layouts.admin>