<x-guest-layout>
    <div class="bg-slate-200 flex items-center justify-center min-h-screen p-4">
        <div class="bg-white shadow-2xl rounded-xl w-full max-w-md p-8">
            <!-- Brand -->
            <h1 class="text-3xl font-bold text-center mb-6 text-slate-700">HR1 Merchandising</h1>

            <!-- Login Form -->
            <form action="/login" method="POST" class="space-y-5">
                @csrf
                @method('POST')
            <div>
                <label class="block text-slate-600 font-medium mb-1">Email</label>
                <input value="{{ old('email') }}" type="email" name="email" required
                class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />

            </div>
            <div>
                <label class="block text-slate-600 font-medium mb-1">Password</label>
                <input type="password" name="password" required
                class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                    <x-input-error :messages="$errors->get('form.password')" class="mt-2" />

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

            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />

            <button type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-slate-900 transition">
                Login
            </button>
            </form>

            <!-- Register Link -->
            <p class="text-center text-slate-600 mt-6">
            Don't have an account? 
            <a href="/register" class="text-blue-600 font-semibold hover:underline">Register</a>
            </p>
        </div>
        </div>
</x-guest-layout>