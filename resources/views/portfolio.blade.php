{{-- resources/views/portfolio.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RedLion Portfolio</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: "#f05a28",
            brandDark: "#b83218",
            safety: "#f7b731",
            steel: "#1f2937",
            graphite: "#111827",
            aggregate: "#64748b",
            neutralBg: "#f3f4f1"
          },
          boxShadow: {
            soft: "0 18px 45px rgba(17,24,39,.10)",
            hard: "0 18px 0 rgba(17,24,39,.08)",
            glow: "0 0 0 5px rgba(240,90,40,.14)"
          }
        }
      }
    }
  </script>

  <style>
    html { scroll-behavior: smooth; }

    @keyframes ping {
      0% { transform: scale(0.5); opacity: 0.6; }
      100% { transform: scale(1.6); opacity: 0; }
    }
    .animate-ping { animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite; }

    @keyframes revealUp {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-22px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes counterIncrement {
      from { opacity: 0.45; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes ripple {
      0% { transform: scale(0); opacity: .45; }
      100% { transform: scale(3.5); opacity: 0; }
    }

    body {
      background:
        radial-gradient(circle at 15% 5%, rgba(240,90,40,.12), transparent 28rem),
        radial-gradient(circle at 85% 12%, rgba(31,41,55,.10), transparent 32rem),
        linear-gradient(180deg, #f7f7f3 0%, #eef0ea 100%);
    }

    .industrial-grid {
      background-image:
        linear-gradient(rgba(17,24,39,.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(17,24,39,.06) 1px, transparent 1px);
      background-size: 34px 34px;
      mask-image: linear-gradient(to bottom, rgba(0,0,0,.85), transparent 72%);
    }

    .hazard-strip {
      background: repeating-linear-gradient(
        135deg,
        rgba(247,183,49,.95) 0 12px,
        rgba(17,24,39,.95) 12px 24px
      );
    }

    .reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: opacity .55s ease, transform .55s ease;
    }
    .reveal.show {
      opacity: 1;
      transform: translateY(0);
      animation: revealUp .55s ease both;
    }

    .project-card {
      position: relative;
      transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
      will-change: transform;
    }
    .project-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 42px rgba(17,24,39,.16);
      border-color: rgba(240,90,40,.45);
    }

    .sheen { position: relative; overflow: hidden; }
    .sheen::after {
      content: "";
      position: absolute;
      inset: 0;
      transform: translateX(-120%) skewX(-14deg);
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.22), transparent);
      transition: transform .65s ease;
      pointer-events: none;
    }
    .project-card:hover .sheen::after { transform: translateX(120%) skewX(-14deg); }

    .stat-value {
      display: inline-block;
      font-weight: 900;
      font-size: 2rem;
      line-height: 2.25rem;
    }
    .stat-value.animate { animation: counterIncrement .45s ease-out; }

    .operations-board {
      background:
        linear-gradient(135deg, rgba(240,90,40,.18), transparent 34%),
        linear-gradient(160deg, rgba(247,183,49,.13), transparent 46%),
        #202938;
    }
    .operations-board::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
      background-size: 26px 26px;
      mask-image: linear-gradient(to bottom right, rgba(0,0,0,.9), transparent 82%);
    }
    .site-block {
      box-shadow: 0 18px 35px rgba(0,0,0,.22);
    }
    .status-pulse::before,
    .status-pulse::after {
      content: "";
      position: absolute;
      inset: -7px;
      border: 1px solid rgba(240,90,40,.35);
      animation: ping 1.9s ease-out infinite;
    }
    .status-pulse::after {
      animation-delay: .55s;
    }

    button, a.button-style {
      position: relative;
      overflow: hidden;
      transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease;
    }
    button:hover, a.button-style:hover { transform: translateY(-2px); }

    .ripple {
      position: absolute;
      border-radius: 999px;
      background: rgba(255,255,255,.55);
      pointer-events: none;
      animation: ripple .55s ease-out;
    }

    #modalOverlay {
      opacity: 0;
      transition: opacity .24s ease;
      backdrop-filter: blur(0);
    }
    #modalPanel {
      opacity: 0;
      transform: translateY(24px) scale(.98);
      transition: opacity .28s ease, transform .28s ease;
    }
    #modal.show #modalOverlay { opacity: 1; backdrop-filter: blur(5px); }
    #modal.show #modalPanel { opacity: 1; transform: translateY(0) scale(1); }

    #loader { transition: opacity .6s ease; }
    input:focus, select:focus { transform: translateY(-1px); }
    .badge-glow { transition: transform .2s ease, box-shadow .2s ease; }
    .badge-glow:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(17,24,39,.14); }
  </style>
