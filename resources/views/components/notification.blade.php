<div x-data="{ show: true }" 
     x-init="setTimeout(() => show = false, 2000)" 
     x-show="show"
     x-transition
     class="rounded-xl absolute top-10 right-24 
            {{ $type === 'success' ? 'bg-green-400' : 'bg-red-400' }} 
            text-white px-5 py-2">
    {{ $message }}
</div>
