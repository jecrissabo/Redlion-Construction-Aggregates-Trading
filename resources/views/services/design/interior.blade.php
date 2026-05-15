<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interior Design - RedLion Services</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="//unpkg.com/alpinejs" defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        brand: "#b91c1c",
        brandLight: "#ef4444",
        ink: "#070A10"
      },
      animation: {
        floatSlow: "floatSlow 7.5s ease-in-out infinite",
        floatSlow2: "floatSlow2 9.5s ease-in-out infinite",
        shimmer: "shimmer 2.1s linear infinite",
        glowPulse: "glowPulse 2.8s ease-in-out infinite",
        scan: "scan 3.0s linear infinite",
        aurora: "aurora 10s ease-in-out infinite",
      },
      keyframes: {
        floatSlow: { "0%,100%": { transform: "translateY(0)" }, "50%": { transform: "translateY(-14px)" } },
        floatSlow2: { "0%,100%": { transform: "translateY(0)" }, "50%": { transform: "translateY(18px)" } },
        shimmer: { "0%": { transform: "translateX(-120%)" }, "100%": { transform: "translateX(120%)" } },
        glowPulse: { "0%,100%": { opacity: ".50" }, "50%": { opacity: ".95" } },
        scan: { "0%": { transform: "translateY(-120%)" }, "100%": { transform: "translateY(120%)" } },
        aurora: {
          "0%,100%": { transform: "translate3d(0,0,0) scale(1)" },
          "50%": { transform: "translate3d(2%, -2%, 0) scale(1.05)" }
        }
      }
    }
  }
}
</script>

<style>
  .spotlight {
    background: radial-gradient(760px circle at var(--mx, 50%) var(--my, 30%), rgba(239,68,68,.14), transparent 55%);
  }
  .gridlines {
    background-image:
      linear-gradient(to right, rgba(255,255,255,.06) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(255,255,255,.06) 1px, transparent 1px);
    background-size: 56px 56px;
  }
  .glass {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.12);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
  }
  .neon-edge { position: relative; overflow: hidden; }
  .neon-edge:before{
    content:"";
    position:absolute; inset:-2px;
    background: conic-gradient(from 180deg, rgba(239,68,68,.0), rgba(239,68,68,.55), rgba(255,255,255,.08), rgba(239,68,68,.0));
    filter: blur(12px);
    opacity: 0;
    transition: opacity .35s ease;
    pointer-events:none;
  }
  .neon-edge:hover:before { opacity: 1; }

  .scanline:after{
    content:"";
    position:absolute; inset:0;
    background: linear-gradient(to bottom, transparent, rgba(239,68,68,.10), transparent);
    opacity:.45;
    animation: scan 3.0s linear infinite;
    pointer-events:none;
  }

  .video-thumb {
    aspect-ratio: 16 / 10;
    background: linear-gradient(135deg, rgba(127,29,29,.55), rgba(15,23,42,.75));
  }

  ::-webkit-scrollbar { width: 10px; }
  ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.14); border-radius: 999px; }
  ::-webkit-scrollbar-track { background: rgba(255,255,255,.04); }
</style>

</head>

<body class="bg-ink text-white">

@include('layouts.loader')

@php
  $PIN_SERVICE = 'Interior Design';
@endphp

