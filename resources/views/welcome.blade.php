{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RedLion – Construction Aggregates Trading Platform</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Inter'] },
          colors: { primary: '#dc2626', steel: '#0f172a' }
        }
      }
    }
  </script>

  <style>
    @keyframes ping {
      0% { transform: scale(0.5); opacity: 0.6; }
      100% { transform: scale(1.5); opacity: 0; }
    }
    .animate-ping { animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }
    [x-cloak] { display:none !important; }
    @keyframes pop {
      0% { transform: translateY(18px) scale(.98); opacity: 0; }
      100% { transform: translateY(0) scale(1); opacity: 1; }
    }
    .animate-pop { animation: pop .35s ease-out forwards; }
  </style>

  @include('layouts.header')
</head>

<body class="bg-slate-50 dark:bg-steel font-sans">

@include('layouts.loader')

<!-- ================= HERO (ALT STYLE - UPDATED CONTENT) ================= -->
<section class="relative min-h-screen overflow-hidden">
  <!-- Background Image -->
  <div class="absolute inset-0">
    <img src="{{ asset('images/red2.png') }}" class="w-full h-full object-cover" alt="RedLion Background">
    <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/25"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-transparent to-black/60"></div>
  </div>

  <!-- Accent Glows -->
  <div class="absolute -top-48 -left-48 w-[620px] h-[620px] rounded-full blur-[170px] opacity-45"
       style="background: radial-gradient(circle at 30% 30%, rgba(220,38,38,0.55), transparent 62%);"></div>
  <div class="absolute -bottom-56 -right-56 w-[700px] h-[700px] rounded-full blur-[190px] opacity-35"
       style="background: radial-gradient(circle at 60% 60%, rgba(15,23,42,0.55), transparent 60%);"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-28">
    <div class="grid lg:grid-cols-12 gap-10 items-center">

      <!-- LEFT CONTENT -->
      <div class="lg:col-span-7 text-white">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                    bg-white/10 border border-white/15 backdrop-blur-xl
                    text-[11px] font-semibold tracking-[0.22em] uppercase">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          Planning • Designing • Renovation • Contracting
        </div>

        <h1 class="mt-6 font-[Cinzel] font-bold leading-[1.04] tracking-[0.04em]
                   text-4xl sm:text-5xl lg:text-6xl">
          We Design.
          <span class="block text-red-500 drop-shadow-[0_12px_36px_rgba(220,38,38,0.32)]">
            We Build. We Transform.
          </span>
        </h1>

        <p class="mt-6 text-base sm:text-lg text-slate-200/90 max-w-xl leading-relaxed font-sans">
          From architectural planning and structural design to full-scale renovation
          and general contracting — we bring precision, durability, and excellence
          to every project we handle.
        </p>

        <div class="mt-9 flex flex-col sm:flex-row gap-3">
          <a href="{{ route('contact') }}"
             class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl
                    text-sm font-extrabold tracking-wider text-white
                    shadow-lg shadow-red-600/20 hover:shadow-red-600/30
                    transition transform hover:-translate-y-0.5"
             style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
            <i class="fa-solid fa-drafting-compass"></i>
            Start Your Project
          </a>

          <a href="#services"
             class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl
                    text-sm font-extrabold tracking-wider text-white
                    bg-white/10 border border-white/20 backdrop-blur-xl
                    hover:bg-white/15 transition">
            <i class="fa-solid fa-building"></i>
            View Services
          </a>
        </div>

        <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 gap-3 max-w-xl">
          <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xl p-4">
            <div class="text-[11px] text-white/70 font-semibold tracking-widest">ARCHITECTURAL</div>
            <div class="mt-1 text-sm font-extrabold">Smart Planning</div>
          </div>
          <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xl p-4">
            <div class="text-[11px] text-white/70 font-semibold tracking-widest">RENOVATION</div>
            <div class="mt-1 text-sm font-extrabold">Modern Upgrades</div>
          </div>
          <div class="rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xl p-4 col-span-2 sm:col-span-1">
            <div class="text-[11px] text-white/70 font-semibold tracking-widest">CONTRACTING</div>
            <div class="mt-1 text-sm font-extrabold">Reliable Execution</div>
          </div>
        </div>
      </div>

      <!-- RIGHT GLASS CARD -->
      <div class="lg:col-span-5">
        <div class="bg-white/10 border border-white/15 backdrop-blur-2xl rounded-3xl overflow-hidden shadow-2xl">
          <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center">
                <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}" class="w-9 h-9 rounded-xl" alt="Logo">
              </div>
              <div>
                <div class="text-white font-extrabold tracking-tight text-lg">RedLion</div>
                <div class="text-white/70 text-xs tracking-widest uppercase">
                  Construction & Design Services
                </div>
              </div>
            </div>
          </div>

          <div class="p-6 space-y-4 text-white">
            <div class="rounded-2xl bg-black/20 border border-white/10 p-4">
              <div class="text-xs text-white/70 font-semibold tracking-widest">OUR EXPERTISE</div>
              <div class="mt-2 grid grid-cols-2 gap-2 text-sm font-semibold">
                <div class="flex items-center gap-2"><span class="text-red-400">●</span> Project Planning</div>
                <div class="flex items-center gap-2"><span class="text-red-400">●</span> Structural Design</div>
                <div class="flex items-center gap-2"><span class="text-red-400">●</span> Interior Renovation</div>
                <div class="flex items-center gap-2"><span class="text-red-400">●</span> General Contracting</div>
              </div>
            </div>

            <div class="rounded-2xl bg-black/20 border border-white/10 p-4">
              <div class="text-xs text-white/70 font-semibold tracking-widest">WHY CHOOSE US</div>
              <ul class="mt-2 space-y-2 text-sm text-white/90">
                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-400 mt-0.5"></i> Experienced professionals</li>
                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-400 mt-0.5"></i> Quality workmanship</li>
                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-400 mt-0.5"></i> On-time project delivery</li>
              </ul>
            </div>

            <a href="{{ route('contact') }}"
               class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl
                      text-sm font-extrabold tracking-wider text-white transition
                      hover:-translate-y-0.5"
               style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
              <i class="fa-solid fa-envelope"></i>
              Send Inquiry
            </a>

            <div class="text-center text-xs text-white/60 tracking-widest">
              DESIGN • BUILD • PLAN • RENOVATE
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ================= FEATURED PROJECT SHOWCASE ================= -->
<script src="//unpkg.com/alpinejs" defer></script>

<section
    id="premium-projects"
    class="relative overflow-hidden bg-[linear-gradient(180deg,#f8fafc_0%,#ffffff_48%,#eef2f7_100%)] py-24 text-slate-950"
    x-data="projectsSlider()"
    x-init="init()"
