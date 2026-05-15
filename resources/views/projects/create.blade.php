@extends('layouts.app')

@section('content')
<script src="//unpkg.com/alpinejs" defer></script>

@if(session('success'))
  <div x-data="{ show: true }"
       x-show="show"
       x-init="setTimeout(() => show=false, 3200)"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0 translate-y-3"
       x-transition:enter-end="opacity-100 translate-y-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100 translate-y-0"
       x-transition:leave-end="opacity-0 translate-y-3"
       class="fixed right-6 top-6 z-50">
    <div class="relative flex items-center gap-4 overflow-hidden rounded-2xl border border-emerald-200 bg-white/95 p-4 text-emerald-800 shadow-[0_20px_45px_rgba(16,185,129,0.18)] backdrop-blur-xl">
      <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-400 to-green-500"></div>
      <img src="{{ asset('images/REDLION LOGO ROUND.png') }}"
           alt="Logo"
           class="h-10 w-10 rounded-full object-cover shadow-md ring-2 ring-emerald-100" />
      <div class="leading-tight">
        <p class="text-sm font-black uppercase tracking-[0.18em] text-emerald-600">Success</p>
        <p class="mt-1 text-sm font-medium text-emerald-800/90">{{ session('success') }}</p>
      </div>
      <button @click="show=false" class="ml-2 text-xl leading-none text-emerald-500 transition hover:text-emerald-700">&times;</button>
    </div>
  </div>
@endif

