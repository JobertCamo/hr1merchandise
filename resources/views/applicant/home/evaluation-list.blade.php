<x-layouts.applicant>
    <div class="min-h-screen bg-gray-50 p-8">
        <div class="max-w-5xl mx-auto">
            <!-- Header -->
            <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">My Performance Evaluations</h1>
            <p class="text-gray-500 mt-2">Summary of your evaluations reviewed by HR</p>
            </div>

            <!-- Evaluation Cards -->
            <div class="grid gap-6 md:grid-cols-2">
            
            <!-- Evaluation Item -->
            @forelse ($newhires as $newhire)
            
            
                @forelse ($newhire->evaluations as $eval)
                
            
                <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-200 hover:shadow-lg transition">
                    <div class="flex justify-between items-center mb-3">
                    <h2 class="text-lg font-semibold text-gray-800">Quarter 1, 2025</h2>
                    @php
                        $color = strtolower($eval->rating) == 'excellent' ? 'emerald' :
                                (strtolower($eval->rating) == 'good' ? 'blue' :
                                (strtolower($eval->rating) == 'need improvement' ? 'amber' : 'gray'));
                    @endphp

                    <span class="px-4 py-1 text-sm font-medium rounded-full border 
                        bg-{{ $color }}-100 text-{{ $color }}-700 border-{{ $color }}-300">
                        {{ $eval->rating }}
                    </span>


                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed">
                    {{ $eval->feedback }}
                    </p>
                    <div class="mt-4 text-sm text-gray-500 text-right">— HR: {{ $eval->evaluator_name }}</div>
                </div>
                @empty
                    
                @endforelse
            @empty
                
            @endforelse
            

            </div>
        </div>
        </div>

</x-layouts.applicant>