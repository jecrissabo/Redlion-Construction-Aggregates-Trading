@extends('layouts.guest')
@section('content')

<div class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-gray-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 px-6 overflow-hidden">

    <!-- Floating Soft Blur Circles -->
    <div class="absolute top-10 left-1/4 w-64 h-64 bg-blue-300/40 rounded-full filter blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-1/3 w-72 h-72 bg-indigo-300/30 rounded-full filter blur-3xl animate-pulse"></div>

    <!-- Glass Panel -->
    <div class="relative w-full max-w-md bg-white/70 dark:bg-gray-800/70 backdrop-blur-xl rounded-3xl shadow-2xl p-10 border border-gray-200/30 dark:border-gray-700/30 z-10">
        <a href="{{ url('/') }}" class="absolute top-5 left-5 flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-tr from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                <img src="{{ asset('images/Screenshot.png') }}" class="w-12 h-12 rounded-lg">
            </div>

            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Create Account</h2>
            <p class="text-gray-500 dark:text-gray-300 text-sm mt-2">Join RedLion Construction Aggregates Trading</p>
        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div class="relative">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Full Name</label>
                <div class="mt-2 relative">
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-gray-100 text-gray-900 shadow-sm transition duration-200 hover:shadow-md">
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="relative">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Email Address</label>
                <div class="mt-2 relative">
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-gray-100 text-gray-900 shadow-sm transition duration-200 hover:shadow-md">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="relative">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Password</label>
                <div class="mt-2 relative">
                    <input type="password" id="password" name="password" required
                        class="w-full pr-12 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-gray-100 text-gray-900 shadow-sm transition duration-200 hover:shadow-md">
                        
                    <!-- Show Password Button -->
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-blue-500 hover:text-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="relative">
                <label class="text-sm font-semibold text-gray-700 dark:text-gray-200">Confirm Password</label>
                <div class="mt-2 relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full pr-12 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none dark:bg-gray-700 dark:text-gray-100 text-gray-900 shadow-sm transition duration-200 hover:shadow-md">
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md hover:shadow-lg transition duration-300 transform hover:scale-105">
                Register
            </button>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                Already have an account?
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
                    Sign In
                </a>
            </p>

        </form>

    </div>

</div>

<!-- Show Password Script -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle icon
        const svg = togglePassword.querySelector('svg');
        if (type === 'text') {
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
        } else {
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    });
</script>

@endsection