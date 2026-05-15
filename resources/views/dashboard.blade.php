{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')

<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="min-h-screen bg-gray-100 text-gray-800">
{{-- ✅ COMPANY ROBOTIC SUCCESS POPUP --}}
@if(session('success'))
<div
    x-data="{ show:true }"
    x-init="setTimeout(() => show=false, 3200)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    class="fixed top-6 right-6 z-[9999]"
>
    <div class="relative px-5 py-4 rounded-xl shadow-xl border border-emerald-300 bg-white/95 backdrop-blur-lg text-emerald-700 font-mono text-sm tracking-wide">
        <div class="absolute inset-0 overflow-hidden rounded-xl pointer-events-none">
            <div class="w-full h-[2px] bg-emerald-400/40 animate-pulse"></div>
        </div>

        <div class="flex items-center gap-3 relative z-10">
            <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}"
                 class="w-10 h-10 rounded-md object-cover shadow-md"
                 alt="Company Logo">

            <div class="leading-tight">
                <div class="text-[10px] text-emerald-500 tracking-widest font-semibold">
                    SYSTEM UPDATE
                </div>

                <div class="font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif

  {{-- PAGE HEADER --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-semibold">Dashboard</h1>
      <div class="text-xs text-gray-500">Home / <span class="text-gray-700 font-semibold">Dashboard</span></div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    {{-- ✅ DEFINE CARDS HERE --}}
@php
  $cards = [
    [
      'title' => 'Projects Posted',
      'value' => $totalProjects ?? 0,
      // Building / site icon
      'icon'  => 'M3.75 21h16.5M4.5 18.75h15M6.75 21V6.75A.75.75 0 017.5 6h9a.75.75 0 01.75.75V21M9 9.75h.008v.008H9V9.75zm0 3h.008v.008H9v-.008zm0 3h.008v.008H9v-.008zm3-6h.008v.008H12v-.008zm0 3h.008v.008H12v-.008zm0 3h.008v.008H12v-.008zm3-6h.008v.008H15v-.008zm0 3h.008v.008H15v-.008zm0 3h.008v.008H15v-.008z',
    ],
    [
      'title' => 'Registered Staff',
      'value' => $totalStaff ?? 0,
      // Workers / team icon
      'icon'  => 'M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 10-8 0 4 4 0 008 0zm8 4a4 4 0 10-8 0',
    ],
    [
      'title' => 'Ongoing Projects',
      'value' => $activeProjects ?? 0,
      // Tools / maintenance icon
      'icon'  => 'M11.42 3.158a.75.75 0 011.06 0l1.06 1.06a.75.75 0 010 1.061l-1.767 1.768 2.474 2.474 1.768-1.767a.75.75 0 011.06 0l1.061 1.06a.75.75 0 010 1.061l-5.657 5.657a2.25 2.25 0 01-3.182 0l-4.243-4.243a2.25 2.25 0 010-3.182l5.657-5.657z',
    ],
    [
      'title' => 'Completed Projects',
      'value' => $completedProjects ?? 0,
      // Verified / finished project
      'icon'  => 'M9 12l2 2 4-4m5.25 2.25a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z',
    ],
    [
      'title' => 'Pending Projects',
      'value' => $pendingProjects ?? 0,
      // Time / waiting icon
      'icon'  => 'M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z',
    ],
    [
      'title' => 'Cancelled Projects',
      'value' => $cancelledProjects ?? 0,
      // Stop / cancelled icon
      'icon'  => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5m9-1.5a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z',
    ],
  ];

  $palette = [
    'Projects Posted'    => 'bg-blue-600',
    'Registered Staff'   => 'bg-emerald-600',
    'Ongoing Projects'   => 'bg-yellow-500',
    'Completed Projects' => 'bg-red-600',
    'Pending Projects'   => 'bg-purple-600',
    'Cancelled Projects' => 'bg-rose-600',
  ];

  $yearNow = now()->year;

  $chartData = [
    'Completed' => (int)($completedProjects ?? 0),
    'Ongoing'   => (int)($activeProjects ?? 0),
    'Pending'   => (int)($pendingProjects ?? 0),
    'Cancelled' => (int)($cancelledProjects ?? 0),
  ];

  $totalTracked = array_sum($chartData);

  $chartPercents = collect($chartData)->map(function ($value) use ($totalTracked) {
    return $totalTracked > 0 ? round(($value / $totalTracked) * 100) : 0;
  });
@endphp

    {{-- ================= STATS CARDS + CALENDAR / CLOCK ================= --}}
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-4">

      {{-- LEFT: STATS CARDS --}}
      <div class="xl:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($cards as $i => $c)
          @php $bg = $palette[$c['title']] ?? 'bg-slate-600'; @endphp

          <div class="rounded-md overflow-hidden shadow-sm border border-gray-200 bg-white h-full">
            <div class="{{ $bg }} text-white p-4 h-full flex items-center">
              <div class="flex items-start justify-between gap-4 w-full">
                <div class="min-w-0">
                  <div class="text-5xl font-bold leading-none"
                       x-data="statCounter({{ (int)$c['value'] }})"
                       x-init="start()"
                       x-text="display"></div>
                  <div class="text-sm opacity-90 mt-1 leading-snug">{{ $c['title'] }}</div>
                </div>

                <div class="opacity-25 shrink-0">
                  <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- RIGHT: CALENDAR + LIVE CLOCK --}}
      <div x-data="calendarClock()" x-init="init()" class="bg-white border border-gray-200 rounded-md shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
          <h3 class="font-semibold text-black-700">Calendar & Clock</h3>
          <p class="text-xs text-black-500 mt-1">Live date and time</p>
        </div>

        <div class="p-4 space-y-4">
          {{-- live clock --}}
          <div class="rounded-xl bg-gray-900 text-white p-4 shadow-sm">
            <div class="text-[10px] uppercase tracking-[0.18em] text-white/60">Live Time</div>
            <div class="mt-2 text-3xl font-bold leading-none" x-text="time"></div>
            <div class="mt-2 text-xs text-white/70" x-text="dateLabel"></div>
          </div>

          {{-- month header --}}
          <div class="flex items-center justify-between">
            <button type="button"
                    @click="prevMonth()"
                    class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 transition">
              ‹
            </button>

            <div class="text-center">
              <div class="text-sm font-bold text-gray-800" x-text="monthYear"></div>
              <div class="text-[11px] text-black-400">Calendar View</div>
            </div>

            <button type="button"
                    @click="nextMonth()"
                    class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 transition">
              ›
            </button>
          </div>

          {{-- weekdays --}}
          <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-gray-400">
            <template x-for="day in weekDays" :key="day">
              <div class="py-1" x-text="day"></div>
            </template>
          </div>

          {{-- dates --}}
          <div class="grid grid-cols-7 gap-1">
            <template x-for="(day, idx) in days" :key="idx">
              <div
                class="aspect-square rounded-lg text-xs flex items-center justify-center font-medium transition"
                :class="day === null
                  ? 'bg-transparent'
                  : (isToday(day)
                      ? 'bg-blue-600 text-white shadow-sm'
                      : 'bg-gray-50 text-gray-700 hover:bg-gray-100')"
                x-text="day ?? ''"
              ></div>
            </template>
          </div>
        </div>
      </div>
    </div>

   {{-- PREMIUM PROJECT ANALYTICS --}}
