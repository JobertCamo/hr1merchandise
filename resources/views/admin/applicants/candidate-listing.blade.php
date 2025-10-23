<x-layouts.admin>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif

    <div class="p-4 sm:p-6 w-full">
        <!-- Page Header -->
        <div class="flex justify-between items-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Candidates Lists</h1>
            <form method="GET" action="{{ route('applicants.index') }}" class="flex gap-4 mb-4">
                <select name="status" class="border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">All Status</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Pending Interview" {{ request('status') == 'Pending Interview' ? 'selected' : '' }}>Pending Interview</option>
                    <option value="Under Review" {{ request('status') == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <input type="text" name="name" placeholder="Search Name"
                    value="{{ request('name') }}"
                    class="border border-gray-300 rounded-lg px-3 py-2">

                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                    Filter
                </button>
            </form>
        </div>

        <!-- Shortlisted Candidates Table -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6" 
             x-data="{ showDelete: false, showEdit: false, selectedApplicant: {} }">
             
            <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Shortlisted Candidates</h2>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left min-w-[600px]">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="py-3 px-4 text-sm sm:text-base">Name</th>
                            <th class="py-3 px-4 text-sm sm:text-base">Email</th>
                            <th class="py-3 px-4 text-sm sm:text-base">Position Applied</th>
                            <th class="py-3 px-4 text-sm sm:text-base">Status</th>
                            <th class="py-3 px-4 text-center text-sm sm:text-base">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicants as $applicant)
                            <tr class="border-b hover:bg-gray-50 text-sm sm:text-base">
                                <td class="py-3 px-4 hover:font-bold"><a href="/applicant/profile/{{ $applicant->id }}">{{ $applicant->first_name . ' ' . $applicant->last_name }}</a></td>
                                <td class="py-3 px-4">{{ $applicant->user->email }}</td>
                                <td class="py-3 px-4">{{ $applicant->job->title }}</td>
                                <td class="py-3 px-4">{{ $applicant->status }}</td>
                                <td class="py-3 px-4 text-center">
                                    @if ($applicant->status != 'Hired')
                                        <div class="flex justify-center gap-3">
                                            <!-- Edit Button -->
                                            <button @click="selectedApplicant = {{ $applicant->toJson() }}; showEdit = true" 
                                                    class="text-blue-500 hover:text-blue-700 text-lg sm:text-xl">
                                                <i class="bx bx-edit"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <button @click="selectedApplicant = {{ $applicant->toJson() }}; showDelete = true" 
                                                    class="text-red-500 hover:text-red-700 text-lg sm:text-xl">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 px-4 text-center text-gray-500">
                                    No applicants found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $applicants->links() }}
            </div>

            <!-- Delete Modal -->
            <div x-show="showDelete" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/20">
                <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                    <h2 class="text-lg font-semibold mb-4">Delete Confirmation</h2>
                    <p>Are you sure you want to delete 
                        <strong x-text="selectedApplicant.first_name + ' ' + selectedApplicant.last_name"></strong>?
                    </p>
                    <div class="flex justify-end gap-3 mt-4">
                        <button @click="showDelete = false" class="px-4 py-2 border rounded">Cancel</button>

                        <form :action="`/applicant/delete/${selectedApplicant.id}`" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div x-show="showEdit" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/20">
                <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                    <form :action="`/applicant/edit/${selectedApplicant.id}`" method="POST">
                        @csrf
                        @method('PUT')

                        <h2 class="text-xl font-bold mb-4">Update Candidate</h2>
                        <input type="text" :value="selectedApplicant.first_name + ' ' + selectedApplicant.last_name" readonly
                               class="w-full border rounded p-2 mb-3">

                        <select name="status" class="w-full border rounded p-2 mb-3">
                            <option :value="selectedApplicant.status" x-text="selectedApplicant.status"></option>
                            <option value="Pending Interview">Pending Interview</option>
                            <option value="Under Review">Under Review</option>
                            <option value="Rejected">Rejected</option>
                        </select>

                        <div class="flex justify-between gap-3">
                            <button type="submit" class="w-1/2 bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Save Changes</button>
                            <button @click="showEdit = false" type="button" class="w-1/2 bg-red-500 text-white py-2 rounded hover:bg-red-600">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layouts.admin>