>
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-white to-transparent"></div>
        <div class="absolute -left-40 top-24 h-[520px] w-[520px] rounded-full bg-red-600/10 blur-[150px]"></div>
        <div class="absolute -right-44 bottom-10 h-[560px] w-[560px] rounded-full bg-slate-900/10 blur-[160px]"></div>
        <div class="absolute inset-0 opacity-[0.09] bg-[linear-gradient(rgba(15,23,42,0.14)_1px,transparent_1px),linear-gradient(90deg,rgba(15,23,42,0.14)_1px,transparent_1px)] [background-size:42px_42px]"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-12 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <div class="inline-flex items-center gap-3 rounded-full border border-red-100 bg-white/85 px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.24em] text-red-700 shadow-sm backdrop-blur-xl">
                    <span class="h-2.5 w-2.5 rounded-full bg-red-600"></span>
                    Project Showcase
                </div>

                <h2 class="mt-5 max-w-3xl text-4xl font-black tracking-tight text-slate-950 md:text-6xl">
                    Built work, shown with the details that matter.
                </h2>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-slate-600 md:text-base">
                    Browse selected RedLion projects with quick access to status, location, client details, and construction timelines.
                </p>
            </div>

            <a href="{{ route('portfolio') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-extrabold text-white shadow-lg shadow-red-600/20 transition duration-300 hover:-translate-y-0.5 hover:bg-red-700 lg:col-span-4 lg:justify-self-end">
                <i class="fa-solid fa-layer-group"></i>
                Full Portfolio
            </a>
        </div>

        <div class="grid gap-5 lg:grid-cols-12" @mouseenter="stop()" @mouseleave="start()">
            <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_30px_90px_rgba(15,23,42,0.14)] lg:col-span-9">
                <div
                    class="flex transition-transform duration-700 ease-[cubic-bezier(.22,1,.36,1)]"
                    :style="`transform: translateX(-${active * 100}%);`"
                >
                    @forelse($projects as $project)
                        @php
                            $img = $project->image ? asset('storage/'.$project->image) : asset('images/placeholder.png');
                            $name = $project->name ?? 'Untitled Project';
                            $owner = $project->owner_name ?? '';
                            $location = $project->location ?? '';
                            $desc = $project->description ?? '';
                            $category = $project->category ?? '';
                            $status = $project->status ?? '-';
                            $started = $project->date_started ? \Carbon\Carbon::parse($project->date_started)->format('M d, Y') : null;
                            $completed = $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('M d, Y') : null;
                        @endphp

                        <div class="premium-slide min-w-full">
                            <div class="grid min-h-[620px] lg:grid-cols-12">
                                <div class="relative min-h-[360px] overflow-hidden bg-slate-950 lg:col-span-8">
                                    <button
                                        type="button"
                                        @click.stop="openImagePreview('{{ $img }}', @js($name))"
                                        class="group block h-full w-full text-left"
                                        aria-label="View full screen image of {{ $name }}"
                                    >
                                        <img
                                            src="{{ $img }}"
                                            alt="{{ $name }}"
                                            class="h-full min-h-[360px] w-full object-cover transition duration-700 group-hover:scale-105 lg:min-h-[620px]"
                                        >
                                    </button>

                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-black/35 via-transparent to-transparent"></div>

                                    <div class="pointer-events-none absolute left-5 top-5 flex items-center gap-2">
                                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/35 px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-white backdrop-blur-xl">
                                            <span x-text="String(active + 1).padStart(2, '0')"></span>
                                            <span class="text-white/40">/</span>
                                            <span x-text="String(total).padStart(2, '0')"></span>
                                        </span>
                                    </div>

                                    <div class="pointer-events-none absolute right-5 top-5">
                                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/35 px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-white backdrop-blur-xl">
                                            <i class="fa-solid fa-expand"></i>
                                            Click to expand
                                        </span>
                                    </div>

                                    @if($category)
                                        <div class="pointer-events-none absolute bottom-6 left-6 right-6">
                                            <span class="inline-flex rounded-full bg-red-600 px-4 py-2 text-xs font-extrabold uppercase tracking-widest text-white shadow-lg shadow-red-950/20">
                                                {{ $category }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="relative flex bg-white lg:col-span-4">
                                    <div class="absolute inset-y-0 left-0 hidden w-px bg-slate-200 lg:block"></div>
                                    <div class="flex h-full w-full flex-col justify-between p-6 md:p-8 lg:p-10">
                                        <div>
                                            <p class="text-[11px] font-extrabold uppercase tracking-[0.24em] text-red-600">
                                                Featured Work
                                            </p>

                                            <h3 class="mt-4 text-3xl font-black leading-tight text-slate-950 md:text-4xl">
                                                {{ $name }}
                                            </h3>

                                            @if($owner)
                                                <p class="mt-3 text-base font-bold text-slate-700">
                                                    {{ $owner }}
                                                </p>
                                            @endif

                                            @if($location)
                                                <p class="mt-3 flex items-start gap-2 text-sm font-medium text-slate-500">
                                                    <i class="fa-solid fa-location-dot mt-0.5 text-red-600"></i>
                                                    {{ $location }}
                                                </p>
                                            @endif

                                            <div class="mt-7 grid gap-3">
                                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                                    <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Status</p>
                                                    <p class="mt-2 text-sm font-black text-slate-950">{{ $status }}</p>
                                                </div>

                                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                                                    @if($started)
                                                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                                            <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Started</p>
                                                            <p class="mt-2 text-sm font-black text-slate-950">{{ $started }}</p>
                                                        </div>
                                                    @endif

                                                    @if($completed)
                                                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                                            <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Completed</p>
                                                            <p class="mt-2 text-sm font-black text-slate-950">{{ $completed }}</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($desc)
                                                <div class="mt-6 border-l-4 border-red-600 pl-4">
                                                    <p class="text-sm leading-relaxed text-slate-600">
                                                        {{ \Illuminate\Support\Str::limit($desc, 180) }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="mt-8 space-y-5">
                                            <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
                                                <button
                                                    type="button"
                                                    @click='openModal(@js([
                                                        'image' => $img,
                                                        'title' => $name,
                                                        'client' => $owner,
                                                        'location' => $location,
                                                        'desc' => $desc,
                                                        'category' => $category,
                                                        'status' => $status,
                                                        'started' => $started ?? '',
                                                        'completed' => $completed ?? '',
                                                    ]))'
                                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-extrabold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-red-700"
                                                >
                                                    <i class="fa-solid fa-up-right-from-square"></i>
                                                    View Details
                                                </button>

                                                <a href="{{ route('portfolio') }}"
                                                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-950 transition duration-300 hover:border-red-200 hover:text-red-700">
                                                    <i class="fa-solid fa-images"></i>
                                                    Portfolio
                                                </a>
                                            </div>

                                            <div x-show="total > 1">
                                                <div class="mb-3 flex items-center justify-between text-[11px] font-bold uppercase tracking-widest text-slate-500">
                                                    <span>Progress</span>
                                                    <span><span x-text="active + 1"></span>/<span x-text="total"></span></span>
                                                </div>

                                                <div class="h-1.5 overflow-hidden rounded-full bg-slate-200">
                                                    <div
                                                        class="h-full rounded-full bg-red-600 transition-all duration-700"
                                                        :style="`width: ${total ? ((active + 1) / total) * 100 : 0}%;`"
                                                    ></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="premium-slide min-w-full">
                            <div class="flex min-h-[520px] items-center justify-center p-8 text-center">
                                <div class="max-w-md rounded-3xl border border-slate-200 bg-slate-50 px-8 py-14">
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                                        <i class="fa-solid fa-hard-hat text-2xl"></i>
                                    </div>
                                    <p class="mt-5 text-2xl font-black text-slate-950">No projects yet</p>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Add project images to show this featured project showcase.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="absolute bottom-5 right-5 z-20 hidden items-center gap-2 md:flex" x-show="total > 1">
                    <button
                        type="button"
                        @click="prev()"
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-white/25 bg-black/35 text-white backdrop-blur-xl transition hover:bg-red-600"
                        aria-label="Previous project"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                    <button
                        type="button"
                        @click="next()"
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-white/25 bg-black/35 text-white backdrop-blur-xl transition hover:bg-red-600"
                        aria-label="Next project"
                    >
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-[0_24px_70px_rgba(15,23,42,0.10)] lg:col-span-3">
                <div class="mb-4 flex items-center justify-between px-1">
                    <p class="text-[11px] font-black uppercase tracking-[0.22em] text-slate-500">Project List</p>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700" x-text="total"></span>
                </div>

                <div class="grid max-h-[560px] gap-3 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-1">
                    @forelse($projects as $project)
                        @php
                            $thumb = $project->image ? asset('storage/'.$project->image) : asset('images/placeholder.png');
                            $thumbName = $project->name ?? 'Untitled Project';
                            $thumbStatus = $project->status ?? '-';
                            $thumbLocation = $project->location ?? '';
                        @endphp

                        <button
                            type="button"
                            @click="go({{ $loop->index }})"
                            class="group grid grid-cols-[82px_1fr] gap-3 rounded-2xl border p-2 text-left transition duration-300"
                            :class="active === {{ $loop->index }} ? 'border-red-200 bg-red-50 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'"
                        >
                            <img src="{{ $thumb }}" alt="{{ $thumbName }}" class="h-20 w-full rounded-xl object-cover">

                            <span class="min-w-0 self-center">
                                <span class="block truncate text-sm font-black text-slate-950">{{ $thumbName }}</span>
                                <span class="mt-1 block truncate text-xs font-bold text-red-600">{{ $thumbStatus }}</span>
                                @if($thumbLocation)
                                    <span class="mt-1 block truncate text-xs text-slate-500">{{ $thumbLocation }}</span>
                                @endif
                            </span>
                        </button>
                    @empty
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-500">
                            Waiting for project entries.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        @click.self="closeModal()"
    >
        <div class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm"></div>

        <div
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative max-h-[92vh] w-full max-w-6xl overflow-hidden rounded-3xl bg-white shadow-[0_35px_100px_rgba(0,0,0,0.35)]"
        >
            <button
                type="button"
                @click="closeModal()"
                class="absolute right-4 top-4 z-20 flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-slate-950 shadow-lg transition hover:bg-red-600 hover:text-white"
                aria-label="Close project details"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="grid lg:grid-cols-12">
                <div class="relative bg-slate-950 lg:col-span-7">
                    <img :src="modal.image" class="h-[300px] w-full object-cover md:h-[620px]" alt="Project Image">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                </div>

                <div class="max-h-[620px] overflow-y-auto p-7 md:p-10 lg:col-span-5">
                    <template x-if="modal.category">
                        <span class="inline-flex rounded-full bg-red-600 px-4 py-2 text-[11px] font-black uppercase tracking-[0.22em] text-white" x-text="modal.category"></span>
                    </template>

                    <h3 class="mt-5 text-3xl font-black leading-tight text-slate-950 md:text-4xl" x-text="modal.title"></h3>

                    <template x-if="modal.client">
                        <p class="mt-3 text-base font-bold text-slate-700" x-text="modal.client"></p>
                    </template>

                    <template x-if="modal.location">
                        <p class="mt-3 flex items-start gap-2 text-sm font-medium text-slate-500">
                            <i class="fa-solid fa-location-dot mt-0.5 text-red-600"></i>
                            <span x-text="modal.location"></span>
                        </p>
                    </template>

                    <div class="mt-7 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                        <template x-if="modal.status">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Status</p>
                                <p class="mt-2 text-sm font-black text-slate-950" x-text="modal.status"></p>
                            </div>
                        </template>

                        <template x-if="modal.started">
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Started</p>
                                <p class="mt-2 text-sm font-black text-slate-950" x-text="modal.started"></p>
                            </div>
                        </template>

                        <template x-if="modal.completed">
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Completed</p>
                                <p class="mt-2 text-sm font-black text-slate-950" x-text="modal.completed"></p>
                            </div>
                        </template>
                    </div>

                    <div class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm leading-relaxed text-slate-600" x-text="modal.desc"></p>
                    </div>

                    <a href="{{ route('portfolio') }}"
                       class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-extrabold text-white transition hover:bg-red-700">
                        <i class="fa-solid fa-layer-group"></i>
                        Open Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div
        x-show="imagePreviewOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-[999] flex items-center justify-center bg-slate-950"
        @click.self="closeImagePreview()"
    >
        <button
            type="button"
            @click="closeImagePreview()"
            class="absolute right-4 top-4 z-20 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur transition hover:bg-red-600"
            aria-label="Close full screen image"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative flex h-screen w-screen items-center justify-center"
        >
            <img
                :src="imagePreview.image"
                :alt="imagePreview.title || 'Project showcase image'"
                class="h-screen w-screen object-contain"
            >

            <template x-if="imagePreview.title">
                <div class="pointer-events-none absolute inset-x-4 bottom-4 rounded-2xl border border-white/10 bg-black/45 px-5 py-4 text-white backdrop-blur-xl md:inset-x-8 md:bottom-8 lg:max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-white/70">Project Showcase</p>
                    <p class="mt-2 text-lg font-extrabold md:text-2xl" x-text="imagePreview.title"></p>
                </div>
            </template>
        </div>
    </div>

    <script>
        function projectsSlider() {
            return {
                active: 0,
                total: 0,
                timer: null,
                interval: 3500,
                modalOpen: false,
                imagePreviewOpen: false,
                modal: {
                    image: '',
                    title: '',
                    client: '',
                    location: '',
                    desc: '',
                    category: '',
                    status: '',
                    started: '',
                    completed: ''
                },
                imagePreview: {
                    image: '',
                    title: ''
                },

                init() {
                    this.total = this.$el.querySelectorAll('.premium-slide').length;
                    this.start();

                    window.addEventListener('keydown', (e) => {
                        if (this.imagePreviewOpen && e.key === 'Escape') this.closeImagePreview();
                        if (this.modalOpen && e.key === 'Escape') this.closeModal();
                        if (!this.modalOpen && !this.imagePreviewOpen && e.key === 'ArrowRight') this.next();
                        if (!this.modalOpen && !this.imagePreviewOpen && e.key === 'ArrowLeft') this.prev();
                    });
                },

                start() {
                    this.stop();
                    if (this.total <= 1) return;

                    this.timer = setInterval(() => {
                        if (!this.modalOpen) this.next();
                    }, this.interval);
                },

                stop() {
                    if (this.timer) clearInterval(this.timer);
                    this.timer = null;
                },

                next() {
                    if (!this.total) return;
                    this.active = (this.active + 1) % this.total;
                },

                prev() {
                    if (!this.total) return;
                    this.active = (this.active - 1 + this.total) % this.total;
                },

                go(i) {
                    this.active = i;
                },

                openModal(data) {
                    this.modal = data;
                    this.modalOpen = true;
                    document.body.classList.add('overflow-hidden');
                    this.stop();
                },

                closeModal() {
                    this.modalOpen = false;
                    if (!this.imagePreviewOpen) {
                        document.body.classList.remove('overflow-hidden');
                    }
                    this.start();
                },

                openImagePreview(image, title = '') {
                    this.imagePreview = {
                        image,
                        title
                    };
                    this.imagePreviewOpen = true;
                    document.body.classList.add('overflow-hidden');
                    this.stop();
                },

                closeImagePreview() {
                    this.imagePreviewOpen = false;
                    if (!this.modalOpen) {
                        document.body.classList.remove('overflow-hidden');
                        this.start();
                    }
                }
            }
        }
    </script>
