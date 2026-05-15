<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RedLion Services - Choose Your Service</title>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        brand: "#b91c1c",
        brandLight: "#ef4444",
        darkLuxury: "#0f172a"
      }
    }
  }
}
</script>

<!-- ================= REDLION LOADER ================= -->
<div id="loader" class="fixed inset-0 bg-black flex flex-col items-center justify-center z-[9999] transition-opacity duration-700">
  <img src="images/REDLION LOGO ROUND.png" class="w-28 h-28 mb-6 animate-pulse">
  <h1 class="text-white text-2xl tracking-widest font-semibold mb-4">REDLION</h1>
  <div class="w-48 h-1 bg-white/20 rounded-full overflow-hidden">
    <div class="h-full bg-red-600 animate-loading"></div>
  </div>
</div>

<style>
@keyframes loading { 
  0% { width:0% } 
  100% { width:100% } 
}
.animate-loading { 
  animation: loading 2s ease-in-out infinite; 
}
</style>

<script>
// Hide loader on initial page load
window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    setTimeout(() => {
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 600);
    }, 400);
});

// Attach loader to ALL clickable links
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
        const href = this.getAttribute('href');

        // Ignore empty links or anchor links
        if (!href || href === '#' || href.startsWith('#')) return;

        // Show loader
        showLoader();
    });
});
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

</head>

<body class="bg-slate-100 font-sans text-slate-800">

<!-- ================= HERO ================= -->
<section class="relative py-28 text-center text-white overflow-hidden bg-gradient-to-br from-red-900 via-brand to-red-700">

  <!-- Glow Effect -->
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,255,255,0.15),transparent_60%)]"></div>

  <div class="relative">
    <div class="flex justify-center mb-6">
        <img src="{{ asset('images/REDLION LOGO ROUND.png') }}"
             class="w-28 h-28 bg-white rounded-full shadow-2xl border-4 border-white/40 hover:scale-110 transition duration-500">
    </div>

    <h1 class="text-4xl md:text-6xl font-bold mb-6 tracking-wide">
      Explore Our Services
    </h1>

    <p class="text-lg text-red-100 max-w-2xl mx-auto">
      Premium construction solutions designed with strength, precision, and excellence.
    </p>
  </div>

</section>



<!-- ================= SERVICES ================= -->
<section class="py-28">
<div class="max-w-7xl mx-auto px-6">

  <div class="grid md:grid-cols-3 gap-12">

    <!-- ===== CARD ===== -->
    <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-500 transform hover:-translate-y-4">

      <div class="relative overflow-hidden">
        <img src="{{ asset('images/53124 a.JPG') }}"
             class="h-56 w-full object-cover transition duration-700 group-hover:scale-110">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
      </div>

      <div class="p-8 text-center">
        <h3 class="text-2xl font-bold text-brand mb-3">Residential</h3>

        <p class="text-gray-600 text-sm mb-6">
          Design, construction, and renovation services for homes and private estates.
        </p>

        <a href="{{ route('services.residential.design') }}"
           class="inline-block px-6 py-3 bg-brand text-white rounded-full font-semibold tracking-wide hover:bg-brandLight transition duration-300 shadow-md hover:shadow-lg">
          View Services
        </a>
      </div>

    </div>


    <!-- ===== CARD ===== -->
    <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-500 transform hover:-translate-y-4">

      <div class="relative overflow-hidden">
        <img src="{{ asset('images/PERSPECTIVE F.JPG') }}"
             class="h-56 w-full object-cover transition duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
      </div>

      <div class="p-8 text-center">
        <h3 class="text-2xl font-bold text-brand mb-3">Commercial</h3>

        <p class="text-gray-600 text-sm mb-6">
          Full solutions for office buildings, retail spaces, and industrial developments.
        </p>

        <a href="{{ route('services.commercial.office') }}"
           class="inline-block px-6 py-3 bg-brand text-white rounded-full font-semibold tracking-wide hover:bg-brandLight transition duration-300 shadow-md hover:shadow-lg">
          View Services
        </a>
      </div>

    </div>


    <!-- ===== CARD ===== -->
    <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-500 transform hover:-translate-y-4">

      <div class="relative overflow-hidden">
        <img src="{{ asset('images/design.jpg') }}"
             class="h-56 w-full object-cover transition duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition"></div>
      </div>

      <div class="p-8 text-center">
        <h3 class="text-2xl font-bold text-brand mb-3">Design & Planning</h3>

        <p class="text-gray-600 text-sm mb-6">
          Architecture, interior, and landscape planning to bring your vision to life.
        </p>

        <a href="{{ route('services.design.interior') }}"
           class="inline-block px-6 py-3 bg-brand text-white rounded-full font-semibold tracking-wide hover:bg-brandLight transition duration-300 shadow-md hover:shadow-lg">
          View Services
        </a>
      </div>

    </div>

  </div>
</div>
</section>


<!-- ================= MODERN FOOTER ================= -->
<footer class="bg-darkLuxury text-gray-400 pt-24 pb-10 relative">

  <!-- Top Gradient Line -->
  <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand via-red-600 to-transparent"></div>

  <div class="max-w-7xl mx-auto px-6">

    <div class="grid md:grid-cols-3 gap-16">

      <!-- Brand -->
      <div>
        <h3 class="text-white text-2xl font-bold mb-4">RedLion</h3>
        <p class="text-gray-400 mb-6 leading-relaxed">
          Premium construction aggregates and building solutions designed for durability and excellence.
        </p>

        <div class="flex gap-4 text-lg">
          <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="hover:text-white transition"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Navigation -->
      <div>
        <h4 class="text-white uppercase text-sm tracking-widest mb-6">Navigation</h4>
        <ul class="space-y-3 text-sm">
          <li><a href="#" class="hover:text-white transition">Home</a></li>
          <li><a href="{{ route('about') }}" class="hover:text-white transition">About</a></li>
          <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Services</a></li>
          <li><a href="{{ route('portfolio') }}" class="hover:text-white transition">Portfolio</a></li>
          <li><a href="{{ route('signin') }}" class="hover:text-white transition">Account</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="text-white uppercase text-sm tracking-widest mb-6">Contact</h4>
        <ul class="space-y-3 text-sm">
          <li>redlionconstruction22@gmail.com</li>
          <li>09171 409 986</li>
          <li>0919 099 7693</li>
          <li>Cagayan de Oro City, Philippines</li>
        </ul>
      </div>

    </div>

    <!-- Bottom -->
    <div class="border-t border-gray-800 mt-16 pt-6 flex flex-col md:flex-row justify-between items-center text-xs">

      <p>© 2026 REDLION CONSTRUCTION AGGREGATES TRADING. ALL RIGHTS RESERVED.</p>

      <p class="italic mt-4 md:mt-0 text-gray-500">
        Building strong foundations, one project at a time.
      </p>

    </div>

  </div>

</footer>

</body>
</html>
