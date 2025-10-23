<x-guest-layout>
    <div class="bg-slate-200 flex items-center justify-center min-h-screen p-4">
        <div class="bg-white shadow-2xl rounded-xl w-full max-w-md p-8">
            <!-- Brand -->
            <h1 class="text-3xl font-bold text-center mb-6 text-slate-700">HR1 Merchandising</h1>

            <!-- Register Form -->
            <form action="/register" method="POST" class="space-y-5">
                @csrf
                @method('POST')
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Full Name</label>
                    <input type="text" name="name" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Email</label>
                    <input type="email" name="email" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Password</label>
                    <input type="password" name="password" class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div>
                    <label class="block text-slate-600 font-medium mb-1">Password</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password"  class="w-full p-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500">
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

                <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
                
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
</x-guest-layout>