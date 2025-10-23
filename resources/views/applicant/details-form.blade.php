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

  <!-- Header -->
  <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-800">Job Opportunities</h1>
      {{-- <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        My Applications
      </a> --}}
    </div>
  </header>

  <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Please fill up details below</h2>

  <form action="/details" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded-lg p-6 space-y-6">
    @csrf
    <!-- Name -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
        <input type="text" name="first_name" class="w-full @error('first_name') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
        <input type="text" name="middle_name" class="w-full @error('middle_name') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
        <input type="text" name="last_name" class="w-full @error('last_name') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>
    </div>

    <!-- Address -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
      <input type="text" name="address" class="w-full @error('address') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <!-- Contact & Gender -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
        <input type="text" name="contact" class="w-full @error('contact') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
        <select name="gender" class="w-full @error('gender') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
          <option value="">Select</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>
    </div>

    <!-- Birthdate & Education -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Birthdate</label>
        <input type="date" name="birthdate" class="w-full @error('birthdate') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Education Attainment</label>
        <select name="education" class="w-full @error('education') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
          <option value="">Select</option>
          <option value="Vocational/Technical">Vocational/Technical</option>
          <option value="Associate's Degree">Associate's Degree</option>
          <option value="Bachelor's Degree">Bachelor's Degree</option>
          <option value="Master's Degree">Master's Degree</option>
          <option value="Doctorate/PhD">Doctorate/PhD</option>
        </select>
      </div>
    </div>

    <!-- Resume -->
    <div x-data="{ preview: null }">
      <label class="block text-sm font-medium text-gray-700 mb-1">Resume</label>
      <input x-on:change="preview = URL.createObjectURL($event.target.files[0])" type="file" name="resume" class="w-full @error('resume') border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
      <x-input-error :messages="$errors->get('resume')" class="mt-2" />
      {{-- <p class="mt-1 text-sm text-gray-500">Current Resume: <a href="#" class="text-blue-600 underline">View</a></p> --}}
      <template x-if="preview">
          <iframe :src="preview" class="w-90 h-32 border rounded-lg"></iframe>
      </template>
    </div>

    <!-- Submit -->
    @if (!Auth::user()->profile()->exists())
    <div class="text-center">
      <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
        Confirm Information
      </button>
    </div>
    @else
        <p class="text-green-600 font-medium text-center">You have already submitted your profile.</p>
    @endif
  </form>
</section>

  
  
  <!-- Footer -->
  <footer class="mt-10 py-6 bg-white shadow-inner">
    <div class="max-w-7xl mx-auto px-6 text-center text-gray-500 text-sm">
      © 2025 JobListinggggg. All rights reserved.
    </div>
  </footer>

  @livewireScripts
</body>
</html>
