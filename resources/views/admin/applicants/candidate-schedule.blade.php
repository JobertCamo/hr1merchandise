<x-layouts.admin>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif

    <div class="p-6" x-data="{ sc: false, showEdit: false, showDelete: false, showEval: false, selectedApplicant: {} }">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-700">Interview Scheduling & Management</h1>
            <button @click="sc = true" 
            class="bg-blue-500 text-white px-4 py-2 rounded-md shadow hover:bg-blue-600 transition">
            + Schedule Interview
            </button>
        </div>

         <!-- Interview List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" >

            <!-- Interview Card -->
            @forelse ($applicants as $applicant)
            <div class="bg-white rounded-lg shadow-md p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">{{ $applicant->first_name . ' ' . $applicant->last_name }}</h2>
                <span class="bg-green-100 text-green-600 px-3 py-1 text-sm rounded-full">{{ $applicant->status }}</span>
            </div>
            <p class="text-gray-600 text-sm">Position: {{ $applicant->job->title }}</p>
            <p class="text-gray-600 text-sm">Date: {{ $applicant->scheduled_interview->format('M d, Y') }}</p>
            <p class="text-gray-600 text-sm">Time: {{ $applicant->scheduled_interview->format('h:i A') }}</p>
            <div class="mt-4 flex justify-between">
                <button @click=" selectedApplicant = {{ $applicant->toJson() }}; showEval = true" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition">
                Evaluate
                </button>
                <button @click=" selectedApplicant = {{ $applicant->toJson() }}; showEdit = true" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                Reschedule
                </button>
                <button @click=" selectedApplicant = {{ $applicant->toJson() }}; showDelete = true" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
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
                    <h2 class="text-lg font-semibold mb-4">Schedule Cancellation</h2>
                    <p>Are you sure you want to cancel interview for
                        <strong x-text="selectedApplicant.first_name + ' ' + selectedApplicant.last_name"></strong>?
                    </p>
                    <div class="flex justify-end gap-3 mt-4">
                        <button @click="showDelete = false" class="px-4 py-2 border rounded">Cancel</button>

                        <form :action="`/applicants/cancel/${selectedApplicant.id}`" method="POST">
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
        <livewire:admin.schedule-form />
        {{-- schedule modal --}}

        {{-- evaluate modal --}}
        <livewire:admin.evaluate-form />
        {{-- evaluate modal --}}
        
    </div>
    
</x-layouts.admin>