<div class="min-h-screen bg-[#f6f1eb] px-4 py-10 sm:px-6 lg:px-8">
  <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[34px] border border-white/80 bg-white/70 shadow-[0_28px_85px_rgba(15,23,42,0.12)] backdrop-blur-xl">
    <div class="absolute inset-0 bg-gradient-to-br from-red-50 via-white to-orange-50"></div>

    <div class="relative z-10 px-6 py-8 text-center sm:px-8 lg:px-10">
      <p class="text-sm font-extrabold uppercase tracking-[0.35em] text-red-700">RedLion Project Desk</p>
      <h1 class="mt-4 text-4xl font-extrabold text-slate-950 sm:text-5xl">Project Posting Form</h1>
      <p class="mx-auto mt-4 max-w-2xl text-lg leading-8 text-slate-600">
        Review and complete the project details below before publishing to your official portfolio.
      </p>
    </div>

    <div class="relative z-10 grid items-start gap-8 px-6 pb-8 md:grid-cols-[minmax(0,1.45fr)_280px] lg:grid-cols-[minmax(0,1.45fr)_320px] lg:px-10 xl:grid-cols-[minmax(0,1.55fr)_360px]">
      <div class="overflow-hidden rounded-[30px] bg-white shadow-2xl ring-1 ring-slate-200">
        <div class="bg-gradient-to-r from-red-700 via-red-800 to-slate-950 px-7 py-6 text-white sm:px-9">
          <p class="text-xs font-black uppercase tracking-[0.3em] text-red-100">Project Application</p>
          <h2 class="mt-2 text-2xl font-extrabold">Project Information</h2>
          <p class="mt-2 max-w-2xl text-sm leading-6 text-red-100">
            Complete the required details for project record creation and portfolio publishing.
          </p>
        </div>

        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-7 sm:p-9">
          @csrf

          <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-700 text-sm font-black text-white">01</span>
              <div>
                <h3 class="text-lg font-extrabold text-slate-950">Basic Details</h3>
                <p class="text-sm text-slate-500">Main project title and ownership information.</p>
              </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
              <div class="md:col-span-2">
                <label class="block text-sm font-bold text-slate-700">Project Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter project name"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-semibold shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500"
                       required>
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block text-sm font-bold text-slate-700">Owner Name</label>
                <input type="text"
                       name="owner_name"
                       value="{{ old('owner_name') }}"
                       placeholder="Enter owner name"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500">
                @error('owner_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block text-sm font-bold text-slate-700">Project Location</label>
                <input type="text"
                       name="location"
                       value="{{ old('location') }}"
                       placeholder="Enter project location (City, Province)"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500">
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-sm font-black text-white">02</span>
              <div>
                <h3 class="text-lg font-extrabold text-slate-950">Classification</h3>
                <p class="text-sm text-slate-500">Project year, current status, and image attachment.</p>
              </div>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
              <div>
                <label class="block text-sm font-bold text-slate-700">Project Year</label>
                <select name="project_year"
                        class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500">
                  @php $currentYear = now()->year; @endphp
                  @for($y = $currentYear; $y >= $currentYear - 10; $y--)
                    <option value="{{ $y }}" {{ old('project_year', $currentYear) == $y ? 'selected' : '' }}>
                      {{ $y }}
                    </option>
                  @endfor
                </select>
                <p class="mt-2 text-xs font-semibold text-slate-500">
                  Portfolio can still group by <span class="font-bold">created_at</span>.
                </p>
                @error('project_year') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block text-sm font-bold text-slate-700">Project Status</label>
                <select name="status"
                        class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500"
                        required>
                  <option value="Completed" {{ old('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                  <option value="Ongoing" {{ old('status') === 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                  <option value="Pending" {{ old('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="Cancelled" {{ old('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block text-sm font-bold text-slate-700">Upload Image</label>
                <input type="file"
                       name="image"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition file:mr-4 file:rounded-full file:border-0 file:bg-red-50 file:px-4 file:py-2 file:font-semibold file:text-red-700 hover:file:bg-red-100">
                @error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-sm font-black text-white">03</span>
              <div>
                <h3 class="text-lg font-extrabold text-slate-950">Timeline</h3>
                <p class="text-sm text-slate-500">Project schedule and completion period.</p>
              </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-sm font-bold text-slate-700">Date Started</label>
                <input type="date"
                       name="date_started"
                       value="{{ old('date_started') }}"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500">
                @error('date_started') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block text-sm font-bold text-slate-700">Date Completed</label>
                <input type="date"
                       name="date_completed"
                       value="{{ old('date_completed') }}"
                       class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500">
                <p class="mt-2 text-xs font-semibold text-slate-500">
                  Tip: fill this if status is <span class="font-bold">Completed</span>.
                </p>
                @error('date_completed') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-sm font-black text-white">04</span>
              <div>
                <h3 class="text-lg font-extrabold text-slate-950">Description</h3>
                <p class="text-sm text-slate-500">Narrative summary of the project details.</p>
              </div>
            </div>

            <div>
              <label class="block text-sm font-bold text-slate-700">Project Description</label>
              <textarea name="description"
                        rows="6"
                        placeholder="Describe the project"
                        class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 shadow-sm transition focus:border-red-500 focus:bg-white focus:ring-red-500"
                        required>{{ old('description') }}</textarea>
              @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
          </div>

          <div class="flex flex-col gap-4 rounded-2xl border border-red-100 bg-red-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm font-semibold leading-6 text-red-900">
              Please review all project details before submitting the portfolio entry.
            </p>
            <button type="submit"
                    class="inline-flex justify-center rounded-xl bg-red-700 px-6 py-3.5 font-extrabold text-white shadow-lg shadow-red-700/20 transition hover:-translate-y-0.5 hover:bg-red-800">
              Post Project
            </button>
          </div>
        </form>
      </div>

      <aside class="space-y-8 rounded-[32px] bg-slate-950 p-8 text-white shadow-2xl md:sticky md:top-8 sm:p-10">
        <div class="space-y-4">
          <div>
            <h2 class="text-3xl font-extrabold">Why Post Project?</h2>
            <p class="text-slate-300">
              Build a stronger company portfolio with complete, credible, and presentation-ready project entries.
            </p>
          </div>

          <div class="space-y-4">
            <div class="flex items-start gap-4 rounded-3xl bg-red-950/70 p-5">
              <div class="mt-1 flex h-10 w-10 items-center justify-center rounded-2xl bg-red-500 text-white">&check;</div>
              <div>
                <h3 class="font-semibold">Professional Record</h3>
                <p class="text-slate-300">Keeps your project portfolio structured and polished.</p>
              </div>
            </div>

            <div class="flex items-start gap-4 rounded-3xl bg-red-950/70 p-5">
              <div class="mt-1 flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500 text-white">&check;</div>
              <div>
                <h3 class="font-semibold">Easy Monitoring</h3>
                <p class="text-slate-300">Track status, schedule, and completion timeline with consistency.</p>
              </div>
            </div>

            <div class="flex items-start gap-4 rounded-3xl bg-red-950/70 p-5">
              <div class="mt-1 flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-500 text-white">&check;</div>
              <div>
                <h3 class="font-semibold">Presentation Ready</h3>
                <p class="text-slate-300">Good entries make the company look more credible to clients and partners.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
          <h3 class="text-xl font-bold">Project Posting Guide</h3>
          <p class="mt-3 text-slate-300">Prepare the essential details before creating a project record.</p>
          <div class="mt-4 space-y-2 text-sm text-slate-300">
            <p>Project title and owner name</p>
            <p>Project location and status</p>
            <p>Date started and completion date</p>
            <p>Strong project description and image</p>
          </div>
        </div>
      </aside>
    </div>
  </div>
</div>
@endsection