<style>
  .analytics-card {
    background:
      linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(248,250,252,0.96) 100%),
      radial-gradient(circle at top left, rgba(185,28,28,0.08), transparent 34%);
  }
</style>

<div class="relative grid grid-cols-1 xl:grid-cols-3 gap-5">
  {{-- MAIN CHART --}}
  <div class="analytics-card xl:col-span-2 relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_22px_55px_rgba(15,23,42,0.10)] hover:shadow-[0_26px_64px_rgba(15,23,42,0.13)] transition duration-300">

    {{-- premium layered background --}}
    <div class="absolute inset-0 opacity-80"
         style="background-image: linear-gradient(rgba(148,163,184,0.10) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,0.10) 1px, transparent 1px); background-size: 38px 38px;"></div>

    {{-- side rails --}}
    <div class="absolute left-0 top-0 h-full w-1 bg-red-700"></div>
    <div class="absolute right-0 top-0 h-full w-px bg-slate-200"></div>

    {{-- premium top glow line --}}
    <div class="absolute top-0 left-0 w-full h-1 rounded-t-2xl bg-gradient-to-r from-red-800 via-red-600 to-amber-400"></div>

    <div class="relative z-10 px-5 md:px-6 pt-5 pb-4 border-b border-slate-200/80 rounded-t-2xl">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-red-50 border border-red-100 text-[10px] font-extrabold uppercase tracking-[0.20em] text-red-700">
            <span class="w-2 h-2 rounded-full bg-red-600"></span>
            Premium Analytics
          </div>

          <h3 class="mt-3 text-2xl md:text-3xl font-black tracking-tight text-slate-950 leading-tight">
            Company Project Monitoring
          </h3>

          <p class="mt-1.5 text-sm text-slate-500 max-w-2xl">
            Overview of the company’s ongoing, completed, pending, and cancelled projects for {{ $yearNow }}.
          </p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
          <div class="min-w-[102px] rounded-xl px-3 py-2 bg-gradient-to-br from-slate-950 via-slate-900 to-red-950 text-white shadow-[0_14px_30px_rgba(15,23,42,0.22)]">
            <div class="text-[9px] uppercase tracking-[0.22em] text-white/60">Year</div>
            <div class="mt-1 text-xl font-black">{{ $yearNow }}</div>
          </div>

          <div class="min-w-[120px] rounded-xl px-3 py-2 bg-white border border-slate-200 text-slate-900 shadow-[0_12px_28px_rgba(15,23,42,0.08)]">
            <div class="text-[9px] uppercase tracking-[0.22em] text-slate-400">Tracked</div>
            <div class="mt-1 text-xl font-black">{{ $totalTracked }}</div>
          </div>
        </div>
      </div>

      {{-- refined legend pills --}}
      <div class="mt-4 flex flex-wrap gap-2">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white border border-emerald-200 text-emerald-700 text-[11px] font-extrabold shadow-sm">
          <span class="w-2 h-2 rounded-full bg-green-500"></span>
          Completed
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white border border-blue-200 text-blue-700 text-[11px] font-extrabold shadow-sm">
          <span class="w-2 h-2 rounded-full bg-blue-500"></span>
          Ongoing
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white border border-amber-200 text-amber-700 text-[11px] font-extrabold shadow-sm">
          <span class="w-2 h-2 rounded-full bg-amber-500"></span>
          Pending
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-white border border-rose-200 text-rose-700 text-[11px] font-extrabold shadow-sm">
          <span class="w-2 h-2 rounded-full bg-rose-500"></span>
          Cancelled
        </div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-slate-950 text-white text-[11px] font-extrabold shadow-md">
          <span class="w-2 h-2 rounded-full bg-white"></span>
          Total Trend
        </div>
      </div>
    </div>

    <div class="relative z-10 p-4 md:p-5">
      <div class="rounded-xl border border-slate-200 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.06)] p-3 md:p-4">
        <div class="mb-3 flex items-center justify-between">
          <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Monthly Performance</p>
            <h4 class="text-base font-black text-slate-900 mt-1">Status Trend Overview</h4>
          </div>

          <div class="hidden md:flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] font-bold text-slate-600">
            <span class="w-2 h-2 rounded-full bg-red-700"></span>
            Updated View
          </div>
        </div>

        <div class="h-[300px]">
          <canvas id="ultraPremiumProjectChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- SIDE DONUT CARD --}}
  @php
    $statusBreakdown = $statusChart ?? [
      'Completed' => 0,
      'Ongoing'   => 0,
      'Pending'   => 0,
      'Cancelled' => 0,
    ];

    $statusTotal = array_sum($statusBreakdown);

    $statusPercents = [
      'Completed' => $statusTotal > 0 ? round(($statusBreakdown['Completed'] / $statusTotal) * 100) : 0,
      'Ongoing'   => $statusTotal > 0 ? round(($statusBreakdown['Ongoing'] / $statusTotal) * 100) : 0,
      'Pending'   => $statusTotal > 0 ? round(($statusBreakdown['Pending'] / $statusTotal) * 100) : 0,
      'Cancelled' => $statusTotal > 0 ? round(($statusBreakdown['Cancelled'] / $statusTotal) * 100) : 0,
    ];

    $completedCount = (int) ($statusBreakdown['Completed'] ?? 0);
    $ongoingCount = (int) ($statusBreakdown['Ongoing'] ?? 0);
    $pendingCount = (int) ($statusBreakdown['Pending'] ?? 0);
    $cancelledCount = (int) ($statusBreakdown['Cancelled'] ?? 0);
  @endphp

  <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_22px_55px_rgba(15,23,42,0.10)]">
    <div class="absolute inset-0"
         style="background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(248,250,252,0.96) 100%);">
    </div>

    <div class="absolute left-0 top-0 h-full w-1 bg-red-700"></div>
    <div class="absolute right-0 top-0 h-full w-px bg-slate-200"></div>

    <div class="absolute top-0 left-0 w-full h-1 rounded-t-2xl bg-gradient-to-r from-red-800 via-red-600 to-amber-400"></div>

    <div class="relative z-10 px-5 py-4 border-b border-slate-200/80 rounded-t-2xl">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h3 class="text-xl font-black tracking-tight text-slate-950">Status Mix</h3>
          <p class="mt-1 text-xs text-slate-500">Project status distribution</p>
        </div>

        <div class="rounded-lg bg-gradient-to-br from-slate-950 via-slate-900 to-red-950 px-3 py-2 text-white shadow-lg">
          <div class="text-[9px] uppercase tracking-[0.18em] text-white/60">Total</div>
          <div class="text-base font-black">{{ $statusTotal }}</div>
        </div>
      </div>
    </div>

    <div class="relative z-10 p-4">
      <div class="rounded-xl border border-slate-200 bg-white shadow-[0_12px_28px_rgba(15,23,42,0.06)] p-3">
        <div class="h-[220px]">
          <canvas id="statusDonutChart"></canvas>
        </div>
      </div>

      <div class="mt-4 grid grid-cols-1 gap-2.5">
        <div class="group rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between shadow-sm hover:border-emerald-200 hover:shadow-md transition-all duration-300">
          <div class="flex items-center gap-3">
            <span class="w-2.5 h-8 rounded-full bg-green-500"></span>
            <div>
              <span class="block text-xs font-black text-green-700">Completed</span>
              <span class="text-[10px] text-emerald-600 font-semibold">Successfully finished</span>
            </div>
          </div>
          <div class="text-right">
            <div class="text-sm font-black text-slate-900">{{ $statusBreakdown['Completed'] }}</div>
            <div class="text-[10px] text-emerald-600 font-bold">{{ $statusPercents['Completed'] }}%</div>
          </div>
        </div>

        <div class="group rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between shadow-sm hover:border-blue-200 hover:shadow-md transition-all duration-300">
          <div class="flex items-center gap-3">
            <span class="w-2.5 h-8 rounded-full bg-blue-500"></span>
            <div>
              <span class="block text-xs font-black text-blue-700">Ongoing</span>
              <span class="text-[10px] text-blue-600 font-semibold">Active projects now</span>
            </div>
          </div>
          <div class="text-right">
            <div class="text-sm font-black text-slate-900">{{ $statusBreakdown['Ongoing'] }}</div>
            <div class="text-[10px] text-blue-600 font-bold">{{ $statusPercents['Ongoing'] }}%</div>
          </div>
        </div>

        <div class="group rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between shadow-sm hover:border-amber-200 hover:shadow-md transition-all duration-300">
          <div class="flex items-center gap-3">
            <span class="w-2.5 h-8 rounded-full bg-amber-500"></span>
            <div>
              <span class="block text-xs font-black text-amber-700">Pending</span>
              <span class="text-[10px] text-amber-600 font-semibold">Waiting for action</span>
            </div>
          </div>
          <div class="text-right">
            <div class="text-sm font-black text-slate-900">{{ $statusBreakdown['Pending'] }}</div>
            <div class="text-[10px] text-amber-600 font-bold">{{ $statusPercents['Pending'] }}%</div>
          </div>
        </div>

        <div class="group rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between shadow-sm hover:border-rose-200 hover:shadow-md transition-all duration-300">
          <div class="flex items-center gap-3">
            <span class="w-2.5 h-8 rounded-full bg-rose-500"></span>
            <div>
              <span class="block text-xs font-black text-red-700">Cancelled</span>
              <span class="text-[10px] text-rose-600 font-semibold">Projects stopped</span>
            </div>
          </div>
          <div class="text-right">
            <div class="text-sm font-black text-slate-900">{{ $statusBreakdown['Cancelled'] }}</div>
            <div class="text-[10px] text-rose-600 font-bold">{{ $statusPercents['Cancelled'] }}%</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

   {{-- ================= PREMIUM RECENT PROJECTS TABLE ================= --}}
