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
            {{-- <div  class="fixed inset-0 flex items-center justify-center z-50 bg-black/20">
                <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                    <h2 class="text-lg font-semibold mb-4">Job Offer</h2>
                    <p>Salary Offer:
                        <strong x-text="job.offered_salary"></strong>
                    </p>
                    <span>Notes</span>
                    <p x-text="job.notes"></p>
                    <div class="flex justify-end gap-3 mt-4">
                        <button @click="open = false" class="px-4 py-2 border rounded">Cancel</button>

                        <form :action="`/myOffers/${job.id}`" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Accept</button>
                        </form>
                    </div>
                </div>
            </div> --}}

            {{-- Salary Offer --}}
            <div x-show="open" x-cloak class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">

                <!-- Modal -->
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-gray-200 overflow-hidden">
                    
                    <!-- Header -->
                    <div class="flex justify-between items-center border-b border-gray-200 p-5">
                    <h2 class="text-xl font-semibold text-gray-800">Salary Offer Details</h2>
                    <button class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
                    </div>

                    <!-- Body -->
                    <div class="p-6 space-y-6 text-gray-700">

                    <!-- Job Info -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                        <p class="text-sm text-gray-500">Position</p>
                        <p class="font-medium text-gray-800" x-text="job.job.title"></p>
                        </div>
                        <div>
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-medium text-gray-800" x-text="job.job.location"></p>
                        </div>
                    </div>

                    <!-- Salary Offer -->
                    <div class="bg-gradient-to-r from-green-50 to-emerald-100 border border-emerald-200 rounded-xl p-5 text-center">
                        <p class="text-sm text-gray-500 mb-1">Offered Salary</p>
                        <h3 class="text-3xl font-bold text-emerald-700" x-text="job.offered_salary + ' ' + ' / month' "></h3>
                        <p class="text-sm text-gray-600 mt-1">Includes standard benefits package</p>
                    </div>

                    <!-- Notes -->
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500 mb-1">Recruiter Notes</p>
                        <p class="text-gray-700 leading-relaxed" x-text="job.notes">
                            
                        </p>
                        <hr>
                        <p class="text-gray-700 mt-3 italic">
                        Congratulations! We are excited to offer you the position. Please review the salary and benefits package carefully.
                        </p>
                    </div>

                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-3 border-t border-gray-200 p-5">
                    <button @click="open = !open" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition">Close</button>
                    
                    <form :action="`/myOffers/${job.id}`" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shadow">Accept Offer</button>
                        </form>
                    </div>

                </div>
                </div>
            {{-- Salary Offer --}}
            


        </div>
    </div>
</x-layouts.applicant>
