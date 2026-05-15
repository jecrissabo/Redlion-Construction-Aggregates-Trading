<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Contact Us - RedLion Construction Aggregates Trading</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="//unpkg.com/alpinejs" defer></script>

@include('layouts.header')
</head>
<body class="bg-gray-50 text-gray-800">
@php
  $deferLoaderUntilSuccessClose = session('success') ? true : false;
@endphp
@include('layouts.loader')
<script>

function highlightContact(){

    setTimeout(() => {

        const section = document.getElementById("contact-section");

        section.classList.add(
            "ring-4",
            "ring-red-300",
            "ring-offset-4",
            "transition",
            "duration-500"
        );

        setTimeout(() => {

            section.classList.remove(
                "ring-4",
                "ring-red-300",
                "ring-offset-4"
            );

        },2000);

    },300);

}

</script>

<!-- HERO -->
<section class="relative overflow-hidden py-24 text-white">

<!-- Smooth Black Gradient Background -->
<div class="absolute inset-0 bg-gradient-to-br from-neutral-950 via-neutral-900 to-gray-200"></div>

<!-- Red Glow Effects -->
<div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-red-600/25 blur-[140px] rounded-full"></div>
<div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-red-500/20 blur-[140px] rounded-full"></div>

<div class="relative max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

<!-- TEXT -->
<div>

<h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
Redlion <span class="text-red-500">Construction Aggregates Trading</span>
</h1>

<p class="mt-6 text-gray-200 text-lg">
We provide reliable construction materials, planning, renovation and project services.
Let&rsquo;s build strong foundations together.
</p>

<div class="mt-8 flex gap-4">

<a href="#contact-section"
onclick="highlightContact()"
class="px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition shadow-lg">
Request Quote
</a>

<a href="#contact-section"
onclick="highlightContact()"
class="px-6 py-3 border border-white/30 rounded-xl font-semibold hover:bg-white/10 transition">
Inquiry here
</a>

</div>

</div>

<!-- IMAGE -->
<div class="relative">

<!-- Glow behind image -->
<div class="absolute -inset-10 bg-red-600/30 blur-3xl rounded-full"></div>

<img src="{{ asset('images/bg.jpg') }}"
class="relative rounded-2xl shadow-2xl w-full">

</div>

</div>
</section>
<!-- CONTACT SECTION -->
<section class="relative py-16 md:py-20 bg-gray-50 overflow-hidden">
  <div class="relative max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-10 lg:gap-14">

<!-- CONTACT INFO -->
<div class="rounded-3xl border border-black/5 bg-white/60 backdrop-blur-xl shadow-sm p-8 md:p-10">

  <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">Get In Touch</h2>
  <p class="mt-2 text-gray-600">You can inquire us through phone, email, or visit our office.</p>

  <div class="mt-8 space-y-6">

    <!-- PHONE -->
    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-black/5 shadow-sm hover:shadow-md transition">
      <div class="w-12 h-12 rounded-xl bg-red-600/10 flex items-center justify-center">
        <i class="fa-solid fa-phone text-red-700 text-lg"></i>
      </div>

      <div>
        <h4 class="font-semibold text-gray-900 text-lg">Phone</h4>
        <p class="text-gray-600">09171 409 986</p>
        <p class="text-gray-600">0919 099 7693</p>
      </div>
    </div>

    <!-- EMAIL -->
    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-black/5 shadow-sm hover:shadow-md transition">
      <div class="w-12 h-12 rounded-xl bg-red-600/10 flex items-center justify-center">
        <i class="fa-solid fa-envelope text-red-700 text-lg"></i>
      </div>

      <div>
        <h4 class="font-semibold text-gray-900 text-lg">Email</h4>
        <p class="text-gray-600 break-all">inquire.redlion@gmail.com</p>
      </div>
    </div>

    <!-- ADDRESS -->
    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-black/5 shadow-sm hover:shadow-md transition">
      <div class="w-12 h-12 rounded-xl bg-red-600/10 flex items-center justify-center">
        <i class="fa-solid fa-location-dot text-red-700 text-lg"></i>
      </div>

      <div>
        <h4 class="font-semibold text-gray-900 text-lg">Office Address</h4>
        <p class="text-gray-600 leading-relaxed">
          Unit 207-208 East Horizon Square,<br>
          Cugman, Cagayan de Oro City,<br>
          Philippines
        </p>
      </div>
    </div>

  </div>

</div>

    <!-- FORM -->
