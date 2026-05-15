@include('layouts.header')
<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        brand: "#b91c1c",
        brand2: "#7f1d1d",
        glass: "rgba(255,255,255,0.08)"
      },
      boxShadow: {
        glow: "0 0 40px rgba(185,28,28,0.35)"
      }
    }
  }
}
</script>

<style>
  @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }
  .float { animation: float 7s ease-in-out infinite; }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: translateY(0); } }
  .anim-fadeUp { animation: fadeUp 1.1s ease-out both; }

  @keyframes softPulse { 0%,100%{opacity:.35} 50%{opacity:.6} }
  .anim-softPulse { animation: softPulse 5s ease-in-out infinite; }

  @keyframes shimmer {
    0% { transform: translateX(-120%) skewX(-12deg); opacity: .0; }
    30% { opacity: .22; }
    100% { transform: translateX(140%) skewX(-12deg); opacity: 0; }
  }
  .card-sheen::after{
    content:"";
    position:absolute;
    inset:0;
    transform: translateX(-120%) skewX(-12deg);
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
    pointer-events:none;
    opacity:0;
  }
  .group:hover .card-sheen::after{ opacity:1; animation: shimmer .9s ease-out; }

  /* premium scrollbar */
  ::-webkit-scrollbar{ width: 10px; }
  ::-webkit-scrollbar-track{ background: #050505; }
  ::-webkit-scrollbar-thumb{ background: rgba(185,28,28,.35); border-radius: 999px; }
  ::-webkit-scrollbar-thumb:hover{ background: rgba(185,28,28,.55); }

  /* better video rendering */
  video { filter: saturate(1.05) contrast(1.05); }
</style>
<body class="bg-neutral-950 text-white font-sans overflow-x-hidden">
@include('layouts.loader')
<!-- ================= ULTRA PREMIUM HERO (UPGRADED) ================= -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">

  <!-- VIDEO BACKGROUND -->
  <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover">
    <source src="video/0218.mp4" type="video/mp4">
  </video>

  <!-- PREMIUM OVERLAYS -->
  <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/55 to-neutral-950/95"></div>
  <div class="absolute inset-0 backdrop-blur-[2px]"></div>

  <!-- SUBTLE GRID + NOISE -->
  <div class="absolute inset-0 opacity-[0.10] pointer-events-none"
       style="background-image:linear-gradient(to right, rgba(255,255,255,.08) 1px, transparent 1px),linear-gradient(to bottom, rgba(255,255,255,.08) 1px, transparent 1px); background-size: 56px 56px;"></div>
  <div class="absolute inset-0 opacity-[0.12] pointer-events-none"
       style="background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size: 18px 18px;"></div>

  <!-- GLOWS -->
  <div class="absolute w-[520px] h-[520px] bg-red-700/30 blur-[160px] -top-32 -left-32 anim-softPulse"></div>
  <div class="absolute w-[560px] h-[560px] bg-red-500/20 blur-[180px] -bottom-40 -right-40 anim-softPulse"></div>
  <div class="absolute w-[740px] h-[280px] bg-amber-400/10 blur-[170px] top-1/3 left-1/2 -translate-x-1/2 anim-softPulse"></div>

  <!-- CONTENT -->
  <div class="relative z-10 px-6 max-w-5xl text-center anim-fadeUp">

    <!-- LOGO -->
    <div class="mt-8 flex items-center justify-center">
      <div class="relative">
        <div class="absolute inset-0 rounded-full blur-2xl bg-red-600/30"></div>
        <img src="images/REDLION LOGO ROUND.png"
             class="relative mx-auto w-36 h-36 rounded-full border border-white/25 shadow-[0_0_80px_rgba(185,28,28,0.55)]">
      </div>
    </div>

    <!-- TITLE -->
    <h1 class="mt-10 text-5xl md:text-7xl font-extrabold tracking-tight leading-tight">
      RedLion <span class="text-red-500">Operations</span>
    </h1>

    <!-- DESCRIPTION -->
    <p class="mt-6 text-gray-300 text-lg md:text-xl leading-relaxed max-w-3xl mx-auto">
      Delivering practical contracting, renovation, design planning, and permit support for residential and commercial project needs.
    </p>

    <!-- CTA -->
    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
      <a href="#mv"
         class="group inline-flex items-center justify-center gap-2 px-7 py-3 rounded-2xl bg-gradient-to-r from-red-600 to-red-500 text-white font-semibold shadow-[0_18px_60px_rgba(185,28,28,0.28)] hover:scale-[1.02] transition">
        Explore Mission & Vision
       <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/> </svg>
      </a>

      <a href="#team"
         class="inline-flex items-center justify-center px-7 py-3 rounded-2xl border border-white/15 bg-white/[0.04] backdrop-blur-xl text-white font-semibold hover:bg-white/[0.07] hover:scale-[1.02] transition">
        Meet the Team
      </a>
    </div>

    <!-- SCROLL HINT -->
    <div class="mt-14 flex justify-center">
      <div class="flex flex-col items-center text-white/70">
        <span class="text-[10px] tracking-[0.45em] uppercase">Scroll</span>
        <span class="mt-2 w-7 h-12 rounded-full border border-white/20 flex items-start justify-center p-2">
          <span class="w-1 h-2 rounded-full bg-white/60 animate-bounce"></span>
        </span>
      </div>
    </div>

  </div>
</section>

<!-- PREMIUM DIVIDER -->
<div class="h-28 bg-gradient-to-b from-neutral-950 to-[#050508]"></div>

<!-- ================= ULTRA PREMIUM MISSION / VISION / CORE VALUES ================= -->
<section id="mv" class="relative py-36 overflow-hidden text-white bg-[#120305]">

  <!-- AURORA + GRAIN -->
  <div class="absolute inset-0 bg-[linear-gradient(180deg,#190406_0%,#090304_46%,#160406_100%)]"></div>
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_12%,rgba(220,38,38,0.30),transparent_45%)]"></div>
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_82%_78%,rgba(245,158,11,0.20),transparent_50%)]"></div>

  <!-- subtle grid -->
  <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
       style="background-image:linear-gradient(to right, rgba(255,255,255,.08) 1px, transparent 1px),linear-gradient(to bottom, rgba(255,255,255,.08) 1px, transparent 1px); background-size: 72px 72px;"></div>

  <!-- floating glow orbs -->
  <div class="absolute -top-40 -left-40 w-[640px] h-[640px] bg-red-600/18 blur-[190px] animate-pulse"></div>
  <div class="absolute -bottom-52 -right-52 w-[720px] h-[720px] bg-amber-400/14 blur-[220px] animate-pulse"></div>

  <!-- vignette -->
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_40%,rgba(0,0,0,0.92)_100%)] pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">

    <!-- top label -->
    <div class="mb-12 flex items-center justify-between gap-6">
      <div>
        <p class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-red-300/20 bg-white/[0.05] backdrop-blur-xl text-xs tracking-widest uppercase text-red-100">
          <span class="w-1.5 h-1.5 rounded-full bg-red-400 shadow-[0_0_16px_rgba(248,113,113,0.9)]"></span>
          Company Identity
        </p>
        <h2 class="mt-5 text-4xl md:text-6xl font-black tracking-tight leading-[1.05]">
          <span class="bg-gradient-to-r from-white via-red-100 to-amber-200 bg-clip-text text-transparent">
            Mission, Vision
          </span>
          <span class="text-red-200/90">&</span>
          <span class="bg-gradient-to-r from-white to-white/70 bg-clip-text text-transparent">
            Core Values
          </span>
        </h2>
        <p class="mt-4 text-gray-400 text-sm md:text-base max-w-2xl leading-relaxed">
          A clear direction, dependable project coordination, and values that guide every design, permit, renovation, and contracting commitment.
        </p>
      </div>

      <!-- mini accent badge -->
      <div class="hidden md:flex items-center gap-3 rounded-2xl border border-red-300/15 bg-white/[0.06] backdrop-blur-xl px-5 py-4 shadow-[0_18px_50px_rgba(127,29,29,0.18)]">
        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500/35 to-amber-400/15 border border-red-200/15 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </span>
        <div>
          <p class="text-xs text-gray-400 uppercase tracking-widest">Premium Standard</p>
          <p class="text-sm font-semibold text-white/90">Built to last</p>
        </div>
      </div>
    </div>

    <div class="mb-12 grid gap-4 md:grid-cols-3">
      <div class="rounded-3xl border border-red-300/15 bg-white/[0.06] p-5 backdrop-blur-2xl shadow-[0_18px_50px_rgba(127,29,29,0.16)]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-red-100/70">Identity</p>
        <p class="mt-2 text-2xl font-black text-white">RedLion</p>
        <p class="mt-1 text-sm text-white/55">Project services with discipline.</p>
      </div>
      <div class="rounded-3xl border border-amber-300/15 bg-white/[0.06] p-5 backdrop-blur-2xl shadow-[0_18px_50px_rgba(245,158,11,0.10)]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-amber-100/70">Focus</p>
        <p class="mt-2 text-2xl font-black text-white">Quality</p>
        <p class="mt-1 text-sm text-white/55">Screened, handled, and delivered with care.</p>
      </div>
      <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-5 backdrop-blur-2xl shadow-[0_18px_50px_rgba(255,255,255,0.05)]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-white/55">Promise</p>
        <p class="mt-2 text-2xl font-black text-white">Excellence</p>
        <p class="mt-1 text-sm text-white/55">From planning to completion.</p>
      </div>
    </div>

    <!-- layout -->
    <div class="grid lg:grid-cols-12 gap-12 items-start">

      <!-- LEFT STICKY PANEL -->
      <div class="lg:col-span-4 lg:sticky lg:top-28">
        <div class="relative overflow-hidden rounded-[2rem] border border-red-300/15 bg-white/[0.055] shadow-[0_30px_90px_rgba(127,29,29,0.28)] backdrop-blur-2xl">
          <div class="absolute inset-x-0 top-0 z-20 h-[3px] bg-gradient-to-r from-red-600 via-amber-400 to-red-900"></div>

          <div class="relative h-[420px] overflow-hidden bg-black">
            <img src="{{ asset('images/design.jpg') }}"
                 alt="Contracting, renovation, and design planning"
                 class="h-full w-full object-cover opacity-90 transition duration-700 hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/35 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-red-950/70 via-transparent to-black/20"></div>

            <div class="absolute left-5 top-5 rounded-2xl border border-white/15 bg-black/35 px-4 py-3 backdrop-blur-xl">
              <p class="text-[10px] font-black uppercase tracking-[0.22em] text-red-100/80">Visual System</p>
              <p class="mt-1 text-sm font-black text-white">Build Services</p>
            </div>

            <div class="absolute bottom-5 left-5 right-5">
              <h3 class="text-3xl font-black leading-tight text-white">
                Contracting, renovation, design planning, and permit support.
              </h3>
              <p class="mt-3 text-sm leading-6 text-white/70">
                Practical project support from concept and documentation to construction work, improvements, and completion.
              </p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3 p-4">
            <div class="relative h-28 overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-red-950 via-black to-red-900/70 p-4">
              <div class="absolute right-3 top-3 h-10 w-10 rounded-xl bg-white/10"></div>
              <svg xmlns="http://www.w3.org/2000/svg" class="relative h-8 w-8 text-red-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6M8 11h.01M12 11h.01M16 11h.01"/>
              </svg>
              <p class="absolute bottom-3 left-4 text-xs font-black uppercase tracking-widest text-white">Contracting</p>
            </div>
            <div class="relative h-28 overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-zinc-900 via-black to-red-950 p-4">
              <div class="absolute right-3 top-3 h-10 w-10 rounded-xl bg-red-500/15"></div>
              <svg xmlns="http://www.w3.org/2000/svg" class="relative h-8 w-8 text-red-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a4 4 0 01-5.4 5.4L4 17v3h3l5.3-5.3a4 4 0 115.4-5.4L15 12l-3-3 2.7-2.7z"/>
              </svg>
              <p class="absolute bottom-3 left-4 text-xs font-black uppercase tracking-widest text-white">Renovation</p>
            </div>
            <div class="relative h-28 overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900 via-black to-red-950 p-4">
              <div class="absolute right-3 top-3 h-10 w-10 rounded-xl bg-white/10"></div>
              <svg xmlns="http://www.w3.org/2000/svg" class="relative h-8 w-8 text-red-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3h6l1 3h4v15H4V6h4l1-3zM8 11h8M8 15h5"/>
              </svg>
              <p class="absolute bottom-3 left-4 text-xs font-black uppercase tracking-widest text-white">Design Plan</p>
            </div>
            <div class="relative h-28 overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-red-950 via-black to-zinc-900 p-4">
              <div class="absolute right-3 top-3 h-10 w-10 rounded-xl bg-red-500/15"></div>
              <svg xmlns="http://www.w3.org/2000/svg" class="relative h-8 w-8 text-red-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4h8l2 2v14H6V6l2-2zM9 10h6M9 14h6M9 18h3"/>
              </svg>
              <p class="absolute bottom-3 left-4 text-xs font-black uppercase tracking-widest text-white">Permits</p>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT CARDS -->
      <div class="lg:col-span-8 space-y-7">

        <!-- Card base classes:
             - subtle 3D tilt + glow border on hover
        -->
        <!-- MISSION -->
        <div class="group relative rounded-[2rem] overflow-hidden border border-red-300/15 bg-white/[0.055] backdrop-blur-2xl shadow-[0_24px_70px_rgba(127,29,29,0.16)] transition duration-500 hover:-translate-y-1 hover:border-red-200/30">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-700 bg-gradient-to-r from-red-600/18 via-transparent to-amber-400/14"></div>
          <div class="absolute -inset-[2px] opacity-0 group-hover:opacity-25 transition duration-700 blur-2xl bg-gradient-to-r from-red-700 via-amber-500 to-red-700"></div>

          <div class="relative p-8 md:p-10">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center ring-1 ring-white/10 shadow-[0_14px_35px_rgba(220,38,38,0.28)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                </svg>
              </div>

              <div class="flex-1">
                <div class="flex items-center justify-between gap-3">
                  <h3 class="text-2xl md:text-3xl font-semibold">Mission</h3>
                  <span class="hidden sm:inline-flex text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-gray-300">
                    Start to Completion
                  </span>
                </div>

                <p class="mt-4 text-gray-300 text-sm md:text-base leading-relaxed">
                  Become one of the leading companies who diligently practice honesty, Godliness, Quality and Durability on all of its projects,
                  to deliver top quality workmanship that meets and exceeds all expectations from start to completion, thus ensuring complete client
                  satisfaction and building strong working relationships with clients.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- VISION -->
        <div class="group relative rounded-[2rem] overflow-hidden border border-amber-300/15 bg-white/[0.055] backdrop-blur-2xl shadow-[0_24px_70px_rgba(245,158,11,0.10)] transition duration-500 hover:-translate-y-1 hover:border-amber-200/30">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-700 bg-gradient-to-r from-amber-400/16 via-transparent to-red-600/14"></div>

          <div class="relative p-8 md:p-10">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center ring-1 ring-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
              </div>

              <div class="flex-1">
                <div class="flex items-center justify-between gap-3">
                  <h3 class="text-2xl md:text-3xl font-semibold">Vision</h3>
                  <span class="hidden sm:inline-flex text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-gray-300">
                    Reputation
                  </span>
                </div>

                <p class="mt-4 text-gray-300 text-sm md:text-base leading-relaxed">
                  To be established as one of the top Construction Company in the Country with highly competent consultants, technical development personnel,
                  and establish a reputation as a company who is knowledgeable and experienced in construction technique to become one of the leading construction
                  company in the construction industry.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- CORE VALUES -->
        <div class="group relative rounded-[2rem] overflow-hidden border border-white/10 bg-white/[0.055] backdrop-blur-2xl shadow-[0_24px_70px_rgba(0,0,0,0.22)] transition duration-500 hover:-translate-y-1 hover:border-white/20">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-700 bg-gradient-to-r from-white/10 via-transparent to-white/5"></div>

          <div class="relative p-8 md:p-10">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-white/15 to-white/5 flex items-center justify-center ring-1 ring-white/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
              </div>

              <div class="w-full">
                <div class="flex items-center justify-between gap-3">
                  <h3 class="text-2xl md:text-3xl font-semibold">Core Values</h3>
                  <span class="hidden sm:inline-flex text-[11px] px-3 py-1 rounded-full border border-emerald-400/20 bg-emerald-400/10 text-emerald-200">
                    Non-negotiable
                  </span>
                </div>

                <!-- We believe in -->
                <p class="mt-4 text-xs text-gray-400 tracking-widest uppercase">We believe in</p>
                <div class="mt-3 grid sm:grid-cols-2 gap-3">
                  <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-gray-200">People we work for</p>
                    <p class="text-xs text-gray-400 mt-1">Clients always come first.</p>
                  </div>
                  <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-gray-200">Total Accountability to our Clients</p>
                    <p class="text-xs text-gray-400 mt-1">Ownership in every phase.</p>
                  </div>
                  <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-gray-200">Dedication to Excellency, Integrity and Service</p>
                    <p class="text-xs text-gray-400 mt-1">Standards that exceed expectations.</p>
                  </div>
                  <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-gray-200">Team Work and Long-Term Relationships</p>
                    <p class="text-xs text-gray-400 mt-1">Build trust that lasts.</p>
                  </div>
                </div>

                <!-- We value -->
                <p class="mt-7 text-xs text-gray-400 tracking-widest uppercase">We value</p>

                <div class="mt-3 flex flex-wrap gap-2">
                  <span class="text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-gray-300">Safety, Quality & Work Ethics</span>
                  <span class="text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-gray-300">Our Team Members</span>
                  <span class="text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-gray-300">Superior Client's Service</span>
                  <span class="text-[11px] px-3 py-1 rounded-full border border-amber-400/20 bg-amber-400/10 text-amber-200">Passion & Initiative</span>
                </div>

                <!-- footer note -->
                <div class="mt-6 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                  <p class="text-sm text-white/85">
                    These values guide every engineering detail and architectural decision - from planning, to execution, to completion.
                  </p>
                </div>

              </div>
            </div>
          </div>
        </div>

      </div><!-- end right -->
    </div>
  </div>
</section>

<!-- ================= TEAM ULTRA PREMIUM ================= -->
<section id="team" class="relative py-28 overflow-hidden text-white bg-[#120305]">

  <!-- BACKDROP -->
  <div class="absolute inset-0 bg-gradient-to-b from-[#160406] via-[#080304] to-[#140405]"></div>

  <!-- soft glows (simple) -->
  <div class="absolute -top-52 -left-52 w-[520px] h-[520px] bg-red-500/14 blur-[140px]"></div>
  <div class="absolute -bottom-56 -right-56 w-[560px] h-[560px] bg-amber-400/10 blur-[160px]"></div>

  <!-- subtle grid -->
  <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
       style="background-image:linear-gradient(to right, rgba(255,255,255,.10) 1px, transparent 1px),linear-gradient(to bottom, rgba(255,255,255,.10) 1px, transparent 1px); background-size: 64px 64px;"></div>

  <div class="relative max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 mb-12">
      <div>
        <p class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/10 bg-white/[0.04] backdrop-blur text-xs tracking-widest uppercase text-white/70">
          <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
          Team
        </p>

        <h2 class="mt-5 text-4xl md:text-5xl font-extrabold tracking-tight">
          Project Services Team
        </h2>

        <p class="mt-4 text-white/70 text-sm md:text-base max-w-2xl">
          Practical contracting, renovation, design planning, and permit support - built for homeowners, builders, and project sites.
        </p>
      </div>

      <!-- mini highlights -->
      <div class="grid grid-cols-2 gap-3 w-full sm:w-auto">
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] backdrop-blur px-5 py-4">
          <p class="text-[11px] text-white/60 tracking-widest uppercase">Focus</p>
          <p class="mt-1 text-sm font-semibold text-white/90">Project Services</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] backdrop-blur px-5 py-4">
          <p class="text-[11px] text-white/60 tracking-widest uppercase">Work</p>
          <p class="mt-1 text-sm font-semibold text-white/90">Plan to Permit</p>
        </div>
      </div>
    </div>

    <!-- GRID -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

      @forelse($staff as $member)
      <div class="group rounded-[2rem] border border-red-300/15 bg-white/[0.055] backdrop-blur-xl p-6 transition duration-300 hover:-translate-y-1 hover:border-red-200/30 hover:bg-white/[0.08] shadow-[0_24px_70px_rgba(127,29,29,0.14)]">

        <!-- top -->
        <div class="flex items-center gap-4">
          <!-- avatar -->
          <div class="relative">
            <div class="absolute inset-0 rounded-2xl bg-red-400/20 blur-xl opacity-0 group-hover:opacity-100 transition"></div>
            <div class="w-16 h-16 rounded-2xl overflow-hidden border border-white/10 ring-1 ring-white/5">
              <img src="{{ asset('storage/' . $member->image) }}"
                   alt="{{ $member->name }}"
                   class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
            </div>
          </div>

          <!-- name / role -->
          <div class="flex-1 min-w-0">
            <h3 class="text-lg font-semibold text-white truncate">{{ $member->name }}</h3>

            <span class="mt-2 inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs
                         border border-red-300/25 bg-red-500/10 text-red-100">
              <span class="w-2 h-2 rounded-full bg-red-300"></span>
              {{ $member->role }}
            </span>
          </div>
        </div>

        <!-- bio -->
        <p class="mt-4 text-sm text-white/70 leading-relaxed line-clamp-4">
          {{ $member->bio }}
        </p>

        <!-- divider -->
        <div class="mt-5 h-px bg-white/10"></div>

        <!-- footer -->
        <div class="mt-4 flex items-center justify-between gap-3">
          <div class="flex flex-wrap gap-2">
            <span class="text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-white/70">
              Professional
            </span>
            <span class="text-[11px] px-3 py-1 rounded-full border border-white/10 bg-white/[0.03] text-white/70">
              Trusted
            </span>
          </div>

          <!-- simple action -->
          <button type="button"
                  class="inline-flex items-center gap-2 text-sm font-semibold text-amber-200 hover:text-amber-100 transition">
            Profile
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </button>
        </div>

      </div>
      @empty
      <div class="sm:col-span-2 lg:col-span-3 py-16 text-center rounded-3xl border border-dashed border-white/10 bg-white/[0.03] backdrop-blur">
        <p class="text-white/70">No staff added yet.</p>
      </div>
      @endforelse

    </div>
  </div>
</section>
@include('layouts.footer')

</body>
</html>