</section>


<!-- ================= OTHER COMPLETED PROJECTS • UPGRADED PREMIUM EFFECTS ================= -->
<script src="//unpkg.com/alpinejs" defer></script>

<section
  id="other-completed-projects"
  class="relative overflow-hidden bg-[#eef3f6] py-16 text-slate-950"
  x-data="otherCompletedPager({{ $otherCompletedProjects->count() }}, 6)"
>
  <!-- BACKGROUND FX -->
  <div class="absolute inset-0 pointer-events-none">
    <img src="{{ asset('images/ss.png') }}"
         alt=""
         class="absolute -inset-10 h-[calc(100%+5rem)] w-[calc(100%+5rem)] scale-110 object-cover opacity-70 blur-[2px] saturate-125">
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(238,243,246,.94)_0%,rgba(238,243,246,.64)_28%,rgba(238,243,246,.50)_58%,rgba(238,243,246,.88)_100%)]"></div>
    <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(255,255,255,.92)_0%,rgba(255,255,255,.38)_38%,rgba(255,255,255,.88)_100%)]"></div>
    <div class="absolute left-1/2 top-[56%] h-[34rem] w-[72rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-white/34 blur-3xl"></div>
    <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-white/90 to-transparent"></div>
    <div class="absolute -top-28 right-[-10rem] h-80 w-[46rem] rotate-[-12deg] bg-sky-300/24 blur-2xl"></div>
    <div class="absolute bottom-[-12rem] right-[-14rem] h-[32rem] w-[32rem] rounded-full bg-amber-300/18 blur-[120px]"></div>
    <div class="absolute bottom-[-10rem] left-[-12rem] h-[28rem] w-[28rem] rounded-full bg-red-600/12 blur-[110px]"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="mb-4 overflow-hidden rounded-[1.25rem] border border-white/70 bg-white/82 shadow-[0_18px_54px_rgba(15,23,42,0.08)] backdrop-blur-xl">
      <div class="flex flex-col lg:flex-row">
      <div class="relative flex-1 overflow-hidden p-4 md:p-5">
        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-red-600 via-amber-400 to-slate-950"></div>
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="absolute -bottom-20 right-10 h-48 w-72 rounded-full bg-sky-300/18 blur-3xl"></div>

        <div class="relative flex flex-col gap-3 md:flex-row md:items-start">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white shadow-[0_10px_22px_rgba(15,23,42,0.08)]">
            <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}" class="h-8 w-8 object-contain" alt="RedLion Logo">
          </div>

          <div class="max-w-3xl">
            <p class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em] text-red-700">
              <span class="h-2 w-2 rounded-full bg-red-600 shadow-[0_0_0_5px_rgba(220,38,38,.12)]"></span>
              RedLion Archive
            </p>

            <h2 class="mt-2 max-w-3xl text-2xl font-black leading-none tracking-tight text-slate-950 md:text-4xl">
              Other Completed <span class="text-red-700">Projects</span>
            </h2>

            <p class="mt-2 max-w-2xl text-xs leading-5 text-slate-600 md:text-sm">
              RedLion Construction is committed to quality workmanship, honest service, and dependable project support from planning to completion.
            </p>

            <div class="mt-3 flex flex-wrap gap-1.5">
              <span class="border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-slate-600">Completed</span>
              <span class="border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-red-700">Portfolio</span>
              <span class="border border-amber-200 bg-amber-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-amber-700">Archive</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Pager -->
      <div class="relative overflow-hidden border-t border-slate-200 bg-slate-950 p-4 text-white lg:w-[18rem] lg:border-l lg:border-t-0">
        <div class="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-red-600/25 blur-3xl"></div>
        <div class="relative">
          <p class="text-[11px] font-black uppercase tracking-[0.22em] text-slate-400">Archive Status</p>
          <div class="mt-1 flex items-end gap-3">
            <p class="text-3xl font-black leading-none text-white" x-text="total"></p>
            <p class="pb-1 text-sm font-bold text-slate-400">records</p>
          </div>

          <div class="mt-3 border border-white/10 bg-white/10 p-3">
            <div class="flex items-center justify-between gap-4">
              <span class="text-xs text-slate-400">Showing</span>
              <span class="text-sm font-black text-white" x-text="rangeText()"></span>
            </div>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
              <div class="h-full rounded-full bg-red-500 transition-all duration-300"
                   :style="`width: ${Math.min(100, (page / pages) * 100)}%`"></div>
            </div>
          </div>
        </div>

        <div class="relative mt-4 flex items-center gap-2">
          <button type="button"
            @click="prev()"
            :disabled="page === 1"
            class="group flex h-12 flex-1 items-center justify-center border border-white/10 bg-white/10 text-white transition hover:bg-white hover:text-slate-950 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-white/10 disabled:hover:text-white"
            aria-label="Previous page">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition group-hover:-translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>

          <button type="button"
            @click="next()"
            :disabled="page === pages"
            class="group flex h-12 flex-1 items-center justify-center border border-white/10 bg-red-600 text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-red-600"
            aria-label="Next page">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>

        <div class="mt-5 hidden items-center gap-2 md:flex">
          <template x-for="p in pages" :key="p">
            <button type="button"
              @click="go(p)"
              class="relative h-2.5 transition-all duration-300"
              :class="p === page
                ? 'w-9 bg-red-600'
                : 'w-2.5 bg-slate-300 hover:bg-slate-400'">
            </button>
          </template>
        </div>
      </div>
      </div>
    </div>

    <!-- GRID -->
    <div data-archive-scroll-row class="archive-carousel mx-auto flex max-w-7xl cursor-grab snap-x gap-6 overflow-x-auto active:cursor-grabbing [scrollbar-width:none]">
      @forelse($otherCompletedProjects as $project)
        @php
          $img = $project->image ? asset('storage/'.$project->image) : '';
          $name = $project->name ?? 'Untitled Project';
          $owner = $project->owner_name ?? '';
          $location = $project->location ?? '';
          $desc = $project->description ?? '';
          $category = $project->category ?? '';
          $started = $project->date_started ? \Carbon\Carbon::parse($project->date_started)->format('M d, Y') : '';
          $completed = $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('M d, Y') : '';
          $duration = '';
          if ($project->date_started && $project->date_completed) {
            $duration = \Carbon\Carbon::parse($project->date_started)
              ->diffInDays(\Carbon\Carbon::parse($project->date_completed)) . ' days';
          }
          $status = $project->status ?? '—';
          $short = \Illuminate\Support\Str::limit($desc, 120);
        @endphp

        <article
          data-archive-card
          data-archive-image="{{ e($img) }}"
          data-archive-title="{{ e($name) }}"
          data-archive-client="{{ e($owner) }}"
          data-archive-location="{{ e($location) }}"
          data-archive-desc="{{ e($desc) }}"
          data-archive-category="{{ e($category) }}"
          data-archive-status="{{ e($status) }}"
          data-archive-started="{{ e($started) }}"
          data-archive-completed="{{ e($completed) }}"
          data-archive-duration="{{ e($duration) }}"
          x-show="true"
          x-transition:enter="transition ease-out duration-500"
          x-transition:enter-start="opacity-0 translate-y-5 scale-[0.98]"
          x-transition:enter-end="opacity-100 translate-y-0 scale-100"
          x-transition:leave="transition ease-in duration-300"
          x-transition:leave-start="opacity-100 translate-y-0 scale-100"
          x-transition:leave-end="opacity-0 translate-y-4 scale-[0.98]"
          class="archive-card group relative isolate flex flex-none snap-center flex-col overflow-hidden border border-slate-200/90 bg-white shadow-[0_16px_50px_rgba(15,23,42,0.08)]"
        >
          <div class="absolute right-5 top-5 z-20 flex h-10 w-10 items-center justify-center rounded-2xl border border-white/20 bg-black/45 text-[10px] font-black text-white shadow-[0_10px_24px_rgba(15,23,42,0.18)] backdrop-blur transition duration-300 group-hover:scale-110 group-hover:bg-red-600">
            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
          </div>
          <!-- premium top line -->
          <div class="absolute inset-x-0 top-0 h-[4px] rounded-t-[1.75rem]"
               style="background: linear-gradient(90deg, rgba(220,38,38,1), rgba(251,191,36,.85), rgba(37,99,235,.75));"></div>

          <!-- animated shine -->
          <div class="absolute inset-0 overflow-hidden opacity-0 group-hover:opacity-100 transition duration-700 pointer-events-none">
            <div class="absolute -inset-y-10 -left-1/2 w-1/2 rotate-12 bg-gradient-to-r from-transparent via-white/45 to-transparent blur-xl translate-x-[-120%] group-hover:translate-x-[380%] transition duration-[1300ms]"></div>
          </div>

          <!-- hover aura -->
          <div class="absolute inset-0 overflow-hidden opacity-0 group-hover:opacity-100 transition duration-500 pointer-events-none
                      bg-[radial-gradient(circle_at_top_left,rgba(220,38,38,0.10),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(37,99,235,0.10),transparent_40%)]"></div>

          <!-- subtle ring -->
          <div class="absolute inset-[1px] rounded-[1.65rem] border border-white/60 pointer-events-none"></div>

          <div class="archive-card-media relative overflow-hidden bg-slate-950">
            @if($img)
              <img src="{{ $img }}" alt="{{ $name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            @else
              <div class="flex h-full w-full items-center justify-center bg-[linear-gradient(135deg,#111827,#1f2937)]">
                <div class="text-center">
                  <div class="mx-auto flex h-14 w-14 items-center justify-center border border-white/15 bg-white/10 text-white">
                    <i class="fa-solid fa-check-double text-2xl"></i>
                  </div>
                  <p class="mt-3 text-xs font-black uppercase tracking-[0.24em] text-white/65">Completed Record</p>
                </div>
              </div>
            @endif

            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>

            <div class="absolute bottom-4 left-4 right-4">
              <p class="text-[10px] font-black uppercase tracking-[0.24em] text-red-100/80">Project</p>
              <h3 class="mt-1 line-clamp-2 text-xl font-black leading-tight text-white">{{ $name }}</h3>
            </div>
          </div>

          <div class="archive-card-body relative flex flex-1 flex-col p-5 md:p-6">

          <!-- top row -->
          <div class="flex items-center justify-between gap-3 mb-5">
            <span class="inline-flex items-center gap-2 bg-emerald-500 px-3 py-1.5 text-xs font-black uppercase tracking-wide text-white">
              <span class="w-2 h-2 bg-white"></span>
              {{ $status }}
            </span>

            @if($completed)
              <span class="text-xs text-slate-500 flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-red-600"></i>
                {{ $completed }}
              </span>
            @endif
          </div>

          <!-- title -->
          <div class="relative">
            <p class="text-[11px] uppercase tracking-[0.28em] text-slate-500">Project</p>

            <h3 class="mt-2 text-xl font-black leading-tight text-slate-900 group-hover:text-red-700 transition-colors duration-300">
              {{ $name }}
            </h3>

            @if($owner)
              <p class="mt-1.5 text-sm text-slate-700 font-medium">{{ $owner }}</p>
            @endif

            @if($location)
              <p class="mt-3 text-sm text-slate-600 flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-red-600"></i>
                <span class="line-clamp-1">{{ $location }}</span>
              </p>
            @endif
          </div>

          <!-- chips -->
          <div class="relative mt-5 flex flex-wrap gap-2">
            @if($started)
              <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-slate-50/90 text-slate-700">
                Started: {{ $started }}
              </span>
            @endif

            @if($completed)
              <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-slate-50/90 text-slate-700">
                Completed: {{ $completed }}
              </span>
            @endif

            @if($duration)
              <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs border border-red-200 bg-red-50 text-red-700 font-bold shadow-sm">
                Duration: {{ $duration }}
              </span>
            @endif
          </div>

          <!-- desc -->
          @if($desc)
            <p class="relative mt-5 text-slate-600 text-sm leading-relaxed">
              {{ $short }}
            </p>
          @endif

          <!-- category -->
          @if($category)
            <div class="relative mt-5">
              <span class="inline-flex px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-white text-slate-700 shadow-sm">
                {{ $category }}
              </span>
            </div>
          @endif

          <!-- footer -->
          <div class="relative mt-6 pt-5 border-t border-slate-200/80 flex items-center justify-between gap-3">
            <button type="button"
              @click="openModal({
                image: '{{ e($img) }}',
                title: '{{ e($name) }}',
                client: '{{ e($owner) }}',
                location: '{{ e($location) }}',
                desc: '{{ e($desc) }}',
                category: '{{ e($category) }}',
                status: '{{ e($status) }}',
                started: '{{ e($started) }}',
                completed: '{{ e($completed) }}',
                duration: '{{ e($duration) }}'
              })"
              class="group/btn inline-flex items-center gap-2 px-5 py-3 text-xs font-black uppercase tracking-wide transition-all duration-300
                     bg-gradient-to-r from-red-600 via-red-700 to-red-800 text-white
                     hover:scale-[1.03] hover:shadow-[0_20px_60px_rgba(220,38,38,0.28)] active:scale-[0.99]">
              View Details
              <i class="fa-solid fa-arrow-up-right-from-square text-[11px] transition-transform duration-300 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5"></i>
            </button>

            <span class="text-xs font-black text-slate-400">
              #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
            </span>
          </div>
          </div>
        </article>

      @empty
        <div class="py-20 text-center">
          <div class="mx-auto max-w-md rounded-[28px] border border-white/70 bg-white/80 backdrop-blur-xl p-10 shadow-[0_15px_50px_rgba(2,6,23,0.08)]">
            <div class="mx-auto w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
              <i class="fa-solid fa-folder-open text-2xl text-slate-500"></i>
            </div>
            <p class="text-slate-900 font-black text-lg">No completed projects found</p>
            <p class="text-slate-500 text-sm mt-2">Nothing to display yet in this archive section.</p>
          </div>
        </div>
      @endforelse
    </div>

    <!-- mobile pager -->
    <div class="mt-10 flex items-center justify-center gap-3 md:hidden">
      <button type="button" @click="prev()" :disabled="page === 1"
        class="px-5 py-2.5 rounded-xl border border-white/70 bg-white/85 backdrop-blur-xl disabled:opacity-40 shadow-sm">
        Prev
      </button>

      <span class="text-xs text-slate-600 font-medium">
        <span x-text="page"></span> / <span x-text="pages"></span>
      </span>

      <button type="button" @click="next()" :disabled="page === pages"
        class="px-5 py-2.5 rounded-xl border border-white/70 bg-white/85 backdrop-blur-xl disabled:opacity-40 shadow-sm">
        Next
      </button>
    </div>
  </div>

  <!-- MODAL -->
  <div
    x-show="modalOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    @click.self="closeModal()"
    @keydown.escape.window="closeModal()"
  >
    <div class="absolute inset-0 bg-slate-950/70 backdrop-blur-md"></div>

    <div
      x-show="modalOpen"
      x-transition:enter="transition ease-out duration-400"
      x-transition:enter-start="opacity-0 translate-y-8 scale-[0.96]"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      x-transition:leave="transition ease-in duration-250"
      x-transition:leave-start="opacity-100 translate-y-0 scale-100"
      x-transition:leave-end="opacity-0 translate-y-6 scale-[0.98]"
      class="relative w-full max-w-5xl rounded-[32px] border border-white/15 bg-white overflow-hidden shadow-[0_30px_120px_rgba(0,0,0,0.45)]"
    >
      <button
        @click="closeModal()"
        class="absolute top-4 right-4 w-12 h-12 rounded-full bg-white/90 hover:bg-white border border-slate-200 text-slate-700 text-2xl flex items-center justify-center z-20 shadow-lg transition hover:rotate-90"
      >
        &times;
      </button>

      <!-- with image -->
      <template x-if="modal.image">
        <div class="relative bg-black w-full h-[48vh] md:h-[62vh] overflow-hidden">
          <img :src="modal.image" class="w-full h-full object-cover md:object-contain bg-black" alt="Project Image">
          <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>
        </div>
      </template>

      <!-- no image -->
      <template x-if="!modal.image">
        <div class="w-full h-[34vh] md:h-[40vh] flex items-center justify-center bg-[linear-gradient(135deg,#f8fafc_0%,#eef2f7_100%)]">
          <div class="text-center px-8">
            <div class="mx-auto w-20 h-20 rounded-[22px] border border-slate-200 bg-white flex items-center justify-center mb-4 shadow-md">
              <i class="fa-solid fa-image text-3xl text-slate-500"></i>
            </div>
            <p class="text-slate-900 font-black tracking-wide text-lg">No image uploaded</p>
            <p class="text-slate-600 text-sm mt-2">This project was posted as text-only.</p>
          </div>
        </div>
      </template>

      <div class="p-7 md:p-10 lg:p-12">
        <p class="text-xs uppercase tracking-[0.30em] text-slate-500">Project Details</p>
        <h3 class="mt-3 text-2xl md:text-4xl font-black text-slate-900 leading-tight" x-text="modal.title"></h3>

        <div class="mt-2 text-slate-700 text-sm md:text-base font-medium" x-text="modal.client"></div>

        <template x-if="modal.location">
          <div class="mt-3 text-slate-600 text-sm flex items-center gap-2">
            <i class="fa-solid fa-location-dot text-red-600"></i>
            <span x-text="modal.location"></span>
          </div>
        </template>

        <div class="mt-6 flex flex-wrap gap-2">
          <template x-if="modal.status">
            <span class="inline-flex px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-slate-50 text-slate-700">
              Status: <span class="ml-1 font-bold" x-text="modal.status"></span>
            </span>
          </template>

          <template x-if="modal.started">
            <span class="inline-flex px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-slate-50 text-slate-700">
              Started: <span class="ml-1 font-bold" x-text="modal.started"></span>
            </span>
          </template>

          <template x-if="modal.completed">
            <span class="inline-flex px-3 py-1.5 rounded-full text-xs border border-slate-200 bg-slate-50 text-slate-700">
              Completed: <span class="ml-1 font-bold" x-text="modal.completed"></span>
            </span>
          </template>

          <template x-if="modal.duration">
            <span class="inline-flex px-3 py-1.5 rounded-full text-xs border border-red-200 bg-red-50 text-red-700">
              Duration: <span class="ml-1 font-bold" x-text="modal.duration"></span>
            </span>
          </template>
        </div>

        <p class="mt-6 text-slate-700 leading-relaxed whitespace-pre-line text-sm md:text-base" x-text="modal.desc"></p>

        <template x-if="modal.category">
          <span class="inline-flex mt-6 px-3 py-1.5 rounded-full text-xs border border-red-200 bg-red-50 text-red-700 font-semibold"
            x-text="modal.category"></span>
        </template>
      </div>
    </div>
  </div>

  <script>
    function otherCompletedPager(total, perPage = 6) {
      return {
        total: total || 0,
        perPage: perPage,
        page: 1,

        modalOpen: false,
        modal: {
          image: '',
          title: '',
          client: '',
          location: '',
          desc: '',
          category: '',
          status: '',
          started: '',
          completed: '',
          duration: ''
        },

        get pages() {
          return Math.max(1, Math.ceil(this.total / this.perPage));
        },

        visible(i) {
          const start = (this.page - 1) * this.perPage;
          const end = start + this.perPage;
          return i >= start && i < end;
        },

        next() {
          if (this.page < this.pages) {
            this.page++;
            this.scrollToTop();
          }
        },

        prev() {
          if (this.page > 1) {
            this.page--;
            this.scrollToTop();
          }
        },

        go(p) {
          this.page = Math.min(this.pages, Math.max(1, p));
          this.scrollToTop();
        },

        rangeText() {
          if (!this.total) return '0–0';
          const start = (this.page - 1) * this.perPage + 1;
          const end = Math.min(this.total, start + this.perPage - 1);
          return `${start}–${end}`;
        },

        openModal(data) {
          data.image = (data.image || '').trim();
          this.modal = data;
          this.modalOpen = true;
          document.body.style.overflow = 'hidden';
        },

        closeModal() {
          this.modalOpen = false;
          document.body.style.overflow = '';
        },

        scrollToTop() {
          const el = document.getElementById('other-completed-projects');
          if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        }
      }
    }
  </script>
  <style>
    .archive-carousel {
      min-height: 37rem;
      align-items: center;
      padding: 1.5rem max(1.5rem, calc((100% - 25rem) / 2));
      scroll-padding-inline: max(1.5rem, calc((100% - 25rem) / 2));
    }

    .archive-carousel::-webkit-scrollbar {
      display: none;
    }

    .archive-card {
      width: 17rem;
      height: 24rem;
      border-radius: 1.25rem;
      opacity: .5;
      filter: saturate(.78);
      transform: scale(.94);
      cursor: pointer;
      transition:
        width .36s ease,
        height .36s ease,
        opacity .28s ease,
        filter .28s ease,
        transform .36s ease,
        border-radius .36s ease,
        border-color .28s ease,
        box-shadow .28s ease;
    }

    .archive-card.is-active {
      width: min(88vw, 25rem);
      height: 35rem;
      border-radius: 1.9rem;
      opacity: 1;
      filter: saturate(1);
      transform: scale(1);
      border-color: rgba(220, 38, 38, .35);
      box-shadow: 0 32px 90px rgba(220, 38, 38, .16), 0 18px 50px rgba(15, 23, 42, .12);
    }

    .archive-card-media {
      height: 100%;
      border-radius: inherit;
      transition: height .36s ease, border-radius .36s ease;
    }

    .archive-card.is-active .archive-card-media {
      height: 15rem;
      border-radius: 1.9rem 1.9rem 0 0;
    }

    .archive-card-body {
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      padding-top: 0 !important;
      padding-bottom: 0 !important;
      transition: max-height .36s ease, opacity .24s ease, padding .36s ease;
    }

    .archive-card.is-active .archive-card-body {
      max-height: 26rem;
      opacity: 1;
      padding-top: 1.25rem !important;
      padding-bottom: 1.25rem !important;
    }

    @media (min-width: 768px) {
      .archive-card.is-active .archive-card-body {
        padding: 1.5rem !important;
      }
    }
  </style>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const row = document.querySelector('[data-archive-scroll-row]');
      if (!row) return;

      const cards = Array.from(row.querySelectorAll('[data-archive-card]'));
      let speed = 0;
      let frame = null;
      let isDragging = false;
      let startX = 0;
      let startScrollLeft = 0;
      let activeFrame = null;
      let pointerStartX = 0;
      let pointerStartY = 0;
      let pointerStartCard = null;
      let manualActiveUntil = 0;

      const updateActiveCard = () => {
        if (Date.now() < manualActiveUntil) return;

        const rowRect = row.getBoundingClientRect();
        const rowCenter = rowRect.left + rowRect.width / 2;
        let closestCard = null;
        let closestDistance = Infinity;

        cards.forEach((card) => {
          const cardRect = card.getBoundingClientRect();
          const cardCenter = cardRect.left + cardRect.width / 2;
          const distance = Math.abs(rowCenter - cardCenter);

          if (distance < closestDistance) {
            closestDistance = distance;
            closestCard = card;
          }
        });

        cards.forEach((card) => card.classList.toggle('is-active', card === closestCard));
      };

      const scheduleActiveUpdate = () => {
        if (activeFrame) return;
        activeFrame = requestAnimationFrame(() => {
          updateActiveCard();
          activeFrame = null;
        });
      };

      const setActiveCard = (activeCard) => {
        cards.forEach((card) => card.classList.toggle('is-active', card === activeCard));
      };

      const activateCard = (card) => {
        manualActiveUntil = Date.now() + 520;
        setActiveCard(card);
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        setTimeout(updateActiveCard, 560);
      };

      const stop = () => {
        speed = 0;
        if (frame) {
          cancelAnimationFrame(frame);
          frame = null;
        }
      };

      const tick = () => {
        if (!speed) {
          frame = null;
          return;
        }

        row.scrollLeft += speed;
        scheduleActiveUpdate();
        frame = requestAnimationFrame(tick);
      };

      row.addEventListener('mousemove', (event) => {
        const rect = row.getBoundingClientRect();
        const edge = Math.min(180, rect.width * 0.22);
        const leftDistance = event.clientX - rect.left;
        const rightDistance = rect.right - event.clientX;

        if (leftDistance < edge) {
          speed = -Math.max(2, Math.round((1 - leftDistance / edge) * 16));
        } else if (rightDistance < edge) {
          speed = Math.max(2, Math.round((1 - rightDistance / edge) * 16));
        } else {
          speed = 0;
        }

        if (speed && !frame) frame = requestAnimationFrame(tick);
      });

      row.addEventListener('mouseleave', stop);
      row.addEventListener('wheel', stop, { passive: true });
      row.addEventListener('scroll', scheduleActiveUpdate, { passive: true });

      row.addEventListener('pointerdown', (event) => {
        isDragging = true;
        pointerStartX = event.clientX;
        pointerStartY = event.clientY;
        pointerStartCard = event.target.closest('[data-archive-card]');
        startX = event.clientX;
        startScrollLeft = row.scrollLeft;
        stop();
        row.setPointerCapture(event.pointerId);
      });

      row.addEventListener('pointermove', (event) => {
        if (!isDragging) return;
        event.preventDefault();
        row.scrollLeft = startScrollLeft - (event.clientX - startX);
        scheduleActiveUpdate();
      });

      row.addEventListener('pointerup', (event) => {
        const moved = Math.hypot(event.clientX - pointerStartX, event.clientY - pointerStartY);
        const isAction = event.target.closest('button, a');

        isDragging = false;
        if (row.hasPointerCapture(event.pointerId)) {
          row.releasePointerCapture(event.pointerId);
        }

        if (pointerStartCard && moved < 8 && !isAction) {
          activateCard(pointerStartCard);
        }

        pointerStartCard = null;
      });

      row.addEventListener('pointercancel', () => {
        isDragging = false;
      });

      cards.forEach((card) => {
        card.addEventListener('click', (event) => {
          if (event.target.closest('button, a')) return;

          activateCard(card);
        });
      });

      updateActiveCard();
      window.addEventListener('resize', scheduleActiveUpdate);
    });
  </script>
