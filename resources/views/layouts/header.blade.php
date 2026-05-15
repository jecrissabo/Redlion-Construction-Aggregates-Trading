<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redlion</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<script src="//unpkg.com/alpinejs" defer></script>
</head>

<!-- ================= TOP CONTACT BAR ================= -->
<div class="relative overflow-hidden bg-gradient-to-r from-[#0f0f10] via-[#18181b] to-[#0f0f10] text-white text-[11px] md:text-xs">
    <!-- Effects -->
    <div class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_left,rgba(239,68,68,0.28),transparent_25%),radial-gradient(circle_at_right,rgba(249,115,22,0.22),transparent_25%)]"></div>
    <div class="absolute -top-8 left-12 w-24 h-24 bg-red-500/20 rounded-full blur-2xl animate-float-soft pointer-events-none"></div>
    <div class="absolute -bottom-8 right-10 w-24 h-24 bg-orange-400/20 rounded-full blur-2xl animate-float-slow pointer-events-none"></div>
    <div class="topbar-shine pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 md:px-6 py-2.5 flex flex-col md:flex-row items-center justify-between gap-2">
        <div class="flex items-center gap-2 md:gap-3">
            <a href="https://www.facebook.com/profile.php?id=61583316754739" class="social-fx">
                <i class="fab fa-facebook-f"></i>
            </a>

            <a href="https://www.instagram.com/redlioncat.cdo/" class="social-fx">
                <i class="fab fa-instagram"></i>
            </a>

            <a href="https://www.tiktok.com/@danielfabe945" class="social-fx">
                <i class="fab fa-tiktok"></i>
            </a>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-5 text-white/90 text-center">
            <span class="flex items-center gap-2 hover:text-white transition">
                <i class="fa-regular fa-envelope text-red-400"></i>
                inquire.redlion@gmail.com
            </span>
            <span class="hidden sm:block text-white/20">|</span>
            <span class="flex items-center gap-2 hover:text-white transition">
                <i class="fa-solid fa-phone text-orange-400"></i>
                09171 409 986 / 0919 099 7693
            </span>
        </div>
    </div>
</div>

