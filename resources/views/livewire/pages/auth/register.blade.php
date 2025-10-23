<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $response = LaravelTurnstile::validate();


        if (! $response['success']) { 

            $validated['password'] = Hash::make($validated['password']);

            event(new Registered($user = User::create($validated)));

            Auth::login($user);

            $this->redirect(route('details-form', absolute: false), navigate: true);
        }
    }
}; ?>

<div class="bg-slate-200 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white shadow-2xl rounded-xl w-full max-w-md p-8">
        <!-- Brand -->
        <h1 class="text-3xl font-bold text-center mb-6 text-slate-700">HR1 Merchandising</h1>

        <!-- Register Form -->
        <form wire:submit="register" class="space-y-5">
            <div>
                <label class="block text-slate-600 font-medium mb-1">Full Name</label>
                <input type="text" wire:model="name" name="name" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <label class="block text-slate-600 font-medium mb-1">Email</label>
                <input type="email" wire:model="email" name="email" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <label class="block text-slate-600 font-medium mb-1">Password</label>
                <input type="password" wire:model="password" name="password" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <label class="block text-slate-600 font-medium mb-1">Password</label>
                <input type="password" wire:model="password_confirmation" name="password_confirmation" autocomplete="new-password"  class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex justify-center items-center">
                <x-turnstile-widget 
                    theme="dark"
                    language="en-US"
                    size="normal"
                    callback="callbackFunction"
                    errorCallback="errorCallbackFunction"
                />
            </div>
            
            <button type="submit"
            class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-slate-900 transition">
            Register
            </button>
        </form>

        <!-- Login Link -->
        <p class="text-center text-slate-600 mt-6">
            Already have an account? 
            <a href="/login" class="text-blue-600 font-semibold hover:underline">Login</a>
        </p>
    </div>
</div>