<x-layouts.admin>

    @if (session('success'))
        <x-notification :message="session('success')" type="success" />
    @endif

    <div class="p-4 sm:p-6 w-full">
        <!-- Page Header -->
        <div class="flex justify-between items-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">New Employee Lists</h1>
            <form method="GET" action="/employee-list" class="flex gap-4 mb-4">
                <input type="text" name="first_name" placeholder="Search Name"
                    value="{{ request('first_name') }}"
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
                            <th class="py-3 px-4 text-sm sm:text-base">Position</th>
                            <th class="py-3 px-4 text-sm sm:text-base">Status</th>
                            <th class="py-3 px-4 text-center text-sm sm:text-base">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($newhires as $newhire)
                            <tr class="border-b hover:bg-gray-50 text-sm sm:text-base">
                                <td class="py-3 px-4 ">{{ $newhire->first_name . ' ' . $newhire->last_name }}</td>
                                <td class="py-3 px-4">{{ $newhire->user->email }}</td>
                                <td class="py-3 px-4">{{ $newhire->position }}</td>
                                <td class="py-3 px-4">{{ $newhire->status }}</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex justify-center gap-3">
                                        <!-- Edit Button -->
                                        {{-- <button @click="selectedApplicant = {{ $newhire->toJson() }}; showEdit = true" 
                                                class="text-blue-500 hover:text-blue-700 text-lg sm:text-xl">
                                            <i class="bx bx-edit"></i>
                                        </button> --}}

                                        <!-- Delete Button -->
                                        <button @click="selectedApplicant = {{ $newhire->toJson() }}; showDelete = true" 
                                                class="text-red-500 hover:text-red-700 text-lg sm:text-xl">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </div>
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
                {{ $newhires->links() }}
            </div>


        </div>
    </div>
</x-layouts.admin>
