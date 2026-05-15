@extends('layouts.guest')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Cinzel:wght@700;800;900&display=swap');

    .signin-display {
        font-family: 'Cinzel', Georgia, serif;
    }

    .signin-ui {
        font-family: 'Inter', sans-serif;
    }

    .signin-brand-name {
        font-family: 'Bebas Neue', Impact, sans-serif;
        letter-spacing: 0.08em;
        color: #e11d48;
        text-shadow:
            0 2px 0 rgba(127, 29, 29, 0.7),
            0 16px 34px rgba(127, 29, 29, 0.38);
    }

    .signin-brand-line {
        font-family: 'Cinzel', Georgia, serif;
        color: #fecaca;
        text-shadow: 0 10px 24px rgba(69, 10, 10, 0.45);
    }

    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-14px); }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.45; transform: scale(1); }
        50% { opacity: 0.8; transform: scale(1.08); }
    }

    @keyframes fadeLift {
        0% { opacity: 0; transform: translateY(22px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .signin-float {
        animation: floatSlow 7s ease-in-out infinite;
    }

    .signin-glow {
        animation: pulseGlow 6s ease-in-out infinite;
    }

    .signin-enter {
        animation: fadeLift 0.8s ease-out both;
    }

    .signin-field {
        -webkit-appearance: none;
        appearance: none;
        outline: none;
        box-shadow: none;
    }

    .signin-field:focus,
    .signin-field:focus-visible {
        outline: none !important;
        border-color: rgb(248 113 113) !important;
        box-shadow: 0 0 0 4px rgba(254, 202, 202, 0.9) !important;
    }
</style>

<div class="min-h-screen overflow-hidden bg-[#faf6f6]">
    <div class="signin-ui min-h-screen lg:flex">
        <section class="relative hidden min-h-screen overflow-hidden lg:flex lg:items-center lg:justify-center" style="flex: 0 0 50%;">
            <div class="absolute inset-0" style="background:
                radial-gradient(circle at top left, rgba(255,255,255,0.12), transparent 28%),
                radial-gradient(circle at bottom right, rgba(252,165,165,0.16), transparent 32%),
                linear-gradient(150deg, #2a0f12 0%, #4a151d 26%, #7f1d1d 56%, #b91c1c 100%);"></div>
            <div
                class="absolute inset-0 opacity-20 mix-blend-screen"
                style="background-image: url('{{ asset('images/bg.png') }}'); background-position: center; background-repeat: no-repeat; background-size: cover;"
            ></div>
            <div class="absolute left-10 top-10 h-24 w-24 rounded-tl-[2.5rem] border-l border-t border-white/20"></div>
            <div class="absolute bottom-10 right-10 h-24 w-24 rounded-br-[2.5rem] border-b border-r border-white/20"></div>
            <div class="absolute left-[14%] top-[22%] h-px w-40 bg-gradient-to-r from-transparent via-white/35 to-transparent"></div>
            <div class="absolute right-[14%] bottom-[24%] h-px w-44 bg-gradient-to-r from-transparent via-amber-200/40 to-transparent"></div>
            <div class="absolute left-[-10%] top-[10%] h-80 w-80 rounded-full bg-white/8 blur-3xl"></div>
            <div class="absolute right-[-8%] top-[18%] h-72 w-72 rounded-full bg-red-300/10 blur-3xl"></div>
            <div class="absolute left-[12%] bottom-[8%] h-32 w-32 rounded-full bg-black/10 blur-2xl"></div>
            <div class="absolute right-[18%] top-[16%] h-3 w-3 rounded-full bg-red-200/70 shadow-[0_0_18px_rgba(252,165,165,0.65)]"></div>
            <div class="signin-glow absolute top-[16%] left-[20%] h-56 w-56 rounded-full bg-red-200/10 blur-3xl"></div>
            <div class="signin-float absolute bottom-[10%] right-[14%] h-72 w-72 rounded-full bg-black/20 blur-3xl"></div>
            <div class="absolute inset-x-0 bottom-0 h-56" style="background: linear-gradient(180deg, transparent 0%, rgba(255,255,255,0.06) 100%);"></div>

            <div class="relative z-10 flex min-h-screen w-full items-center justify-center px-12">
                <div class="flex w-full max-w-3xl flex-col items-center justify-center text-center text-white">
                <div class="signin-enter signin-float mx-auto self-center rounded-[2rem] border border-white/15 bg-white/10 p-4 shadow-[0_28px_80px_rgba(0,0,0,0.28)] backdrop-blur-xl">
                    <div class="rounded-full border-4 border-white/15 bg-white p-2 shadow-[0_16px_45px_rgba(0,0,0,0.24)]">
                    <img
                        src="{{ asset('images/REDLION LOGO ROUND.png') }}"
                        alt="RedLion Logo"
                        class="h-56 w-56 rounded-full object-cover"
                    >
                    </div>
                </div>

                <div class="relative mx-auto mt-10 max-w-5xl text-center">
                    <h1 class="signin-enter mt-2">
                        <span class="signin-brand-name block text-4xl leading-tight sm:text-5xl">
                            RedLion
                        </span>
                        <span class="signin-brand-line mt-4 block text-4xl font-black uppercase tracking-[0.08em] sm:text-5xl">
                            Construction Aggregates Trading
                        </span>
                    </h1>
                </div>
                </div>
            </div>
        </section>

        <section class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-10 sm:px-10 lg:px-16" style="flex: 0 0 50%;">
            <div class="absolute inset-0" style="background: linear-gradient(180deg, #fdf7f7 0%, #f5eded 100%);"></div>
            <div class="signin-float absolute -left-24 bottom-[-6rem] h-80 w-80 -rotate-12 bg-red-50/70"></div>
            <div class="signin-float absolute right-[-5rem] top-10 h-80 w-80 rotate-45 bg-rose-50/80" style="animation-delay: -2s;"></div>
            <div class="absolute inset-0" style="background: radial-gradient(circle at top, rgba(255,255,255,0.92), transparent 58%);"></div>
            <div class="absolute left-8 top-8 h-20 w-20 rounded-tl-[2rem] border-l border-t border-slate-200/80"></div>
            <div class="absolute bottom-8 right-8 h-20 w-20 rounded-br-[2rem] border-b border-r border-slate-200/80"></div>
            <div class="absolute top-[14%] right-[18%] h-2.5 w-2.5 rounded-full bg-red-300/70 shadow-[0_0_16px_rgba(252,165,165,0.75)]"></div>

            <div class="signin-enter relative z-10 w-full max-w-md">
                <div class="rounded-[2rem] border-2 border-slate-200 bg-white px-8 py-10 shadow-[0_28px_70px_rgba(15,23,42,0.14)] transition duration-500 hover:-translate-y-1 hover:border-slate-300 hover:shadow-[0_34px_80px_rgba(15,23,42,0.18)] sm:px-10 sm:py-12">
            <div class="text-center">
                <h2 class="signin-display mt-2 text-5xl font-bold tracking-[0.06em] text-red-700 sm:text-6xl">
                    Log In
                </h2>
                <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-center text-sm font-semibold text-amber-800">
                    Authorized administrators only
                </div>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="Email"
                        class="signin-field w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-base font-medium text-slate-900 outline-none transition hover:border-slate-300 hover:bg-slate-50/60 hover:placeholder:text-red-300 placeholder:font-normal placeholder:text-red-300 focus:border-red-400 focus:outline-none focus:ring-4 focus:ring-red-100 focus-visible:outline-none"
                    >
                </div>

                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Password"
                        class="signin-field w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 pr-12 text-base font-medium text-slate-900 outline-none transition hover:border-slate-300 hover:bg-slate-50/60 hover:placeholder:text-red-300 placeholder:font-normal placeholder:text-red-300 focus:border-red-400 focus:outline-none focus:ring-4 focus:ring-red-100 focus-visible:outline-none"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-emerald-600"
                        aria-label="Toggle password visibility"
                    >
                        <i id="eyeIcon" class="fa-regular fa-eye text-base"></i>
                    </button>
                </div>

                <div class="flex flex-col gap-3 pt-1 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                    <label class="inline-flex items-center gap-2 font-medium">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-300 focus:outline-none">
                        <span>Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="font-semibold text-emerald-600 transition hover:text-emerald-700 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-2xl px-6 py-4 text-lg font-black uppercase tracking-[0.14em] text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:scale-[1.01] hover:shadow-xl"
                    style="background: linear-gradient(135deg, #18a34a 0%, #157f67 100%);"
                >
                    LOG IN
                </button>

            </form>
                </div>

                <div class="pt-6 text-center text-sm leading-6 tracking-wide text-slate-400">
                    © 2026 RedLion Construction. All rights reserved.
                </div>
            </div>
        </section>
    </div>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (togglePassword && password && eyeIcon) {
        togglePassword.addEventListener('click', () => {
            const isPassword = password.type === 'password';
            password.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('fa-eye', !isPassword);
            eyeIcon.classList.toggle('fa-eye-slash', isPassword);
        });
    }
</script>
@endsection