<section id="contact-section" class="rounded-3xl bg-white shadow-xl border border-black/5 p-8 md:p-10">
  <h2 class="text-2xl font-extrabold text-gray-900">Send an Inquiry</h2>
  <p class="mt-2 text-gray-600">We&rsquo;ll get back to you as soon as we can.</p>

  {{-- SUCCESS POPUP --}}
  @if(session('success'))
  <div
    x-data="{ open: true }"
    x-init="$nextTick(() => document.body.classList.add('overflow-hidden'))"
    x-show="open"
    x-transition.opacity.duration.200ms
    @keydown.escape.window="open=false; document.body.classList.remove('overflow-hidden')"
    class="fixed inset-0 z-[9999] flex items-center justify-center px-4 py-6"
    style="display:none;"
    role="dialog"
    aria-modal="true"
  >
    <div
      class="absolute inset-0 bg-black/70 backdrop-blur-sm"
      @click="open=false; document.body.classList.remove('overflow-hidden')"
    ></div>

    <div
      x-show="open"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 translate-y-4 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 translate-y-0 scale-100"
      x-transition:leave-end="opacity-0 translate-y-4 scale-95"
      class="relative w-full max-w-md overflow-hidden rounded-3xl bg-white text-gray-900 shadow-2xl border border-white/20"
    >
      <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-red-700 via-red-500 to-rose-500"></div>

      <button
        type="button"
        @click="open=false; document.body.classList.remove('overflow-hidden')"
        class="absolute right-4 top-4 h-10 w-10 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 hover:text-gray-800 transition"
        aria-label="Close success message"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="p-7 pt-9 text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 ring-8 ring-red-50/60">
          <i class="fa-solid fa-circle-check text-3xl text-red-600"></i>
        </div>

        <h3 class="mt-5 text-2xl font-extrabold text-gray-950">Inquiry Sent</h3>
        <p class="mt-2 text-sm leading-6 text-gray-600">
          {{ session('success') }}
        </p>

        <div class="mt-6 rounded-2xl bg-red-50 px-4 py-3 text-sm text-red-800">
          Thank you for reaching out. Our team will review your message and contact you soon.
        </div>

        <button
          type="button"
          @click="open=false; document.body.classList.remove('overflow-hidden'); showLoader(); hideLoader(900)"
          class="mt-6 w-full rounded-xl bg-red-700 px-5 py-3 font-bold text-white shadow-lg shadow-red-700/20 hover:bg-red-800 transition"
        >
          OK
        </button>
      </div>
    </div>
  </div>
  @endif

  @if($errors->any())
    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4">
      <div class="font-bold text-red-700 mb-2">Please fix the following:</div>
      <ul class="text-sm text-red-700 space-y-1">
        @foreach($errors->all() as $error)
          <li>&bull; {{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @php
    $pinService = old('service', $service ?? null);
    $pinImage   = old('image', $imageId ?? null);
    $pinImgUrl  = old('img', $imgUrl ?? null);
  @endphp

  {{-- PINNED CARD --}}
  @if($pinService || $pinImage)
    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4">
      <div class="text-sm font-extrabold text-red-800">Pinned Inquiry</div>
      <div class="text-sm text-red-700 mt-1">
        Service: <b>{{ $pinService ?: 'N/A' }}</b>
        @if($pinImage) &bull; Image #: <b>{{ $pinImage }}</b> @endif
      </div>
      @if($pinImgUrl)
        <div class="text-xs text-red-700 mt-2 break-all">
          Image Link: <span class="font-semibold">{{ $pinImgUrl }}</span>
        </div>
      @endif
    </div>
  @endif

  <form action="{{ route('contact.submit') }}" method="POST" class="mt-8 space-y-5">
    @csrf

    <input type="hidden" name="service" value="{{ $pinService }}">
    <input type="hidden" name="image" value="{{ $pinImage }}">
    <input type="hidden" name="img" value="{{ $pinImgUrl }}">

    <!-- FULL NAME -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
      <input
        type="text"
        name="name"
        required
        value="{{ old('name') }}"
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-red-500/15 focus:border-red-500 outline-none transition"
      >
    </div>

    <!-- EMAIL -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
      <input
        type="email"
        name="email"
        required
        value="{{ old('email') }}"
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-red-500/15 focus:border-red-500 outline-none transition"
      >
    </div>

    <!-- PHONE -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
      <input
        type="text"
        name="phone"
        required
        value="{{ old('phone') }}"
        placeholder="09XXXXXXXXX"
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-red-500/15 focus:border-red-500 outline-none transition"
      >
    </div>

    <!-- INQUIRY TYPE -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-2">Inquiry Type</label>
      <select
        name="inquiry_type"
        required
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-red-500/15 focus:border-red-500 outline-none transition"
      >
        <option value="">Select Inquiry Type</option>
        <option value="General Inquiry" {{ old('inquiry_type') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
        <option value="Building Construction" {{ old('inquiry_type') == 'Building Construction' ? 'selected' : '' }}>Building Construction</option>
        <option value="House / Building Renovation" {{ old('inquiry_type') == 'House / Building Renovation' ? 'selected' : '' }}>House / Building Renovation</option>
        <option value="Design and Planning" {{ old('inquiry_type') == 'Design and Planning' ? 'selected' : '' }}>Design and Planning</option>
        <option value="Architectural Design" {{ old('inquiry_type') == 'Architectural Design' ? 'selected' : '' }}>Architectural Design</option>
        <option value="Building Permit Assistance" {{ old('inquiry_type') == 'Building Permit Assistance' ? 'selected' : '' }}>Building Permit Assistance</option>
        <option value="Business Permit Assistance" {{ old('inquiry_type') == 'Business Permit Assistance' ? 'selected' : '' }}>Business Permit Assistance</option>
        <option value="Project Consultation" {{ old('inquiry_type') == 'Project Consultation' ? 'selected' : '' }}>Project Consultation</option>
      </select>
    </div>

    <!-- MESSAGE -->
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-2">Inquiry Details</label>
      <textarea
        name="message"
        rows="6"
        required
        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-red-500/15 focus:border-red-500 outline-none transition resize-none"
      >{{ old('message', $prefill ?? '') }}</textarea>
    </div>

    <!-- BUTTON -->
    <button
      type="submit"
      class="w-full rounded-xl py-3 font-semibold text-white bg-red-900 hover:bg-red-800 transition"
    >
      Send Inquiry
    </button>
  </form>
  </section>
  </div>
</section>

@include('layouts.footer')
</body>

</html>
