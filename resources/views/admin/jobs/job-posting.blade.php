<x-layouts.admin>
    <div class="">

        @if (session('success'))
            <x-notification :message="session('success')" type="success" />
        @endif

        
        
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Job Posting & Applicant Sourcing</h1>
        <button onclick="openJobModal()" 
            class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 sm:px-5 py-2 rounded-xl shadow hover:from-green-600 hover:to-green-700 transition text-sm sm:text-base">
            + Post New Job
        </button>
    </div>

    <!-- Job Posting Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse ($jobs as $job)
        <div class="bg-white flex flex-col justify-between p-4 sm:p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 group">
            <div>
                <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-2 group-hover:text-green-600 transition">{{ $job->title }}</h2>
                <p class="text-gray-600 text-sm sm:text-base mb-4">{{ Str::limit($job->description, 50) }}</p>
                <div class="flex justify-between text-xs sm:text-sm text-gray-500 mb-4">
                    <span>{{ $job->applications->count() }}</span>
                    <span>{{ $job->created_at->format('M d, Y') }}</span>
                </div>
            </div>
            <div class="flex gap-5 relative" x-data="{dp: false, op: false}">
                <button class="w-full bg-green-500 text-white py-2 text-sm sm:text-base rounded-lg hover:bg-green-600 transition shadow">
                    <a href="/job-posting/view/{{ $job->id }}">
                        View Applicants
                    </a>
                </button>
                <button @click="dp = true"><i class='bx  bx-dots-vertical'></i> </button>
                <div x-show="dp" x-cloak @click.away="dp = false" class="absolute -bottom-5 bg-white border border-gray-300 rounded-lg shadow-lg mt-2 right-10 w-40 z-10">
                    <div class="flex flex-col">
                        <button href="#" class="px-4 py-2 hover:bg-gray-100 text-sm"><a href="job-posting/edit/{{ $job->id }}">Edit Job</a></button>
                        <button @click="op = true" class="px-4 py-2 hover:bg-gray-100 text-sm">Delete Job</button>

                        {{--  --}}
                        <!-- Modal -->
                        <div x-show="op" x-cloak
                            class="fixed inset-0 flex items-center justify-center z-50">
                            
                            <!-- Overlay -->
                            <div class="fixed inset-0 bg-black bg-opacity-50" @click="open = false"></div>

                            <!-- Modal Content -->
                            <div class="bg-white rounded-lg shadow-lg w-96 p-6 z-50"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-90"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-90">

                                <h2 class="text-lg font-semibold text-gray-800 mb-4">Delete Confirmation</h2>
                                <p class="text-gray-600 mb-6">Are you sure? All Applicant applied to this job will be deleted</p>

                                <div class="flex justify-end gap-3">
                                    <button @click="op = false" 
                                            class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">
                                        Cancel
                                    </button>

                                    <form method="POST" action="/job-posting/delete/{{ $job->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{--  --}}
                        
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div>No Data Found.</div>
        @endforelse
    </div>
    <div>
        {{ $jobs->links() }}
    </div>
</div>

<!-- Add New Job Modal -->
<div id="jobModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md sm:max-w-lg p-6">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">Post New Job</h2>
        <livewire:admin.job-post-form/>
  </div>
</div>

<script>
    function openJobModal() {
    document.getElementById("jobModal").classList.remove("hidden");
    }
    function closeJobModal() {
    document.getElementById("jobModal").classList.add("hidden");
    }
</script>
</x-layouts.admin>