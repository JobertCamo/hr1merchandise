<x-layouts.admin>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif
    
    <div class="flex justify-center items-center">
        <div class="bg-white shadow-2xl rounded-2xl max-w-5xl w-full overflow-hidden">
        <!-- Header -->
        <div class="bg-green-600 px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <h1 class="text-2xl sm:text-3xl font-bold text-white">Applicant Information</h1>
        <a href="/applicants" class="text-green-600 bg-white hover:bg-gray-100 px-4 py-2 rounded-lg font-medium text-center">
            Back to List
        </a>
        </div>

        <!-- Content -->
        <div class="p-6 sm:p-10 space-y-10">

        <!-- Personal Info -->
        <section>
            <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Personal Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-gray-700">
            <div>
                <p class="text-sm text-gray-500">Full Name</p>
                <p class="text-lg font-medium break-words">{{ $application->first_name . ' ' . $application->last_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-lg font-medium break-all">{{ $application->user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-lg font-medium">{{ $application->contact }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Gender</p>
                <p class="text-lg font-medium">{{ $application->gender }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Birthdate</p>
                <p class="text-lg font-medium">{{ $application->birthdate }}</p>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-lg font-medium">{{ $application->address }}</p>
            </div>
            </div>
        </section>

        <!-- Education -->
        <section>
            <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Education</h2>
            <div class="text-gray-700">
                <p class="text-lg font-medium">{{ $application->education }}</p>
            {{-- <p class="text-sm text-gray-500">University of Cebu — 2015 - 2019</p> --}}
            </div>
        </section>

        <!-- Job Applied -->
        <section>
            <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Job Application</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-gray-700">
            <div>
                <p class="text-sm text-gray-500">Position Applied</p>
                <p class="text-lg font-medium">{{ $application->job->title }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Application Status</p>
                <span class="inline-block bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">{{ $application->status }}</span>
            </div>
            <div>
                <p class="text-sm text-gray-500">Interview Schedule</p>
                <p class="text-lg font-medium">{{ $application->scheduled_interview ? : 'No Schedule' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Interview Location</p>
                <p class="text-lg font-medium">{{ $application->location }}</p>
            </div>
            </div>
        </section>

        <!-- Resume -->
        <section>
            <h2 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Resume</h2>
            <div class="flex flex-col sm:flex-row items-center justify-between bg-gray-50 p-4 rounded-lg border gap-4">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h10M7 11h10m-7 4h7m4 5H6a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v13a2 2 0 01-2 2z" />
                </svg>
                <span class="text-gray-700 font-medium text-center sm:text-left">{{ $application->first_name . $application->last_name .'.pdf' }}</span>
            </div>
            <button class="w-full sm:w-auto bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg text-sm transition">
                Download
            </button>
            </div>
        </section>
        @if ($application->status === 'Accepted')
            
            <a href="/applicant/hire/{{ $application->id }}"><button class="w-full mt-5 sm:w-auto bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg text-sm transition">
                Hire this Candidate
            </button></a>
        @endif
        </div>
        
    </div>
    </div>
    
</x-layouts.admin>