</section>


<!-- ================= PREMIUM SERVICES (NEW LAYOUT • LIGHT) ================= -->
<section id="services" class="relative py-24 overflow-hidden bg-[#111827] text-white">
  <div class="absolute inset-0">
    <img src="{{ asset('images/design.jpg') }}" alt="" class="h-full w-full object-cover opacity-20 blur-[1px] saturate-125">
    <div class="absolute inset-0 bg-[linear-gradient(90deg,#111827_0%,rgba(17,24,39,.94)_38%,rgba(17,24,39,.76)_100%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(220,38,38,.22),transparent_28rem)]"></div>
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-red-400/70 to-transparent"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid gap-6 lg:grid-cols-[.8fr_1.2fr] lg:items-stretch">
      <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-white/[0.07] p-7 shadow-[0_28px_90px_rgba(0,0,0,.28)] backdrop-blur-xl md:p-9">
        <div class="absolute -right-20 -top-20 h-56 w-56 rounded-full bg-red-600/20 blur-3xl"></div>
        <div class="relative">
        <p class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.28em] text-red-100/80">
          <span class="h-2.5 w-2.5 bg-red-500"></span>
          From Plan to Build
        </p>
        <h2 class="mt-5 text-4xl md:text-6xl font-black tracking-tight text-white leading-[1.05]">
          Our Project <span class="text-red-400">Services</span>
        </h2>
      </div>
      </div>

      <div class="rounded-[2rem] border border-white/10 bg-white/[0.07] p-7 shadow-[0_28px_90px_rgba(0,0,0,.28)] backdrop-blur-xl">
        <p class="text-slate-300 text-base md:text-lg leading-relaxed">
          Comprehensive construction services that combine creativity, precision, and reliability—delivered by experienced professionals from start to finish.
        </p>
        <div class="mt-6 grid sm:grid-cols-3 gap-4">
          <div class="border border-white/10 bg-white/10 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-widest">Focus</p>
            <p class="mt-1 font-black text-white">Quality</p>
          </div>
          <div class="border border-white/10 bg-white/10 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-widest">Priority</p>
            <p class="mt-1 font-black text-white">Safety</p>
          </div>
          <div class="border border-white/10 bg-white/10 p-4">
            <p class="text-xs text-slate-400 uppercase tracking-widest">Goal</p>
            <p class="mt-1 font-black text-white">On-time</p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-2">
      <div class="group relative rounded-[1.5rem] border border-white/10 bg-white/[0.075] backdrop-blur-xl p-7 shadow-[0_18px_54px_rgba(0,0,0,.18)] transition duration-500 hover:-translate-y-2 hover:border-red-300/45 hover:bg-white/[0.12] hover:shadow-[0_26px_74px_rgba(220,38,38,.16)]">
        <div class="absolute -inset-[1px] rounded-3xl bg-gradient-to-r from-red-500/20 via-transparent to-rose-500/20 opacity-0 group-hover:opacity-100 transition duration-700"></div>
        <div class="relative flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-lg">
            <i class="fas fa-pencil-ruler text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-black text-white">Design & Planning</h3>
            <p class="mt-2 text-slate-300 text-sm leading-relaxed">
              Creative architectural plans and structural layouts for flawless project execution.
            </p>
          </div>
        </div>
      </div>

      <div class="group relative rounded-[1.5rem] border border-white/10 bg-white/[0.075] backdrop-blur-xl p-7 shadow-[0_18px_54px_rgba(0,0,0,.18)] transition duration-500 hover:-translate-y-2 hover:border-red-300/45 hover:bg-white/[0.12] hover:shadow-[0_26px_74px_rgba(220,38,38,.16)]">
        <div class="absolute -inset-[1px] rounded-3xl bg-gradient-to-r from-red-500/20 via-transparent to-rose-500/20 opacity-0 group-hover:opacity-100 transition duration-700"></div>
        <div class="relative flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-red-700 flex items-center justify-center shadow-lg">
            <i class="fas fa-comments text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-black text-white">Consultation</h3>
            <p class="mt-2 text-slate-300 text-sm leading-relaxed">
              Expert advice on materials, workflow, and cost-efficient project strategies.
            </p>
          </div>
        </div>
      </div>

      <div class="group relative rounded-[1.5rem] border border-white/10 bg-white/[0.075] backdrop-blur-xl p-7 shadow-[0_18px_54px_rgba(0,0,0,.18)] transition duration-500 hover:-translate-y-2 hover:border-red-300/45 hover:bg-white/[0.12] hover:shadow-[0_26px_74px_rgba(220,38,38,.16)]">
        <div class="absolute -inset-[1px] rounded-3xl bg-gradient-to-r from-red-500/20 via-transparent to-rose-500/20 opacity-0 group-hover:opacity-100 transition duration-700"></div>
        <div class="relative flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-rose-700 flex items-center justify-center shadow-lg">
            <i class="fas fa-file-signature text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-black text-white">Building & Permits</h3>
            <p class="mt-2 text-slate-300 text-sm leading-relaxed">
              Smooth processing of building and occupancy permits to ensure legal compliance.
            </p>
          </div>
        </div>
      </div>

      <div class="group relative rounded-[1.5rem] border border-white/10 bg-white/[0.075] backdrop-blur-xl p-7 shadow-[0_18px_54px_rgba(0,0,0,.18)] transition duration-500 hover:-translate-y-2 hover:border-red-300/45 hover:bg-white/[0.12] hover:shadow-[0_26px_74px_rgba(220,38,38,.16)]">
        <div class="absolute -inset-[1px] rounded-3xl bg-gradient-to-r from-red-500/20 via-transparent to-rose-500/20 opacity-0 group-hover:opacity-100 transition duration-700"></div>
        <div class="relative flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-red-800 flex items-center justify-center shadow-lg">
            <i class="fas fa-tools text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-black text-white">Renovation</h3>
            <p class="mt-2 text-slate-300 text-sm leading-relaxed">
              Modernize and improve existing structures with precision craftsmanship.
            </p>
          </div>
        </div>
      </div>

      <div class="group relative rounded-[1.5rem] border border-white/10 bg-white/[0.075] backdrop-blur-xl p-7 shadow-[0_18px_54px_rgba(0,0,0,.18)] transition duration-500 hover:-translate-y-2 hover:border-red-300/45 hover:bg-white/[0.12] hover:shadow-[0_26px_74px_rgba(220,38,38,.16)] md:col-span-2">
        <div class="absolute -inset-[1px] rounded-3xl bg-gradient-to-r from-red-500/20 via-transparent to-rose-500/20 opacity-0 group-hover:opacity-100 transition duration-700"></div>
        <div class="relative flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-600 to-red-900 flex items-center justify-center shadow-lg">
            <i class="fas fa-building text-white text-2xl"></i>
          </div>
          <div>
            <h3 class="text-xl font-black text-white">New Construction</h3>
            <p class="mt-2 text-slate-300 text-sm leading-relaxed">
              Complete building projects from concept to delivery with excellence and safety.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@include('layouts.footer')

<script>
  function toggleMenu() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
  }
</script>

</body>
</html>