<div x-data="fxWall()" x-init="init()" @mousemove="move($event)" class="min-h-screen relative spotlight">

  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute -top-64 -left-64 w-[820px] h-[820px] bg-red-600/16 blur-[160px] rounded-full animate-floatSlow"></div>
    <div class="absolute -bottom-72 -right-72 w-[980px] h-[980px] bg-pink-500/12 blur-[210px] rounded-full animate-floatSlow2"></div>

    <div class="absolute inset-0 opacity-[0.22] animate-aurora"
         style="background:
           radial-gradient(900px circle at 20% 20%, rgba(239,68,68,.18), transparent 55%),
           radial-gradient(900px circle at 80% 40%, rgba(255,255,255,.08), transparent 55%),
           radial-gradient(900px circle at 60% 90%, rgba(239,68,68,.12), transparent 60%);">
    </div>

    <div class="absolute inset-0 opacity-[0.10] gridlines"></div>
  </div>

  <header class="relative max-w-7xl mx-auto px-6 pt-16 pb-10">
    <a href="{{ route('welcome') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold text-white/70 hover:text-white transition">
      <span class="w-10 h-10 rounded-2xl glass flex items-center justify-center">&larr;</span>
      Back to Home
    </a>

    <div class="mt-7 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-10">
      <div class="max-w-2xl">
        <div class="flex items-center gap-4">
          <div class="relative">
            <div class="absolute -inset-2 rounded-3xl bg-red-600/25 blur-xl animate-glowPulse"></div>
            <img src="{{ asset('images/REDLION LOGO ROUND.png') }}"
                 class="relative w-16 h-16 rounded-3xl bg-white p-1 shadow-2xl"
                 alt="Logo">
          </div>
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-white/55 font-extrabold">Design Service</p>
            <h1 class="text-4xl md:text-6xl font-black leading-[1.02]">
              Interior
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-pink-300">Design Presentation</span>
            </h1>
          </div>
        </div>

        <p class="mt-5 text-white/65">
          A premium visual wall of <span class="text-white font-semibold">Interior Design Presentation</span> uploads -
          elegant spaces, modern finishes, and clean layouts. Click to preview full media.
        </p>

        <div class="mt-7 flex flex-wrap items-center gap-3">
          <a href="{{ route('contact', ['service' => $PIN_SERVICE]) }}"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-extrabold
                    bg-gradient-to-r from-red-600 to-pink-600 text-white shadow-lg
                    hover:shadow-xl hover:scale-[1.02] transition neon-edge">
            Inquire Now
            <i class="fa-solid fa-comment-dots text-sm"></i>
          </a>

          <a href="#wall"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-extrabold
                    bg-white/5 border border-white/12 text-white/85 hover:bg-white/10 transition">
            View Wall
            <i class="fa-solid fa-table-cells-large text-sm"></i>
          </a>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4 w-full lg:w-[420px]">
        <div class="glass rounded-3xl p-5 neon-edge">
          <p class="text-xs text-white/55 font-bold uppercase tracking-widest">Total Uploads</p>
          <div class="mt-2 text-3xl font-black">{{ ($services ?? collect())->count() }}</div>
          <div class="mt-1 text-xs text-white/45">From Service Gallery</div>
        </div>

        <div class="glass rounded-3xl p-5 neon-edge">
          <p class="text-xs text-white/55 font-bold uppercase tracking-widest">Category</p>
          <div class="mt-2 text-lg font-extrabold leading-tight">Interior Design</div>
          <div class="mt-1 text-xs text-white/45">Premium concepts</div>
        </div>
      </div>
    </div>

    <div class="relative mt-10 h-px bg-white/10 overflow-hidden rounded-full">
      <div class="absolute inset-y-0 left-0 w-1/3 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shimmer"></div>
    </div>
  </header>

  <a href="{{ route('contact', ['service' => $PIN_SERVICE]) }}" class="fixed bottom-6 right-6 z-40 group">
    <div class="relative">
      <div class="absolute -inset-2 rounded-full bg-red-600/25 blur-xl opacity-70 group-hover:opacity-100 transition"></div>
      <div class="relative inline-flex items-center gap-2 px-5 py-3 rounded-full font-extrabold
                  bg-gradient-to-r from-red-600 to-pink-600 text-white shadow-2xl hover:scale-[1.04] transition">
        Inquire
        <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center">
          <i class="fa-solid fa-message text-sm"></i>
        </span>
      </div>
    </div>
  </a>

  <main class="relative max-w-7xl mx-auto px-6 pb-20">
    @php $list = ($services ?? collect()); @endphp

    @if($list->count() === 0)
      <div class="mt-10 glass rounded-[28px] p-12 text-center neon-edge">
        <h3 class="text-xl font-black">No uploads yet</h3>
        <p class="mt-2 text-white/55">
          Upload media under <span class="text-white font-semibold">Interior Design</span> in Admin Service Gallery.
        </p>
        <div class="mt-6">
          <a href="{{ route('contact', ['service' => $PIN_SERVICE]) }}"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-extrabold
                    bg-gradient-to-r from-red-600 to-pink-600 text-white shadow-lg hover:scale-[1.02] transition">
            Inquire Now
          </a>
        </div>
      </div>
    @else
      <section id="wall" class="mt-10">
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-7 [column-fill:_balance]">
          @foreach($list as $s)
            @php
              $filePath = $s->media ?? $s->image;
              $src = $filePath ? asset('storage/' . $filePath) : null;
              $type = $s->media_type ?? 'image';
              $meta = ucfirst($type) . ' #' . $s->id . ' - ' . optional($s->created_at)->format('M d, Y h:i A');
              $isNew = optional($s->created_at)->diffInDays(now()) <= 3;
            @endphp

            @if($src)
            <article class="mb-7 break-inside-avoid">
              <div class="glass rounded-[28px] overflow-hidden neon-edge shadow-[0_18px_60px_rgba(0,0,0,.45)]">

                <button type="button"
                        @click="openPreview('{{ $src }}', '{{ $meta }}', '{{ $type }}')"
                        class="relative w-full overflow-hidden text-left">

                  @if($type === 'video')
                    <div class="relative video-thumb w-full flex items-center justify-center bg-black">
                      <div class="absolute inset-0 bg-gradient-to-br from-red-900/30 via-black/30 to-slate-900/40"></div>

                      <video class="w-full h-full object-cover opacity-70 pointer-events-none" muted playsinline preload="metadata">
                        <source src="{{ $src }}">
                      </video>

                      <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>

                      <div class="absolute inset-0 flex items-center justify-center">
                        <span class="w-16 h-16 rounded-full bg-black/55 border border-white/20 backdrop-blur-md flex items-center justify-center shadow-2xl">
                          <i class="fa-solid fa-play text-white text-xl ml-1"></i>
                        </span>
                      </div>
                    </div>
                  @else
                    <img src="{{ $src }}" alt="Interior Design Upload" class="w-full object-cover" style="display:block;">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                  @endif

                  <div class="absolute top-4 left-4 flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-[11px] font-black bg-white/90 text-black shadow">
                      Interior Design
                    </span>

                    @if($type === 'video')
                      <span class="px-3 py-1 rounded-full text-[11px] font-black bg-pink-600 text-white shadow">VIDEO</span>
                    @endif

                    @if($isNew)
                      <span class="px-3 py-1 rounded-full text-[11px] font-black bg-red-600 text-white shadow">NEW</span>
                    @endif
                  </div>

                  <div class="absolute top-4 right-4">
                    <span class="px-3 py-1 rounded-full text-[11px] font-black bg-black/55 text-white shadow">#{{ $s->id }}</span>
                  </div>

                  <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white text-lg font-black tracking-wide truncate">
                      {{ $type === 'video' ? 'Interior Video' : 'Interior Concept' }}
                    </h3>
                    <p class="text-white/70 text-sm">
                      {{ optional($s->created_at)->format('M d, Y') }}
                      <span class="text-white/40">&bull;</span>
                      {{ optional($s->created_at)->diffForHumans() }}
                    </p>
                  </div>

                  <div class="absolute inset-0 scanline opacity-60"></div>
                </button>

                <div class="p-5">
                  <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                      <p class="text-sm font-extrabold text-white truncate">
                        {{ ucfirst($type) }} #{{ $s->id }}
                      </p>
                      <p class="text-xs text-white/55 truncate">
                        Uploaded {{ optional($s->created_at)->format('h:i A') }}
                      </p>
                    </div>

                    <div class="flex items-center gap-2">
                      <a href="{{ route('contact', ['service' => $PIN_SERVICE, 'image' => $s->id, 'img' => $src]) }}"
                         class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black
                                bg-white/10 border border-white/10 text-white hover:bg-white/15 transition">
                        <i class="fa-solid fa-thumbtack text-[10px]"></i> Inquire
                      </a>

                      <a href="{{ $src }}" target="_blank"
                         class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black
                                bg-red-600 text-white hover:bg-red-700 transition shadow">
                        Open
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </article>
            @endif
          @endforeach
        </div>
      </section>
    @endif

    <!-- Preview Modal -->
    <div x-show="previewOpen" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none;">
      <div class="absolute inset-0 bg-black/80" @click="closePreview()"></div>

      <div class="relative w-full max-w-6xl glass rounded-[34px] overflow-hidden shadow-2xl border border-white/12">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
          <div class="min-w-0">
            <p class="text-sm font-black text-white truncate">Preview</p>
            <p class="text-xs text-white/60 truncate" x-text="previewMeta"></p>
          </div>
          <button @click="closePreview()"
                  class="w-11 h-11 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition text-white text-2xl leading-none">
            &times;
          </button>
        </div>

        <div class="p-4 bg-black">
          <template x-if="previewType === 'video'">
  <video
    x-ref="previewVideo"
    class="w-full max-h-[78vh] rounded-xl bg-black"
    controls
    playsinline
    preload="metadata"
  >
    <source :src="previewSrc" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</template>

          <template x-if="previewType !== 'video'">
            <img :src="previewSrc" alt="Preview" class="w-full max-h-[78vh] object-contain rounded-3xl">
          </template>
        </div>
      </div>
    </div>

  </main>

  @include('layouts.footer')
</div>

<script>
function fxWall(){
  return {
    previewOpen: false,
    previewSrc: '',
    previewMeta: '',
    previewType: 'image',
    init(){},
    move(e){
      const x = (e.clientX / window.innerWidth) * 100;
      const y = (e.clientY / window.innerHeight) * 100;
      document.documentElement.style.setProperty('--mx', x + '%');
      document.documentElement.style.setProperty('--my', y + '%');
    },
    openPreview(src, meta, type = 'image'){
      this.closePreview();

      this.previewSrc = src;
      this.previewMeta = meta;
      this.previewType = type;
      this.previewOpen = true;

      this.$nextTick(() => {
        if (type === 'video' && this.$refs.previewVideo) {
          this.$refs.previewVideo.load();
        }
      });
    },
    closePreview(){
      if (this.$refs.previewVideo) {
        this.$refs.previewVideo.pause();
        this.$refs.previewVideo.removeAttribute('src');
        this.$refs.previewVideo.load();
      }

      this.previewOpen = false;
      this.previewSrc = '';
      this.previewMeta = '';
      this.previewType = 'image';
    }
  }
}
</script>

</body>
</html>