<!-- ================= MAIN NAVBAR ================= -->
<header class="sticky top-0 z-50">
    <div class="relative overflow-visible bg-white/82 backdrop-blur-2xl border-b border-red-100 shadow-[0_14px_40px_rgba(15,23,42,0.08)]">
        <!-- Navbar Effects -->
        <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(255,255,255,0.92),rgba(254,242,242,0.84),rgba(255,247,237,0.85),rgba(255,255,255,0.92))]"></div>
        <div class="absolute -top-10 left-20 w-36 h-36 bg-red-200/30 rounded-full blur-3xl animate-float-soft pointer-events-none"></div>
        <div class="absolute -top-12 right-16 w-40 h-40 bg-orange-200/25 rounded-full blur-3xl animate-float-slow pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-52 h-20 bg-gradient-to-r from-transparent via-red-100/40 to-transparent blur-2xl pointer-events-none"></div>
        <div class="nav-shine pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 md:px-6 py-4 md:py-5 flex justify-between items-center">

            <!-- LEFT MENU -->
            <nav class="hidden md:flex items-center gap-3 lg:gap-4 text-[13px] lg:text-sm font-bold tracking-wide">
                <a href="{{ route('welcome') }}" class="nav-link-fx">
                    <span>HOME</span>
                </a>

                <a href="{{ route('about') }}" class="nav-link-fx">
                    <span>ABOUT</span>
                </a>

                <!-- Services Dropdown -->
                <div x-data="{ open: false }" class="relative z-50">
                    <button
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                        class="nav-link-fx flex items-center gap-2"
                        type="button"
                    >
                        <span>SERVICES</span>
                        <i class="fas fa-chevron-down text-[10px] transition duration-300" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="open"
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                        class="absolute left-0 mt-4 w-72 rounded-3xl bg-white/95 backdrop-blur-xl shadow-[0_25px_60px_rgba(0,0,0,0.15)] border border-red-100 py-3 z-[999]"
                        style="display:none;"
                    >
                        <div class="absolute inset-0 rounded-3xl bg-[radial-gradient(circle_at_top_right,rgba(239,68,68,0.10),transparent_30%),radial-gradient(circle_at_bottom_left,rgba(249,115,22,0.08),transparent_30%)] pointer-events-none"></div>

                        <div class="relative px-4 pb-3 border-b border-red-100">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-red-500 font-extrabold mb-2">Services</p>
                            <a href="{{ route('services.residential.design') }}" class="dropdown-link-fx">
                                <span class="dropdown-icon bg-red-50 text-red-500">
                                    <i class="fa-solid fa-drafting-compass"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">Design & Planning</span>
                                    <span class="block text-xs text-gray-500">Project concept and planning solutions</span>
                                </span>
                            </a>
                        </div>

                        <div class="relative px-4 py-3 border-b border-red-100">
                            <a href="{{ route('services.commercial.office') }}" class="dropdown-link-fx">
                                <span class="dropdown-icon bg-orange-50 text-orange-500">
                                    <i class="fa-solid fa-building"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">Office Buildings</span>
                                    <span class="block text-xs text-gray-500">Commercial and office construction works</span>
                                </span>
                            </a>
                        </div>

                        <div class="relative px-4 pt-3">
                            <a href="{{ route('services.design.interior') }}" class="dropdown-link-fx">
                                <span class="dropdown-icon bg-pink-50 text-pink-500">
                                    <i class="fa-solid fa-couch"></i>
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">Interior Design Presentation</span>
                                    <span class="block text-xs text-gray-500">Elegant and modern interior solutions</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- CENTER LOGO -->
            <div class="text-center flex-1 md:flex-none">
                <a href="{{ route('welcome') }}" class="inline-flex items-center justify-center group">
                    <div class="relative">
                        <div class="absolute inset-0 rounded-[1.9rem] bg-gradient-to-tr from-red-500/35 to-orange-400/30 blur-xl opacity-50 group-hover:opacity-90 transition duration-300"></div>
                        <div class="absolute -inset-1 rounded-[2rem] border border-white/60 opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <div class="relative w-16 h-16 md:w-[74px] md:h-[74px] rounded-[1.8rem] bg-white border border-red-100 shadow-[0_12px_30px_rgba(239,68,68,0.12)] flex items-center justify-center overflow-hidden group-hover:-translate-y-1 group-hover:scale-[1.03] transition duration-300">
                            <img src="{{ asset('images/REDLION LOGO ROUND.png') }}"
                                 class="w-12 h-12 md:w-14 md:h-14 object-contain drop-shadow-[0_4px_10px_rgba(0,0,0,0.12)]"
                                 alt="RedLion Logo">
                        </div>
                    </div>
                </a>
            </div>

            <!-- RIGHT MENU -->
            <nav class="hidden md:flex items-center gap-3 lg:gap-4 text-[13px] lg:text-sm font-bold tracking-wide">
                <a href="{{ route('portfolio') }}" class="nav-link-fx">
                    <span>PORTFOLIO</span>
                </a>

                <a href="{{ route('contact') }}" class="nav-link-fx">
                    <span>CONTACT</span>
                </a>

                <a href="{{ route('signin') }}" class="nav-link-fx nav-link-account">
                    <span>ACCOUNT</span>
                </a>
            </nav>
    </div>
</header>

<script>
    function toggleMenu() {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    }
</script>

