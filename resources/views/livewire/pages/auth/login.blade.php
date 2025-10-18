<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (Auth::user()->role === 'admin') {
            $this->redirectIntended(default: route('admin-dashboard', absolute: false), navigate: true);
        }else{

            $this->redirectIntended(default: route('applicant-dashboard', absolute: false), navigate: true);
        }

    }
}; ?>



<div class="bg-slate-800 flex items-center justify-center min-h-screen p-4">
  <div class="bg-white shadow-2xl rounded-xl w-full max-w-md p-8">
    <!-- Brand -->
    <h1 class="text-3xl font-bold text-center mb-6 text-slate-700">HR1-Merchandising</h1>

    <!-- Login Form -->
    <form wire:submit="login" class="space-y-5">
      <div>
        <label class="block text-slate-600 font-medium mb-1">Email</label>
        <input wire:model="form.email" type="email" name="email" required
          class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />

      </div>
      <div>
        <label class="block text-slate-600 font-medium mb-1">Password</label>
        <input type="password" wire:model="form.password" name="password" required
          class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />

      </div>
      <button type="submit"
        class="w-full bg-slate-700 text-white p-3 rounded-lg hover:bg-slate-900 transition">
        Login
      </button>
    </form>

    <!-- Register Link -->
    <p class="text-center text-slate-600 mt-6">
      Don't have an account? 
      <a href="/register" class="text-slate-700 font-semibold hover:underline">Register</a>
    </p>
  </div>
</div>