<div x-data="{ search: '' }"
     class="relative overflow-hidden rounded-[30px] border border-white/80 bg-white/85 backdrop-blur-2xl shadow-[0_28px_85px_rgba(15,23,42,0.14)] ring-1 ring-slate-900/5">

  {{-- background effects --}}
  <div class="absolute inset-0"
       style="background:
          linear-gradient(135deg, rgba(255,255,255,0.96), rgba(239,246,255,0.88) 45%, rgba(250,245,255,0.92)),
          radial-gradient(circle at top left, rgba(14,165,233,0.16), transparent 30%),
          radial-gradient(circle at bottom right, rgba(217,70,239,0.12), transparent 32%);"></div>
  <div class="absolute -top-20 -left-20 w-72 h-72 rounded-full bg-sky-300/25 blur-3xl"></div>
  <div class="absolute -bottom-24 -right-20 w-72 h-72 rounded-full bg-fuchsia-300/20 blur-3xl"></div>
  <div class="absolute top-0 left-0 w-full h-[4px] bg-gradient-to-r from-cyan-400 via-blue-600 to-fuchsia-500"></div>

  {{-- HEADER + SEARCH --}}
  <div class="relative z-10 px-6 py-6 border-b border-white/70">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
      <div class="min-w-0">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-950 text-black border border-white/20 shadow-[0_12px_28px_rgba(15,23,42,0.22)] text-[10px] font-extrabold uppercase tracking-[0.18em]">
          <span class="w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_14px_rgba(103,232,249,0.85)] animate-pulse"></span>
          Latest Records
        </div>

        <h3 class="mt-3 text-2xl md:text-3xl font-black text-slate-950 tracking-tight leading-tight">
          Recent Company Projects
        </h3>

        <p class="mt-1.5 text-sm text-slate-500">
          Latest posted and monitored company projects
        </p>
      </div>

      {{-- right search --}}
      <div class="w-full lg:w-auto flex justify-start lg:justify-end">
        <div class="relative w-full lg:w-[380px] xl:w-[430px]">
          <svg class="w-5 h-5 text-blue-500 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"
               fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>

          <input
            type="text"
            x-model="search"
            placeholder="Search company project..."
            class="w-full text-sm md:text-base border border-white/80 bg-white/90 rounded-2xl pl-12 pr-4 py-3.5 shadow-[0_14px_35px_rgba(15,23,42,0.10)] focus:ring-4 focus:ring-blue-500/15 focus:border-blue-400 focus:shadow-[0_18px_40px_rgba(59,130,246,0.18)] outline-none transition duration-200"
          >
        </div>
      </div>
    </div>
  </div>

  <div class="relative z-10 overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-100 border-b border-slate-200/80">
        <tr class="text-left text-slate-600">
          <th class="px-6 py-4 font-bold whitespace-nowrap">Project Name</th>
          <th class="px-6 py-4 font-bold whitespace-nowrap">Owner Name</th>
          <th class="px-6 py-4 font-bold whitespace-nowrap">Status</th>
          <th class="px-6 py-4 font-bold whitespace-nowrap">Posted At</th>
          <th class="px-6 py-4 font-bold whitespace-nowrap text-center">Action</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-200/70">
        @forelse($recentProjects ?? [] as $project)
          @php
            $status = strtolower($project->status ?? 'pending');
            $searchable = strtolower(($project->name ?? '').' '.($project->owner_name ?? '').' '.($project->status ?? ''));

            $statusClasses = $status === 'completed'
              ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
              : ($status === 'cancelled'
                ? 'bg-rose-50 text-rose-700 border-rose-200'
                : ($status === 'ongoing'
                  ? 'bg-blue-50 text-blue-700 border-blue-200'
                  : 'bg-amber-50 text-amber-700 border-amber-200'));

            $statusDot = $status === 'completed'
              ? 'bg-emerald-500'
              : ($status === 'cancelled'
                ? 'bg-rose-500'
                : ($status === 'ongoing'
                  ? 'bg-blue-500'
                  : 'bg-amber-500'));
          @endphp

          <tr x-show="'{{ $searchable }}'.includes(search.toLowerCase())"
              class="hover:bg-white/80 transition duration-200 align-middle">

            <td class="px-6 py-4">
              <div class="font-bold text-slate-800 leading-tight">{{ $project->name ?? 'N/A' }}</div>
              <div class="text-xs text-slate-400 mt-1">Project record</div>
            </td>

            <td class="px-6 py-4 text-slate-700 font-medium">
              <div class="leading-tight">{{ $project->owner_name ?? 'N/A' }}</div>
            </td>

            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold border shadow-sm {{ $statusClasses }}">
                <span class="w-2 h-2 rounded-full {{ $statusDot }}"></span>
                {{ ucfirst($status) }}
              </span>
            </td>

            <td class="px-6 py-4 text-slate-500 font-medium whitespace-nowrap">
              {{ optional($project->created_at)->format('M d, Y') ?? 'N/A' }}
            </td>

            {{-- ACTION: VIEW MODAL + EDIT STATUS --}}
            <td class="px-6 py-4 text-center" x-data="{ open:false, edit:false }">
              <button
                type="button"
                @click="open=true; edit=false"
                class="inline-flex items-center justify-center gap-2 min-w-[125px] px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-black text-xs font-bold hover:from-blue-700 hover:to-indigo-700 shadow-md hover:shadow-lg transition">
                View Details
                <span>→</span>
              </button>
{{-- VIEW MODAL --}}
<div x-show="open" x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6"
     style="display:none;">

  {{-- Backdrop --}}
  <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-sm" @click="open=false; edit=false"></div>

  {{-- Modal --}}
  <div x-show="open"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0 translate-y-6 scale-95"
       x-transition:enter-end="opacity-100 translate-y-0 scale-100"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100 translate-y-0 scale-100"
       x-transition:leave-end="opacity-0 translate-y-4 scale-95"
       class="relative w-full max-w-3xl overflow-hidden rounded-[32px] border border-slate-200 bg-white shadow-[0_35px_90px_rgba(15,23,42,0.30)]">

    {{-- Soft controlled background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-slate-100"></div>
    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-red-500 to-pink-500"></div>
    <div class="absolute -top-16 -right-10 w-56 h-56 rounded-full bg-blue-200/30 blur-3xl"></div>
    <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-pink-200/25 blur-3xl"></div>

    {{-- Header --}}
    <div class="relative z-10 px-6 md:px-7 py-5 border-b border-pink-300/40 bg-gradient-to-r from-red-500 via-rose-500 to-pink-500">
      <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-500 border border-white/20 text-[10px] font-extrabold uppercase tracking-[0.18em] text-white shadow-sm">
            <span class="w-2 h-2 rounded-full {{ $statusDot }}"></span>
            Project Overview
          </div>

          <h3 class="mt-3 text-2xl font-black text-white tracking-tight leading-tight">
            {{ $project->name ?? 'Project Details' }}
          </h3>

          <p class="mt-1 text-sm text-white/85">
            View project information and update current status
          </p>
        </div>

        <button @click="open=false; edit=false"
                class="shrink-0 w-11 h-11 rounded-2xl bg-white/15 border border-white/20 text-white hover:bg-red-500 hover:border-red-400 transition grid place-items-center shadow-sm">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Body --}}
    <div class="relative z-10 px-6 md:px-7 py-6 space-y-6 max-h-[78vh] overflow-y-auto">

      {{-- Detail cards --}}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="rounded-[24px] border border-blue-200 bg-blue-50 shadow-sm p-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-[11px] uppercase tracking-[0.18em] text-blue-700 font-extrabold">Project Name</p>
              <p class="mt-3 text-base font-black text-slate-900 leading-snug">
                {{ $project->name ?? 'N/A' }}
              </p>
              <p class="mt-2 text-xs text-slate-600">Registered company project record</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-500 text-white grid place-items-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 21h16.5M4.5 18.75h15M6.75 21V6.75A.75.75 0 017.5 6h9a.75.75 0 01.75.75V21"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-[24px] border border-violet-200 bg-violet-50 shadow-sm p-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-[11px] uppercase tracking-[0.18em] text-violet-700 font-extrabold">Owner Name</p>
              <p class="mt-3 text-base font-black text-slate-900 leading-snug">
                {{ $project->owner_name ?? 'N/A' }}
              </p>
              <p class="mt-2 text-xs text-slate-600">Assigned project owner</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-violet-500 text-white grid place-items-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 1115 0A17.933 17.933 0 0112 21.75a17.933 17.933 0 01-7.5-1.632z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-[24px] border border-emerald-200 bg-emerald-50 shadow-sm p-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-[11px] uppercase tracking-[0.18em] text-emerald-700 font-extrabold">Current Status</p>
              <div class="mt-3">
                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full text-xs font-extrabold border shadow-sm {{ $statusClasses }}">
                  <span class="w-2 h-2 rounded-full {{ $statusDot }}"></span>
                  {{ ucfirst($status) }}
                </span>
              </div>
              <p class="mt-2 text-xs text-slate-600">Latest recorded project condition</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-500 text-white grid place-items-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.25 2.25a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="rounded-[24px] border border-amber-200 bg-amber-50 shadow-sm p-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-[11px] uppercase tracking-[0.18em] text-amber-700 font-extrabold">Posted At</p>
              <p class="mt-3 text-base font-black text-slate-900 leading-snug">
                {{ optional($project->created_at)->format('M d, Y') ?? 'N/A' }}
              </p>
              <p class="mt-2 text-xs text-slate-600">Date this project was added</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-500 text-white grid place-items-center shadow-sm">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      {{-- Status Control --}}
      <div class="overflow-hidden rounded-[28px] border border-rose-200 bg-white shadow-sm">
        <div class="px-5 md:px-6 py-5 bg-gradient-to-r from-rose-100 via-pink-100 to-red-100 border-b border-rose-200">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <p class="text-[10px] uppercase tracking-[0.18em] text-rose-700 font-extrabold">Control Panel</p>
              <h4 class="mt-1 text-lg font-black text-slate-900">Update Status</h4>
              <p class="mt-1 max-w-md text-xs font-medium leading-5 text-slate-700">Modify the project status directly from this modal</p>
            </div>

            <button type="button"
                    @click="edit = !edit"
                    class="inline-flex items-center justify-center gap-2 self-start sm:self-auto px-4 py-2.5 rounded-2xl bg-pink-500 text-white text-sm font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-200/80">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m-6 8h12M7 19h10a2 2 0 002-2V9.828a2 2 0 00-.586-1.414l-2.828-2.828A2 2 0 0014.172 5H7a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              <span x-show="!edit">Edit Status</span>
              <span x-show="edit" style="display:none;">Hide Form</span>
            </button>
          </div>
        </div>

        <div class="p-5 md:p-6">
          <div x-show="edit" x-transition style="display:none;">
            <form method="POST" action="{{ route('projects.updateStatus', $project->id) }}" class="space-y-4">
              @csrf
              @method('PATCH')

              <div>
                <label class="block text-xs font-extrabold uppercase tracking-[0.15em] text-slate-600 mb-2">
                  Change Status
                </label>

                <select name="status"
                        class="w-full text-sm border border-slate-300 rounded-2xl px-4 py-3 bg-white text-slate-800 focus:ring-2 focus:ring-violet-500/30 focus:border-violet-400 outline-none shadow-sm"
                        required>
                  <option value="Pending"   @selected(($project->status ?? '') === 'Pending')>Pending</option>
                  <option value="Ongoing"   @selected(($project->status ?? '') === 'Ongoing')>Ongoing</option>
                  <option value="Completed" @selected(($project->status ?? '') === 'Completed')>Completed</option>
                  <option value="Cancelled" @selected(($project->status ?? '') === 'Cancelled')>Cancelled</option>
                </select>
              </div>

              <div class="flex items-center justify-end gap-2">
                <button type="button"
                        @click="edit=false"
                        class="px-4 py-3 rounded-2xl border border-rose-200 bg-red-500 text-sm font-bold text-rose-700 hover:bg-rose-100 transition shadow-sm">
                  Cancel
                </button>

                <button type="submit"
                        class="px-5 py-3 rounded-2xl bg-green-600 text-black text-sm font-bold hover:from-emerald-600 hover:to-green-700 transition shadow-lg">
                  Save Changes
                </button>
              </div>
            </form>
          </div>

          <div x-show="!edit" x-transition class="text-sm text-slate-600">
            Click <span class="font-bold text-violet-700">Edit Status</span> to change the current project state.
          </div>
        </div>
      </div>
    </div>

    {{-- Footer --}}
    <div class="relative z-10 px-6 md:px-7 py-4 border-t border-slate-200 bg-slate-50 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
      <a href="{{ route('projects.show', $project->id ?? 0) }}"
         class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-green-600 text-blacktext-sm font-bold hover:opacity-90 transition shadow-lg">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0A9 9 0 113 12a9 9 0 0118 0z"/>
        </svg>
        Full Page
      </a>

      <button @click="open=false; edit=false"
              class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-red-600 via-red-500 to-rose-500 text-white text-sm font-bold hover:from-red-700 hover:via-red-600 hover:to-rose-600 transition shadow-lg shadow-red-200/70">
        Close
      </button>
    </div>
  </div>