<style>
    .topbar-shine{
        position:absolute;
        top:0;
        left:-20%;
        width:20%;
        height:100%;
        background:linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
        transform:skewX(-18deg);
        animation:shineSlide 7s linear infinite;
    }

    .nav-shine{
        position:absolute;
        top:0;
        left:-18%;
        width:18%;
        height:100%;
        background:linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
        transform:skewX(-20deg);
        animation:shineSlide 9s linear infinite;
        opacity:.8;
    }

    .social-fx{
        width:2rem;
        height:2rem;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:999px;
        border:1px solid rgba(255,255,255,.12);
        background:rgba(255,255,255,.05);
        transition:all .28s ease;
    }

    .social-fx:hover{
        transform:translateY(-2px) scale(1.06);
        background:linear-gradient(135deg, rgba(239,68,68,.95), rgba(249,115,22,.95));
        border-color:transparent;
        box-shadow:0 10px 18px rgba(239,68,68,.18);
    }

    .nav-link-fx{
        position:relative;
        padding:.72rem 1rem;
        border-radius:999px;
        color:#1f2937;
        transition:all .25s ease;
        overflow:hidden;
    }

    .nav-link-fx::before{
        content:"";
        position:absolute;
        inset:0;
        background:linear-gradient(135deg, rgba(254,242,242,.95), rgba(255,247,237,.95));
        opacity:0;
        transition:all .25s ease;
    }

    .nav-link-fx span,
    .nav-link-fx i{
        position:relative;
        z-index:2;
    }

    .nav-link-fx:hover{
        color:#dc2626;
        transform:translateY(-1px);
        box-shadow:0 8px 20px rgba(239,68,68,0.08);
    }

    .nav-link-fx:hover::before{
        opacity:1;
    }

    .nav-link-fx::after{
        content:"";
        position:absolute;
        left:50%;
        bottom:8px;
        width:0;
        height:2px;
        background:linear-gradient(90deg, #ef4444, #f97316);
        transform:translateX(-50%);
        transition:width .25s ease;
        border-radius:999px;
    }

    .nav-link-fx:hover::after{
        width:45%;
    }

    .nav-link-account{
        background:linear-gradient(135deg, #ef4444, #f97316);
        color:#fff !important;
        box-shadow:0 10px 20px rgba(239,68,68,0.20);
    }

    .nav-link-account::before,
    .nav-link-account::after{
        display:none;
    }

    .nav-link-account:hover{
        background:linear-gradient(135deg, #dc2626, #ea580c);
        color:#fff !important;
        box-shadow:0 14px 26px rgba(239,68,68,0.24);
    }

    .dropdown-link-fx{
        display:flex;
        align-items:flex-start;
        gap:.9rem;
        width:100%;
        padding:.8rem;
        border-radius:1rem;
        transition:all .25s ease;
        position:relative;
    }

    .dropdown-link-fx:hover{
        background:#fff5f5;
        transform:translateX(3px);
    }

    .dropdown-icon{
        width:2.6rem;
        height:2.6rem;
        border-radius:1rem;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        font-size:.95rem;
        box-shadow:0 8px 18px rgba(15,23,42,.05);
    }

    .menu-btn-fx{
        width:2.75rem;
        height:2.75rem;
        border-radius:1rem;
        background:#fff;
        border:1px solid rgba(254, 202, 202, .8);
        box-shadow:0 8px 18px rgba(15,23,42,.06);
        display:flex;
        align-items:center;
        justify-content:center;
        color:#374151;
        transition:all .25s ease;
    }

    .menu-btn-fx:hover{
        color:#dc2626;
        transform:translateY(-1px);
        box-shadow:0 12px 20px rgba(239,68,68,.10);
        background:#fff5f5;
    }

    .mobile-nav-fx{
        display:block;
        width:100%;
        padding:.95rem 1rem;
        border-radius:1rem;
        font-weight:700;
        color:#374151;
        background:#fff;
        border:1px solid rgba(254,202,202,.8);
        text-align:center;
        transition:all .25s ease;
    }

    .mobile-nav-fx:hover{
        background:#fff5f5;
        color:#dc2626;
        transform:translateY(-1px);
        box-shadow:0 10px 18px rgba(239,68,68,.08);
    }

    .mobile-nav-account{
        background:linear-gradient(135deg, #ef4444, #f97316);
        color:#fff;
        border:none;
        box-shadow:0 10px 20px rgba(239,68,68,0.18);
    }

    .mobile-nav-account:hover{
        background:linear-gradient(135deg, #dc2626, #ea580c);
        color:#fff;
    }

    @keyframes shineSlide{
        0%{ left:-25%; }
        100%{ left:120%; }
    }

    @keyframes floatSoft{
        0%,100%{ transform:translateY(0); }
        50%{ transform:translateY(-8px); }
    }

    @keyframes floatSlow{
        0%,100%{ transform:translateY(0); }
        50%{ transform:translateY(-14px); }
    }

    .animate-float-soft{
        animation:floatSoft 6s ease-in-out infinite;
    }

    .animate-float-slow{
        animation:floatSlow 8s ease-in-out infinite;
    }
</style>