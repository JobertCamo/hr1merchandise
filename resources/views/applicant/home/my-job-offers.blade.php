<x-layouts.applicant>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif

    <div class="p-4 sm:p-6 w-full" x-data="{ open: false, job: {} }">
        <!-- Page Header -->
        <div class="flex justify-around items">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">My Job Offers</h1>
            <div class="max-w-7xl mx-auto px-6 ">
                {{-- <form method="GET" action="{{ route('applicant.dashboard') }}" >
                    <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-4">
                        <input value="{{ request('title') }}" name="title" type="text" placeholder="Search by title or keyword" class="w-full md:w-1/2 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <select name="status" class="w-full md:w-1/4 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="">Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Pending Interview">Pending Interview</option>
                            <option value="Passed Interview">Passed Interview</option>
                            <option value="Scheduled">Scheduled Interview</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                        <button type="submit" class=" bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">Submit</button>
                    </div>
                </form> --}}
            </div>
        </div>

        <!-- Shortlisted Candidates Table -->
        <div class="" >
             
            <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Offer lists</h2>
            
            <section class="max-w-7xl mx-auto px-6 mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6" >
                @forelse ($applications as $application)
                    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition flex flex-col justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $application->job->title }}</h2>
                            <p class="text-gray-500 text-sm mb-3">{{ $application->job->location }}</p>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $application->job->description }}
                            </p>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-medium">
                                {{ $application->status }}
                            </span>

                            @if ($application->status === 'Offered')
                                <button @click="job = {{ $application->toJson() }}; open = true" class="text-blue-600  hover:text-blue-700 transition">
                                    View Details
                                </button>
                            @else
                                <span class="text-green-600 font-semibold">You have accepted this offer</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center">No Data Found.</div>
                @endforelse
            </section>
            

            <!-- Delete Modal -->
            <div x-show="open" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/20">
                <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                    <h2 class="text-lg font-semibold mb-4">Job Offer</h2>
                    <p>Job Offer for this position is:
                        <strong x-text="job.offered_salary"></strong>
                    </p>
                    <div class="flex justify-end gap-3 mt-4">
                        <button @click="open = false" class="px-4 py-2 border rounded">Cancel</button>

                        <form :action="`/myOffers/${job.id}`" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Accept</button>
                        </form>
                    </div>
                </div>
            </div>
            


        </div>
    </div>
</x-layouts.applicant>