</head>

<body class="bg-neutralBg font-sans text-slate-800">

  @include('layouts.loader')
  @include('layouts.header')

  <div class="pointer-events-none fixed inset-0 -z-10 industrial-grid"></div>

  @php
    $yearsCount    = isset($projectsByYear) ? $projectsByYear->count() : 0;
    $totalProjects = isset($projectsByYear) ? $projectsByYear->flatten()->count() : 0;

    $all = isset($projectsByYear) ? $projectsByYear->flatten() : collect();
    $countCompleted = $all->where('status', 'Completed')->count();
    $countOngoing   = $all->where('status', 'Ongoing')->count();
    $countPending   = $all->where('status', 'Pending')->count();
    $countCancelled = $all->where('status', 'Cancelled')->count();
  @endphp

  <section class="relative overflow-hidden reveal">
    <div class="relative bg-graphite text-white">
      <div class="absolute inset-0">
        <img src="{{ asset('images/aggresgates.png') }}" class="h-full w-full object-cover opacity-20" alt="Aggregates background">
        <div class="absolute inset-0 bg-gradient-to-r from-graphite via-graphite/92 to-graphite/70"></div>
        <div class="absolute inset-x-0 bottom-0 h-2 hazard-strip"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-6 py-16 md:py-24">
        <div class="grid md:grid-cols-12 gap-10 items-center">

          <div class="md:col-span-7">
            <div class="inline-flex items-center gap-3 border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[.22em] text-white/85">
              <span class="h-2.5 w-2.5 bg-safety"></span>
              Construction Aggregates Trading
            </div>

            <h1 class="mt-6 max-w-3xl text-4xl md:text-6xl font-black leading-[1.02]">
              RedLion Project Portfolio
            </h1>
            <p class="mt-5 max-w-2xl text-base md:text-lg leading-relaxed text-slate-200">
              A field-ready view of completed, ongoing, and scheduled works across supply, hauling, site preparation, and construction support.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
              <a href="#portfolio"
                 class="button-style inline-flex items-center justify-center bg-brand px-6 py-3 text-sm font-extrabold uppercase tracking-wide text-white shadow-soft hover:bg-brandDark">
                View Projects
              </a>
              <a href="contact"
                 class="button-style inline-flex items-center justify-center border border-white/30 px-6 py-3 text-sm font-extrabold uppercase tracking-wide text-white hover:bg-white/10">
                Request a Quote
              </a>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-4 max-w-3xl">
              <div class="border border-white/10 bg-white/[.07] p-4">
                <p class="text-xs uppercase tracking-widest text-slate-300">Years</p>
                <p class="mt-2 stat-value">{{ $yearsCount }}</p>
              </div>
              <div class="border border-white/10 bg-white/[.07] p-4">
                <p class="text-xs uppercase tracking-widest text-slate-300">Projects</p>
                <p class="mt-2 stat-value">{{ $totalProjects }}</p>
              </div>
              <div class="border border-white/10 bg-white/[.07] p-4">
                <p class="text-xs uppercase tracking-widest text-slate-300">Completed</p>
                <p class="mt-2 stat-value">{{ $countCompleted }}</p>
              </div>
              <div class="border border-white/10 bg-white/[.07] p-4">
                <p class="text-xs uppercase tracking-widest text-slate-300">Ongoing</p>
                <p class="mt-2 stat-value">{{ $countOngoing }}</p>
              </div>
            </div>
          </div>

          <div class="md:col-span-5">
            <div class="border border-white/15 bg-white/[.08] p-3 shadow-soft backdrop-blur">
              <div class="operations-board relative min-h-[22rem] overflow-hidden p-5 md:min-h-[26rem] md:p-7">
                <div class="absolute right-0 top-0 h-20 w-44 hazard-strip opacity-90"></div>
                <div class="absolute bottom-0 left-0 h-3 w-full bg-white/10"></div>
                <div class="absolute bottom-8 left-8 right-8 h-px bg-white/15"></div>
                <div class="absolute bottom-8 left-12 h-28 w-px bg-white/10"></div>
                <div class="absolute bottom-8 left-[34%] h-40 w-px bg-white/10"></div>
                <div class="absolute bottom-8 left-[62%] h-24 w-px bg-white/10"></div>

                <div class="relative z-10 flex h-full min-h-[19.5rem] flex-col justify-between">
                  <div class="flex items-start justify-between gap-4">
                    <div>
                      <p class="text-xs font-bold uppercase tracking-[.28em] text-safety">RedLion Yard</p>
                      <p class="mt-2 max-w-xs text-2xl font-black leading-tight text-white md:text-3xl">Portfolio Operations</p>
                    </div>
                    <div class="border border-white/15 bg-white/10 px-3 py-2 text-right backdrop-blur">
                      <p class="text-[10px] font-bold uppercase tracking-widest text-slate-300">Live Index</p>
                      <p class="text-xl font-black text-white">{{ $totalProjects }}</p>
                    </div>
                  </div>

                  <div class="grid items-end gap-4 md:grid-cols-[1fr_.78fr]">
                    <div class="relative h-40">
                      <div class="site-block absolute bottom-0 left-0 h-20 w-[34%] border border-white/15 bg-white/[.12]"></div>
                      <div class="site-block absolute bottom-0 left-[23%] h-32 w-[30%] border border-white/15 bg-white/[.18]"></div>
                      <div class="site-block absolute bottom-0 left-[48%] h-24 w-[28%] border border-white/15 bg-white/[.11]"></div>
                      <div class="absolute bottom-[4.2rem] left-[10%] h-2 w-[58%] -rotate-12 bg-safety shadow-lg shadow-black/30"></div>
                      <div class="absolute bottom-[6.2rem] left-[56%] h-3 w-3 bg-brand"></div>
                      <div class="absolute bottom-[9.5rem] left-[36%] h-3 w-3 bg-brand"></div>
                      <div class="absolute bottom-3 left-[7%] h-2 w-[25%] bg-white/20"></div>
                      <div class="absolute bottom-3 left-[39%] h-2 w-[29%] bg-white/20"></div>
                      <div class="absolute bottom-3 left-[74%] h-2 w-[16%] bg-white/20"></div>
                    </div>

                    <div class="border border-white/15 bg-white p-4 text-graphite shadow-soft">
                      <div class="flex items-center justify-between gap-3">
                        <div class="status-pulse relative h-10 w-10 bg-brand"></div>
                        <img src="{{ asset('images/REDLION LOGO ROUND.png') }}" class="h-11 w-11 object-contain" alt="RedLion logo">
                      </div>
                      <div class="mt-8">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Status</p>
                        <p class="text-xl font-black">Field Ready</p>
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-3 gap-2">
                    <div class="border border-white/10 bg-black/20 p-3">
                      <p class="text-[10px] uppercase tracking-widest text-slate-400">Completed</p>
                      <p class="mt-1 text-lg font-black text-white">{{ $countCompleted }}</p>
                    </div>
                    <div class="border border-white/10 bg-black/20 p-3">
                      <p class="text-[10px] uppercase tracking-widest text-slate-400">Ongoing</p>
                      <p class="mt-1 text-lg font-black text-white">{{ $countOngoing }}</p>
                    </div>
                    <div class="border border-white/10 bg-black/20 p-3">
                      <p class="text-[10px] uppercase tracking-widest text-slate-400">Years</p>
                      <p class="mt-1 text-lg font-black text-white">{{ $yearsCount }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mt-3 grid grid-cols-2 gap-3">
                <div class="bg-black/35 p-4">
                  <p class="text-xs uppercase tracking-widest text-slate-300">Pending</p>
                  <p class="mt-1 text-2xl font-black">{{ $countPending }}</p>
                </div>
                <div class="bg-black/35 p-4">
                  <p class="text-xs uppercase tracking-widest text-slate-300">Cancelled</p>
                  <p class="mt-1 text-2xl font-black">{{ $countCancelled }}</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <div class="sticky top-[72px] z-40 border-b border-slate-300/70 bg-[#f6f6f1]/90 backdrop-blur reveal">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col gap-4 md:flex-row md:items-center">
      <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center bg-graphite text-safety">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 18h16M6 18l3.2-6.4a2 2 0 013.6 0L16 18M8 14h6M17 18l-1.4-3.2a2 2 0 00-3.3-.6"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M9 8a3 3 0 016 0"/>
          </svg>
        </div>
        <div>
          <p class="text-sm font-black uppercase tracking-wide text-slate-950">Project Yard</p>
          <p class="text-xs text-slate-500">Search work records and filter by year</p>
        </div>
      </div>

      <div class="flex-1 flex flex-col gap-3 md:flex-row md:justify-end">
        <div class="relative w-full md:w-[360px]">
          <input id="searchBox" type="text" placeholder="Search project title..."
                 class="w-full border border-slate-300 bg-white px-4 py-3 pl-11 text-sm shadow-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-orange-500/15" />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
            </svg>
          </span>
        </div>

        <select id="yearFilter"
                class="w-full border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm outline-none transition focus:border-brand focus:ring-4 focus:ring-orange-500/15 md:w-[220px]">
          <option value="">All Years</option>
          @foreach($projectsByYear as $year => $projects)
            <option value="{{ $year }}">{{ $year }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  <section id="portfolio" class="py-16 md:py-20 reveal">
    <div class="max-w-7xl mx-auto px-6">

      <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-xs font-black uppercase tracking-[.24em] text-brand">Work Records</p>
          <h2 class="mt-2 text-3xl md:text-4xl font-black text-slate-950">Projects by Posting Year</h2>
          <p class="mt-2 max-w-2xl text-slate-600">Built for quick scanning: status, site location, timeline, and project details are visible before opening the preview.</p>
        </div>

        <div class="border-l-4 border-brand bg-white px-5 py-4 shadow-soft">
          <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Projects</p>
          <p class="text-3xl font-black text-slate-950">{{ $totalProjects }}</p>
        </div>
      </div>

      @forelse($projectsByYear as $year => $projects)
        @php $count = $projects->count(); @endphp

        <div class="mb-12 year-section reveal">
          <div class="overflow-hidden border border-slate-300 bg-white shadow-soft">
            <div class="flex flex-col gap-4 border-b border-slate-200 bg-slate-950 px-6 py-5 text-white md:flex-row md:items-center md:justify-between md:px-8">
              <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center bg-safety text-slate-950">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15a8 8 0 0116 0H4z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 15V9m8 6V9M3 17h18M7 20h10"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-2xl font-black">{{ $year }}</h3>
                  <p class="text-sm text-slate-300">{{ $count }} project(s) posted in this year</p>
                </div>
              </div>

              <a href="#portfolio"
                 class="button-style inline-flex items-center justify-center gap-2 border border-white/20 px-4 py-2 text-sm font-bold uppercase tracking-wide text-white hover:bg-white/10">
                Top
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                </svg>
              </a>
            </div>

            <div class="p-5 md:p-8">
              <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $project)
                  @php
                    $img = $project->image ? asset('storage/'.$project->image) : null;

                    $status = $project->status ?? 'Pending';
                    $name = $project->name ?? 'Untitled Project';
                    $desc  = $project->description ?? '';
                    $date  = optional($project->created_at)->format('M d, Y');
                    $location = $project->location ?? '';

                    $started = $project->date_started ? \Carbon\Carbon::parse($project->date_started)->format('M d, Y') : '';
                    $completed = $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('M d, Y') : '';

                    $duration = '';
                    if ($project->date_started && $project->date_completed) {
                      $duration = \Carbon\Carbon::parse($project->date_started)->diffInDays(\Carbon\Carbon::parse($project->date_completed)) . ' days';
                    }

                    $statusColor = match($status) {
                      'Completed' => 'bg-emerald-600 text-white',
                      'Ongoing'   => 'bg-safety text-slate-950',
                      'Pending'   => 'bg-sky-600 text-white',
                      'Cancelled' => 'bg-red-700 text-white',
                      default     => 'bg-slate-600 text-white'
                    };
                  @endphp

                  <button
                    type="button"
                    class="project-card group flex h-full flex-col overflow-hidden border border-slate-200 bg-white text-left shadow-sm focus:outline-none focus:ring-4 focus:ring-orange-500/15"
                    data-title="{{ e($name) }}"
                    data-desc="{{ e($desc) }}"
                    data-status="{{ e($status) }}"
                    data-date="{{ e($date) }}"
                    data-image="{{ e($img ?? '') }}"
                    data-year="{{ e($year) }}"
                    data-location="{{ e($location) }}"
                    data-started="{{ e($started) }}"
                    data-completed="{{ e($completed) }}"
                    data-duration="{{ e($duration) }}"
                  >
                    <div class="relative h-56 sheen bg-slate-950">
                      @if($img)
                        <img src="{{ $img }}"
                             class="h-56 w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                             alt="Project Image">
                      @else
                        <div class="flex h-56 w-full items-center justify-center bg-[linear-gradient(135deg,#111827,#334155)]">
                          <div class="text-center">
                            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center border border-white/15 bg-white/10">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 18h16M5 18l2.8-5.6a2 2 0 013.6 0L14 18"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 18l1.8-3.6a2 2 0 013.6 0L20 18M8 15h4"/>
                              </svg>
                            </div>
                            <p class="font-black uppercase tracking-widest text-white">No Image</p>
                            <p class="mt-1 text-xs text-white/65">Photo not uploaded yet</p>
                          </div>
                        </div>
                      @endif

                      <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>

                      <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                        <span class="{{ $statusColor }} badge-glow px-3 py-1 text-xs font-black uppercase tracking-wide shadow-lg">
                          {{ $status }}
                        </span>
                        <span class="badge-glow border border-white/20 bg-black/35 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white backdrop-blur">
                          RedLion
                        </span>
                        @if(!$img)
                          <span class="badge-glow border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white backdrop-blur">
                            No Image
                          </span>
                        @endif
                      </div>

                      <div class="absolute bottom-4 left-4 right-4">
                        <p class="line-clamp-2 text-lg font-black leading-snug text-white">{{ $name }}</p>
                        <div class="mt-2 flex items-center justify-between gap-3 text-xs text-white/80">
                          <span>Year: {{ $year }}</span>
                          @if(!empty($location))
                            <span class="flex min-w-0 items-center gap-1">
                              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 11c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 10s7-4.5 7-10a7 7 0 10-14 0c0 5.5 7 10 7 10z" />
                              </svg>
                              <span class="truncate">{{ $location }}</span>
                            </span>
                          @endif
                        </div>
                      </div>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                      <p class="line-clamp-3 text-sm leading-relaxed text-slate-600">
                        {{ \Illuminate\Support\Str::limit($desc, 125) }}
                      </p>

                      @if($started || $completed || $duration)
                        <div class="mt-4 grid gap-2 text-xs">
                          @if($started)
                            <span class="border border-slate-200 bg-slate-50 px-3 py-2 text-slate-700">
                              Started: {{ $started }}
                            </span>
                          @endif
                          @if($completed)
                            <span class="border border-slate-200 bg-slate-50 px-3 py-2 text-slate-700">
                              Completed: {{ $completed }}
                            </span>
                          @endif
                          @if($duration)
                            <span class="border border-orange-200 bg-orange-50 px-3 py-2 font-bold text-brand">
                              Duration: {{ $duration }}
                            </span>
                          @endif
                        </div>
                      @endif

                      @if(!empty($location))
                        <div class="mt-3">
                          <span class="inline-flex max-w-full items-center gap-2 border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 10s7-4.5 7-10a7 7 0 10-14 0c0 5.5 7 10 7 10z" />
                            </svg>
                            <span class="truncate">{{ $location }}</span>
                          </span>
                        </div>
                      @endif

                      <div class="mt-auto flex items-center justify-between pt-5">
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4h8l2 2v14H6V6l2-2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10h6M9 14h4"/>
                          </svg>
                          <span>{{ $date }}</span>
                        </div>

                        <span class="inline-flex items-center gap-2 text-sm font-black uppercase tracking-wide text-brand">
                          View
                          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                          </svg>
                        </span>
                      </div>
                    </div>
                  </button>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="border border-slate-200 bg-white p-10 text-center shadow-soft reveal">
          <p class="text-slate-600">No projects yet.</p>
        </div>
      @endforelse

    </div>
  </section>

  <div id="modal" class="fixed inset-0 z-[9998] hidden">
    <div id="modalOverlay" class="absolute inset-0 bg-black/70"></div>

    <div class="relative mx-auto max-w-5xl px-4 py-8 md:px-6 md:py-10">
      <div id="modalPanel" class="relative overflow-hidden border border-slate-200 bg-white shadow-soft">
        <div class="relative h-[58vh] bg-slate-950 md:h-[70vh]">
          <div class="flex h-full w-full items-center justify-center bg-slate-950">
            <img id="modalImg" src="" class="hidden h-full w-full bg-slate-950 object-contain" alt="Preview">

            <div id="modalNoImg" class="hidden text-center">
              <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center border border-white/15 bg-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 18h16M5 18l2.8-5.6a2 2 0 013.6 0L14 18"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 18l1.8-3.6a2 2 0 013.6 0L20 18M8 15h4"/>
                </svg>
              </div>
              <p class="font-black uppercase tracking-widest text-white">No Image</p>
              <p class="mt-1 text-sm text-white/70">This project has no uploaded photo</p>
            </div>
          </div>

          <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>

          <button id="closeModal"
                  class="button-style absolute right-4 top-4 flex h-11 w-11 items-center justify-center border border-white/25 bg-black/40 text-xl font-black text-white backdrop-blur hover:bg-white/15"
                  aria-label="Close modal">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 6l12 12M18 6L6 18"/>
            </svg>
          </button>

          <div class="absolute bottom-5 left-5 right-5 md:left-6 md:right-6">
            <div class="mb-3 flex flex-wrap gap-2">
              <span id="modalStatus" class="border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white backdrop-blur"></span>
              <span id="modalDate" class="border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur"></span>
              <span id="modalStarted" class="hidden border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur"></span>
              <span id="modalCompleted" class="hidden border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur"></span>
              <span id="modalDuration" class="hidden border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur"></span>
              <span id="modalLocation" class="hidden border border-white/20 bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur"></span>
            </div>

            <h3 id="modalTitle" class="text-2xl font-black leading-tight text-white md:text-4xl"></h3>
            <p id="modalLoc" class="mt-2 text-sm text-white/80"></p>
          </div>
        </div>

        <div class="p-6 md:p-8">
          <p class="leading-relaxed text-slate-600" id="modalDesc"></p>

          <div class="mt-6 flex justify-end">
            <button id="closeModal2"
                    class="button-style bg-brand px-6 py-3 text-sm font-black uppercase tracking-wide text-white hover:bg-brandDark">
              Close
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function animateCounter(element, finalValue, duration = 1600) {
      if (!element || isNaN(finalValue)) return;

      let current = 0;
      const startTime = Date.now();

      const updateCounter = () => {
        const elapsed = Date.now() - startTime;
        const progress = Math.min(elapsed / duration, 1);
        current = Math.floor(finalValue * progress);
        element.textContent = current;
        element.classList.add('animate');

        if (progress < 1) requestAnimationFrame(updateCounter);
        else element.textContent = finalValue;
      };

      updateCounter();
    }

    window.addEventListener('load', () => {
      const statElements = document.querySelectorAll('.stat-value');
      statElements.forEach((el, i) => {
        setTimeout(() => animateCounter(el, parseInt(el.textContent), 1600), i * 160);
      });
    });

    function createRipple(event) {
      const button = event.currentTarget;
      const circle = document.createElement('span');
      const diameter = Math.max(button.clientWidth, button.clientHeight);
      const radius = diameter / 2;
      const rect = button.getBoundingClientRect();

      circle.style.width = circle.style.height = diameter + 'px';
      circle.style.left = event.clientX - rect.left - radius + 'px';
      circle.style.top = event.clientY - rect.top - radius + 'px';
      circle.classList.add('ripple');

      const ripple = button.querySelector('.ripple');
      if (ripple) ripple.remove();

      button.appendChild(circle);
    }

    document.querySelectorAll('button, a[href*="#"]').forEach(el => {
      el.addEventListener('click', createRipple);
    });

    function enhancedScrollReveal() {
      const elements = Array.from(document.querySelectorAll('.reveal, .year-section, .project-card'));

      if (!('IntersectionObserver' in window)) {
        elements.forEach(el => el.classList.add('show'));
        return;
      }

      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('show');
              io.unobserve(entry.target);
            }, index * 55);
          }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -45px 0px' });

      elements.forEach(el => io.observe(el));
    }

    enhancedScrollReveal();

    const searchBox = document.getElementById('searchBox');
    const yearFilter = document.getElementById('yearFilter');
    const cards = () => Array.from(document.querySelectorAll('.project-card'));

    function applyFilters() {
      const q = (searchBox?.value || '').toLowerCase().trim();
      const year = (yearFilter?.value || '').toLowerCase().trim();

      let visibleCount = 0;
      cards().forEach((card) => {
        const title = (card.dataset.title || '').toLowerCase();
        const y = (card.dataset.year || '').toLowerCase();
        const shouldShow = (!q || title.includes(q)) && (!year || y === year);

        card.style.display = shouldShow ? '' : 'none';

        if (shouldShow) {
          card.style.animation = 'slideInLeft 0.35s ease forwards';
          card.style.animationDelay = `${Math.min(visibleCount, 6) * 0.04}s`;
          visibleCount++;
        }
      });
    }

    searchBox?.addEventListener('input', applyFilters);
    yearFilter?.addEventListener('change', applyFilters);

    const modal = document.getElementById('modal');
    const modalOverlay = document.getElementById('modalOverlay');
    const closeModal = document.getElementById('closeModal');
    const closeModal2 = document.getElementById('closeModal2');

    const modalImg = document.getElementById('modalImg');
    const modalNoImg = document.getElementById('modalNoImg');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');
    const modalStatus = document.getElementById('modalStatus');
    const modalDate = document.getElementById('modalDate');
    const modalLoc = document.getElementById('modalLoc');
    const modalStarted = document.getElementById('modalStarted');
    const modalCompleted = document.getElementById('modalCompleted');
    const modalDuration = document.getElementById('modalDuration');
    const modalLocation = document.getElementById('modalLocation');

    function openModal(data) {
      if (data.image) {
        modalImg.src = data.image;
        modalImg.classList.remove('hidden');
        modalNoImg.classList.add('hidden');
      } else {
        modalImg.src = '';
        modalImg.classList.add('hidden');
        modalNoImg.classList.remove('hidden');
      }

      modalTitle.textContent = data.title || '';
      modalDesc.textContent = data.desc || '';
      modalStatus.textContent = data.status || '';
      modalDate.textContent = data.date || '';

      const yearText = data.year ? `Posted Year: ${data.year}` : '';
      const locText  = data.location ? ` | Location: ${data.location}` : '';
      modalLoc.textContent = `${yearText}${locText}`.trim();

      if (data.location) {
        modalLocation.textContent = `Location: ${data.location}`;
        modalLocation.classList.remove('hidden');
      } else {
        modalLocation.classList.add('hidden');
      }

      if (data.started) {
        modalStarted.textContent = `Started: ${data.started}`;
        modalStarted.classList.remove('hidden');
      } else {
        modalStarted.classList.add('hidden');
      }

      if (data.completed) {
        modalCompleted.textContent = `Completed: ${data.completed}`;
        modalCompleted.classList.remove('hidden');
      } else {
        modalCompleted.classList.add('hidden');
      }

      if (data.duration) {
        modalDuration.textContent = `Duration: ${data.duration}`;
        modalDuration.classList.remove('hidden');
      } else {
        modalDuration.classList.add('hidden');
      }

      modal.classList.remove('hidden');
      requestAnimationFrame(() => modal.classList.add('show'));
      document.body.style.overflow = 'hidden';
    }

    function hideModal() {
      modal.classList.remove('show');
      setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
      }, 300);
    }

    document.addEventListener('click', (e) => {
      const card = e.target.closest('.project-card');
      if (!card) return;

      openModal({
        title: card.dataset.title,
        desc: card.dataset.desc,
        status: card.dataset.status,
        date: card.dataset.date,
        image: card.dataset.image,
        year: card.dataset.year,
        location: card.dataset.location,
        started: card.dataset.started,
        completed: card.dataset.completed,
        duration: card.dataset.duration,
      });
    });

    modalOverlay?.addEventListener('click', hideModal);
    closeModal?.addEventListener('click', hideModal);
    closeModal2?.addEventListener('click', hideModal);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') hideModal();
    });
  </script>

  @include('layouts.footer')

  <div id="contact"></div>
</body>
</html>