</div>
            </td>
          </tr>

        @empty
          <tr>
            <td colspan="5" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center text-slate-500">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 grid place-items-center mb-3 shadow-inner">
                  <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17v-6a2 2 0 012-2h6M9 7h6a2 2 0 012 2v6m-8 2h8a2 2 0 002-2V9a2 2 0 00-2-2H9a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                  </svg>
                </div>
                <p class="font-bold text-slate-700">No recent projects found</p>
                <p class="text-xs mt-1">Company project records will appear here once available.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="px-6 py-4 border-t border-slate-200/70 bg-white/70">
      {{ $recentProjects->links() }}
    </div>
  </div>
</div>

  </div>
</div>

{{-- Alpine Counter --}}
<script>
  function statCounter(target) {
    return {
      target: target || 0,
      display: 0,
      start() {
        const end = this.target;
        const duration = 900;
        const startTime = performance.now();
        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

        const step = (now) => {
          const p = Math.min((now - startTime) / duration, 1);
          this.display = Math.floor(end * easeOutCubic(p));
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      }
    }
  }

  function calendarClock() {
    return {
      now: new Date(),
      currentMonth: new Date().getMonth(),
      currentYear: new Date().getFullYear(),
      time: '',
      dateLabel: '',
      monthYear: '',
      days: [],
      weekDays: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
      timer: null,

      init() {
        this.updateClock();
        this.buildCalendar();

        this.timer = setInterval(() => {
          this.now = new Date();
          this.updateClock();
        }, 1000);
      },

      updateClock() {
        const now = new Date();

        this.time = now.toLocaleTimeString([], {
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit'
        });

        this.dateLabel = now.toLocaleDateString([], {
          weekday: 'long',
          month: 'long',
          day: 'numeric',
          year: 'numeric'
        });
      },

      buildCalendar() {
        const firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
        const lastDate = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();

        this.monthYear = new Date(this.currentYear, this.currentMonth).toLocaleDateString([], {
          month: 'long',
          year: 'numeric'
        });

        let tempDays = [];

        for (let i = 0; i < firstDay; i++) {
          tempDays.push(null);
        }

        for (let d = 1; d <= lastDate; d++) {
          tempDays.push(d);
        }

        while (tempDays.length % 7 !== 0) {
          tempDays.push(null);
        }

        this.days = tempDays;
      },

      prevMonth() {
        if (this.currentMonth === 0) {
          this.currentMonth = 11;
          this.currentYear--;
        } else {
          this.currentMonth--;
        }
        this.buildCalendar();
      },

      nextMonth() {
        if (this.currentMonth === 11) {
          this.currentMonth = 0;
          this.currentYear++;
        } else {
          this.currentMonth++;
        }
        this.buildCalendar();
      },

      isToday(day) {
        if (!day) return false;

        const now = new Date();

        return day === now.getDate()
          && this.currentMonth === now.getMonth()
          && this.currentYear === now.getFullYear();
      }
    }
  }
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainCanvas = document.getElementById('ultraPremiumProjectChart');
    const donutCanvas = document.getElementById('statusDonutChart');

    const labels = {!! json_encode($monthlyLabels ?? ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']) !!};
    const completedData = {!! json_encode($completedMonthly ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};
    const ongoingData = {!! json_encode($ongoingMonthly ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};
    const pendingData = {!! json_encode($pendingMonthly ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};
    const cancelledData = {!! json_encode($cancelledMonthly ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};

    const donutValues = [
        {{ (int)($statusBreakdown['Completed'] ?? 0) }},
        {{ (int)($statusBreakdown['Ongoing'] ?? 0) }},
        {{ (int)($statusBreakdown['Pending'] ?? 0) }},
        {{ (int)($statusBreakdown['Cancelled'] ?? 0) }}
    ];

    const totalMonthly = labels.map((_, i) =>
        (completedData[i] || 0) +
        (ongoingData[i] || 0) +
        (pendingData[i] || 0) +
        (cancelledData[i] || 0)
    );

    if (mainCanvas) {
        const ctx = mainCanvas.getContext('2d');

        const completedGradient = ctx.createLinearGradient(0, 0, 0, 420);
        completedGradient.addColorStop(0, 'rgba(16,185,129,0.98)');
        completedGradient.addColorStop(1, 'rgba(16,185,129,0.18)');

        const ongoingGradient = ctx.createLinearGradient(0, 0, 0, 420);
        ongoingGradient.addColorStop(0, 'rgba(59,130,246,0.98)');
        ongoingGradient.addColorStop(1, 'rgba(59,130,246,0.18)');

        const pendingGradient = ctx.createLinearGradient(0, 0, 0, 420);
        pendingGradient.addColorStop(0, 'rgba(245,158,11,0.98)');
        pendingGradient.addColorStop(1, 'rgba(245,158,11,0.18)');

        const cancelledGradient = ctx.createLinearGradient(0, 0, 0, 420);
        cancelledGradient.addColorStop(0, 'rgba(244,63,94,0.98)');
        cancelledGradient.addColorStop(1, 'rgba(244,63,94,0.18)');

        const chartGlowPlugin = {
            id: 'chartGlowPlugin',
            beforeDatasetDraw(chart, args) {
                const context = chart.ctx;
                context.save();

                if (args.index === 0) { context.shadowColor = 'rgba(16,185,129,0.25)'; context.shadowBlur = 18; }
                if (args.index === 1) { context.shadowColor = 'rgba(59,130,246,0.25)'; context.shadowBlur = 18; }
                if (args.index === 2) { context.shadowColor = 'rgba(245,158,11,0.25)'; context.shadowBlur = 18; }
                if (args.index === 3) { context.shadowColor = 'rgba(244,63,94,0.25)'; context.shadowBlur = 18; }
                if (args.index === 4) { context.shadowColor = 'rgba(15,23,42,0.18)'; context.shadowBlur = 16; }
            },
            afterDatasetDraw(chart) {
                chart.ctx.restore();
            }
        };

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Completed',
                        data: completedData,
                        backgroundColor: completedGradient,
                        borderRadius: 16,
                        borderSkipped: false,
                        barThickness: 14
                    },
                    {
                        type: 'bar',
                        label: 'Ongoing',
                        data: ongoingData,
                        backgroundColor: ongoingGradient,
                        borderRadius: 16,
                        borderSkipped: false,
                        barThickness: 14
                    },
                    {
                        type: 'bar',
                        label: 'Pending',
                        data: pendingData,
                        backgroundColor: pendingGradient,
                        borderRadius: 16,
                        borderSkipped: false,
                        barThickness: 14
                    },
                    {
                        type: 'bar',
                        label: 'Cancelled',
                        data: cancelledData,
                        backgroundColor: cancelledGradient,
                        borderRadius: 16,
                        borderSkipped: false,
                        barThickness: 14
                    },
                    {
                        type: 'line',
                        label: 'Monthly Total',
                        data: totalMonthly,
                        borderColor: '#0f172a',
                        borderWidth: 4,
                        tension: 0.42,
                        fill: false,
                        pointRadius: 4.5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0f172a',
                        pointBorderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                animation: {
                    duration: 1800,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15,23,42,0.96)',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 14,
                        cornerRadius: 18,
                        borderColor: 'rgba(255,255,255,0.08)',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 12, weight: '700' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grace: '15%',
                        grid: {
                            color: 'rgba(148,163,184,0.10)',
                            drawBorder: false
                        },
                        ticks: {
                            stepSize: 1,
                            color: '#94a3b8',
                            font: { size: 11, weight: '700' }
                        }
                    }
                }
            },
            plugins: [chartGlowPlugin]
        });
    }

    if (donutCanvas) {
        const dtx = donutCanvas.getContext('2d');
        const total = donutValues.reduce((a, b) => a + b, 0);

        new Chart(dtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Ongoing', 'Pending', 'Cancelled'],
                datasets: [{
                    data: donutValues,
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#f43f5e'],
                    borderColor: '#ffffff',
                    borderWidth: 6,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15,23,42,0.96)',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 16,
                        callbacks: {
                            label: function(context) {
                                const value = context.raw || 0;
                                const percent = total > 0 ? Math.round((value / total) * 100) : 0;
                                return context.label + ': ' + value + ' (' + percent + '%)';
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 1600
                }
            },
            plugins: [{
                id: 'centerText',
                afterDraw(chart) {
                    const meta = chart.getDatasetMeta(0);
                    if (!meta.data.length) return;

                    const context = chart.ctx;
                    const x = meta.data[0].x;
                    const y = meta.data[0].y;

                    context.save();
                    context.textAlign = 'center';
                    context.textBaseline = 'middle';

                    context.fillStyle = '#64748b';
                    context.font = '700 12px sans-serif';
                    context.fillText('Tracked', x, y - 12);

                    context.fillStyle = '#0f172a';
                    context.font = '800 28px sans-serif';
                    context.fillText(total, x, y + 14);

                    context.restore();
                }
            }]
        });
    }
});
</script>

@endsection
