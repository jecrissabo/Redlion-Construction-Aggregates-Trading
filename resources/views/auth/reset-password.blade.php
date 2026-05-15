@extends('layouts.guest')
@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-gray-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 overflow-hidden relative">

    <!-- Floating Blurs -->
    <div class="absolute top-10 left-20 w-60 h-60 bg-blue-300/40 rounded-full blur-3xl animate-floating"></div>
    <div class="absolute bottom-20 right-16 w-72 h-72 bg-purple-300/30 rounded-full blur-3xl animate-floating-slow"></div>

    <!-- Card -->
    <div class="relative w-full max-w-md bg-white/60 dark:bg-gray-800/60 backdrop-blur-3xl rounded-3xl shadow-2xl p-10 border border-gray-200/30 dark:border-gray-700/30 z-10">

        <!-- Logo -->
        <div class="flex flex-col items-center mb-8">
            <div class="w-20 h-20 mb-4 bg-gradient-to-tr from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}" class="w-12 h-12 rounded-lg" alt="RedLion Logo">
            </div>
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Reset Password</h2>
            <p class="text-gray-500 dark:text-gray-300 text-sm mt-2 text-center">
                Enter your new password below.
            </p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-100 border border-red-200 text-red-700 px-4 py-3 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', request()->email) }}"
                    required
                    autofocus
                    placeholder="📧 Email Address"
                    class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 outline-none
                           bg-white/80 dark:bg-gray-700
                           dark:text-gray-100 text-gray-900
                           shadow-lg focus:ring-2 focus:ring-blue-500 transition duration-200 hover:shadow-xl
                           placeholder:text-gray-400 placeholder:font-medium"
                >
            </div>

            <div class="relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="🔒 New Password"
                    class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 dark:border-gray-600 outline-none
                           bg-white/80 dark:bg-gray-700
                           dark:text-gray-100 text-gray-900
                           shadow-lg focus:ring-2 focus:ring-blue-500 transition duration-200 hover:shadow-xl
                           placeholder:text-gray-400 placeholder:font-medium"
                >
                <button
                    type="button"
                    id="togglePassword"
                    class="absolute inset-y-0 right-0 px-4 text-gray-500 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white transition"
                >
                    <span id="eyeIcon">👁️</span>
                </button>
            </div>

            <div class="relative">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    placeholder="🔐 Confirm Password"
                    class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 dark:border-gray-600 outline-none
                           bg-white/80 dark:bg-gray-700
                           dark:text-gray-100 text-gray-900
                           shadow-lg focus:ring-2 focus:ring-blue-500 transition duration-200 hover:shadow-xl
                           placeholder:text-gray-400 placeholder:font-medium"
                >
                <button
                    type="button"
                    id="toggleConfirmPassword"
                    class="absolute inset-y-0 right-0 px-4 text-gray-500 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white transition"
                >
                    <span id="eyeIconConfirm">👁️</span>
                </button>
            </div>

            <button type="submit"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                Reset Password
            </button>

            <div class="text-center">
                <a href="{{ route('signin') }}" class="text-sm text-blue-600 font-semibold hover:underline">
                    ← Back to Sign In
                </a>
            </div>
        </form>
    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (togglePassword && password && eyeIcon) {
        togglePassword.addEventListener('click', () => {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            eyeIcon.textContent = type === 'password' ? '👁️' : '🙈';
        });
    }

    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');

    if (toggleConfirmPassword && passwordConfirmation && eyeIconConfirm) {
        toggleConfirmPassword.addEventListener('click', () => {
            const type = passwordConfirmation.type === 'password' ? 'text' : 'password';
            passwordConfirmation.type = type;
            eyeIconConfirm.textContent = type === 'password' ? '👁️' : '🙈';
        });
    }
</script>

<style>
    @keyframes floating {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes floating-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-25px); }
    }

    .animate-floating { animation: floating 6s ease-in-out infinite; }
    .animate-floating-slow { animation: floating-slow 8s ease-in-out infinite; }
</style>

@endsection