
@once
  @php
    $deferLoader = $deferLoaderUntilSuccessClose ?? false;
  @endphp

  <!-- ================= ULTRA MODERN LOADER ================= -->
  <div
    id="loader"
    class="fixed inset-0 bg-black flex flex-col items-center justify-center z-[9999]"
    @if($deferLoader) style="display:none; opacity:0;" @endif
  >

    <!-- Rotating logo with glow -->
    <div class="relative w-32 h-32 flex items-center justify-center mb-6">

      <!-- Outer pulsating ring -->
      <span class="absolute w-40 h-40 rounded-full bg-red-600/20 animate-ping"></span>

      <!-- Rotating gradient ring -->
      <span class="absolute w-36 h-36 rounded-full border-4 border-t-red-600 border-l-red-400 border-b-red-500 border-r-red-300 animate-spin"></span>

      <!-- Logo -->
      <img src="{{ asset('images/REDLION LOGO ROUND.png') }}" class="w-28 h-28 rounded-full shadow-xl" alt="RedLion Logo">
    </div>

    <!-- Loader Text -->
    <h1 class="text-white text-2xl font-bold tracking-widest mb-4">REDLION</h1>
    <p class="text-gray-300 text-sm tracking-wide">Building Strong Foundations...</p>
  </div>

  <script>
    function showLoader() {
      const loader = document.getElementById('loader');
      if (loader) {
        loader.style.display = 'flex';
        loader.style.opacity = '1';
      }
    }

    function hideLoader(delay = 0) {
      const loader = document.getElementById('loader');
      if (!loader) return;

      setTimeout(() => {
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 600);
      }, delay);
    }

    // Hide loader after page load
    window.addEventListener('load', () => {
      if (@json($deferLoader)) return;
      hideLoader(400);
    });

    // Show loader on link clicks
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (!href || href === '#' || href.startsWith('#')) return;
        showLoader();
      });
    });
  </script>
@endonce
