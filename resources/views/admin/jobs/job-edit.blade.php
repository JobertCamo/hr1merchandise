<x-layouts.admin>
    <div class="min-h-screen flex items-center justify-center py-10">
  <div class="w-full max-w-4xl bg-white p-8 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Job</h1>

    <form action="/job-posting/edit/{{ $job->id }}" method="POST">
        @method('PUT')
      @csrf
      <!-- Job Title -->
      <div class="mb-4">
        <label for="title" class="block text-gray-700 font-medium mb-2">Job Title</label>
        <input value="{{ $job->title }}" type="text" id="title" name="title" placeholder="Enter job title"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
      </div>

      <!-- Location -->
      <div class="mb-4">
        <label for="location" class="block text-gray-700 font-medium mb-2">Location</label>
        <input value="{{ $job->location }}" type="text" id="location" name="location" placeholder="Enter location"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
      </div>

      <!-- Job Schedule -->
      <div class="mb-4">
        <label for="type" class="block text-gray-700 font-medium mb-2">Job Schedule</label>
        <select id="type" name="job_sched" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="{{ $job->job_sched }}">{{ $job->job_sched }}</option>
          <option value="Full-time">Full-time</option>
          <option value="Part-time">Part-time</option>
          <option value="Internship">Internship</option>
        </select>
        <x-input-error :messages="$errors->get('job_sched')" class="mt-2" />
      </div>

      <!-- Job Type -->
      <div class="mb-4">
        <label for="type" class="block text-gray-700 font-medium mb-2">Job Type</label>
        <select id="type" name="job_type" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="{{ $job->job_type }}">{{ $job->job_type }}</option>
          <option value="Full-time">Full-time</option>
          <option value="Part-time">Part-time</option>
          <option value="Internship">Internship</option>
        </select>
        <x-input-error :messages="$errors->get('job_type')" class="mt-2" />
      </div>

      <!-- Salary -->
      <div class="mb-4">
        <label for="salary" class="block text-gray-700 font-medium mb-2">Salary</label>
        <input value="{{ $job->salary }}" type="text" id="salary" name="salary" placeholder="Enter salary"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        <x-input-error :messages="$errors->get('salary')" class="mt-2" />
      </div>

      <!-- Requirements -->
      <div class="mb-6">
        <label for="description" class="block text-gray-700 font-medium mb-2">Requirements</label>
        <textarea id="description" name="requirements" rows="6" placeholder="Enter job requirements"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ $job->requirements }}</textarea>
        <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
      </div>

      <!-- Description -->
      <div class="mb-6">
        <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
        <textarea id="description" name="description" rows="6" placeholder="Enter job description"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ $job->description }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
      </div>

      <!-- Buttons -->
      <div class="flex justify-end gap-3">
        <button type="button"
                class="px-6 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-700">Cancel</button>
        <button type="submit"
                class="px-6 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white">Update Job</button>
      </div>

    </form>
  </div>
</div>
</x-layouts.admin>