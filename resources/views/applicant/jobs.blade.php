<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Available Jobs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50">

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif
    
  <!-- Header -->
  <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-800">Job Opportunities</h1>
      @auth
        <a href="/myAccount" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
            My Applications
        </a>
      @endauth
      @guest
          <div class="flex justify-center items-center gap-5">
            <a href="/login">Login</a>
            <a href="/register">Register</a>
          </div>
      @endguest
    </div>
  </header>

  <!-- Search & Filter -->
  <section class="max-w-7xl mx-auto px-6 mt-6">
    <form method="GET" action="{{ route('jobpost.index') }}" >
        <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-4">
            <input value="{{ request('title') }}" name="title" type="text" placeholder="Search by title or keyword" class="w-full md:w-1/2 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <select name="job_type" class="w-full md:w-1/4 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="">All Job Types</option>
                <option value="Full-Time">Full-Time</option>
                <option value="Part-Time">Part-Time</option>
                <option value="Internship">Internship</option>
            </select>
            <button type="submit" class=" bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">Submit</button>
        </div>
    </form>
  </section>

  <!-- Job Listings -->
  <section class="max-w-7xl mx-auto px-6 mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-6" x-data="{ open: false, job: {} }">
    <!-- Job Card -->
    
    @forelse ($jobs as $job)
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $job->title }}</h2>
                <p class="text-gray-500 text-sm mb-3">{{ $job->location }}</p>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                {{ $job->description }}
                </p>
            </div>
            <div class="flex justify-between items-center">
                <span class="{{ $job->job_type === 'Full-Time' ? 'text-blue-600' : 'text-green-600' }} font-medium">
                    {{ $job->job_type }}
                </span>

                <button @click="job = {{ $job->toJson() }}; open = true" class="text-blue-600  hover:text-blue-700 transition">
                View Details
                </button>
            </div>
        </div>
    @empty
        <div class="text-center">No Data Found.</div>
    @endforelse
    
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <!-- Modal Box -->
            <div x-show="open" x-transition.scale
                @click.away="open = false"
                class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-y-auto max-h-[90vh] relative">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 rounded-t-2xl flex justify-between items-start">
                <div>
                <h2 class="text-2xl font-bold" x-text="job.title"></h2>
                <p class="text-blue-100 text-sm" x-text="job.location"></p>
                </div>
                <button @click="open = false" class="text-white text-2xl font-bold hover:text-gray-200">&times;</button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 space-y-6">
                <!-- Info Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-gray-50 border rounded-lg p-3">
                        <p class="text-gray-500 font-semibold">Job Type</p>
                        <p class="text-gray-800" x-text="job.job_type"></p>
                    </div>
                    <div class="bg-gray-50 border rounded-lg p-3">
                        <p class="text-gray-500 font-semibold">Location</p>
                        <p class="text-gray-800" x-text="job.location"></p>
                    </div>
                    <div class="bg-gray-50 border rounded-lg p-3">
                        <p class="text-gray-500 font-semibold">Salary</p>
                        <p class="text-gray-800 font-medium" x-text="'PHP ' + job.salary"></p>
                    </div>
                    <div class="bg-gray-50 border rounded-lg p-3">
                        <p class="text-gray-500 font-semibold">Posted On</p>
                        <p class="text-gray-800" x-text="job.posted"></p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Job Description</h3>
                    <p class="text-gray-700 leading-relaxed text-sm" x-text="job.description"></p>
                </div>

                <!-- Requirements -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Job Requirements</h3>
                    <p class="text-gray-700 leading-relaxed text-sm" x-text="job.requirements"></p>
                </div>
            </div>

            <!-- Footer -->
            <div class="border-t p-6 flex justify-between items-center bg-gray-50 rounded-b-2xl ">
                <button @click="open = false"
                        class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-100 transition">
                Close
                </button>
                <a :href="`/apply/${job.id}`"><button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-md transition font-medium">Apply Now</button></a>
            </div>
            </div>
        </div>

        
    
  </section>

  <div class="mx-10 mt-5">
    {{ $jobs->links() }}
  </div>
  
  
  <!-- Footer -->
  <footer class="mt-10 py-6 bg-white shadow-inner">
    <div class="max-w-7xl mx-auto px-6 text-center text-gray-500 text-sm">
      © 2025 JobListinggggg. All rights reserved.
    </div>
  </footer>

  @livewireScripts
</body>
</html>
