@extends('layouts.app')

@section('content')
<script src="//unpkg.com/alpinejs" defer></script>

<div class="min-h-screen bg-gray-50 dark:bg-neutral-950 py-12 px-4">
  <div class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Service Gallery</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
          Upload and manage service media by category.
        </p>
      </div>

      <a href="{{ url()->previous() }}"
         class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white dark:bg-neutral-900
                border border-gray-200 dark:border-white/10 text-gray-700 dark:text-gray-200
                hover:shadow-md transition">
        ← Back
      </a>
    </div>

    @php
      $cats = [
        'Design & Planning',
        'Office Buildings',
        'Interior Design',
      ];
      $default = old('service_type', $cats[0]);
    @endphp

    {{-- Upload Form --}}
    <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-gray-200/70 dark:border-white/10 overflow-hidden mb-8">
      <div class="p-4 sm:p-6 border-b border-gray-200/70 dark:border-white/10">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">Upload Service Media</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
          Choose a category, then upload an image. For <b>Interior Design</b>, you may upload an image or video.
        </p>
      </div>

      <form
        x-data="{ cat: '{{ old('service_type', $cats[0]) }}' }"
        action="{{ route('services.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="p-4 sm:p-6 space-y-5"
      >
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="md:col-span-1">
            <label class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">Service Category</label>
            <select
              name="service_type"
              required
              x-on:change="cat = $event.target.value"
              class="w-full p-3 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-neutral-950
                     text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 outline-none"
            >
              @foreach($cats as $c)
                <option value="{{ $c }}" {{ old('service_type') === $c ? 'selected' : '' }}>
                  {{ $c }}
                </option>
              @endforeach
            </select>
            @error('service_type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="md:col-span-2">
            <label class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">
              <span x-text="cat === 'Interior Design' ? 'Upload Media (Image/Video)' : 'Upload Image'"></span>
            </label>

            <input
              type="file"
              name="service_image"
              required
              :accept="cat === 'Interior Design'
  ? 'image/jpeg,image/png,image/webp,video/mp4'
  : 'image/jpeg,image/png,image/webp'"
              class="w-full p-3 rounded-xl border border-gray-300 dark:border-white/10 bg-white dark:bg-neutral-950
                     text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 outline-none"
            >

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2"
               x-text="cat === 'Interior Design'
                 ? 'Accepted: JPG / PNG / WEBP / MP4 / WEBM / OGG • Max: 200MB'
                  : 'Accepted: JPG / PNG / WEBP • Max: 2MB'">
            </p>

            @error('service_image') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex items-center justify-end">
          <button type="submit"
                  class="px-6 py-3 rounded-xl font-semibold text-white
                         bg-gradient-to-r from-red-600 to-pink-600 shadow-lg
                         hover:shadow-xl hover:scale-[1.02] transition">
            Upload Service
          </button>
        </div>
      </form>
    </div>

    {{-- Gallery --}}
    <div
      x-data="{
        active: '{{ $default }}',
        previewOpen: false,
        previewSrc: '',
        previewTitle: '',
        previewIsVideo: false,
        deleteOpen: false,
        deleteAction: '',
        closePreview() {
          if (this.$refs.previewVideo) {
            this.$refs.previewVideo.pause();
            this.$refs.previewVideo.removeAttribute('src');
            this.$refs.previewVideo.load();
          }
          this.previewOpen = false;
          this.previewSrc = '';
          this.previewTitle = '';
          this.previewIsVideo = false;
        },
        openPreview(src, title, isVideo = false) {
          this.closePreview();
          this.previewSrc = src;
          this.previewTitle = title;
          this.previewIsVideo = isVideo;
          this.previewOpen = true;

          this.$nextTick(() => {
            if (isVideo && this.$refs.previewVideo) {
              this.$refs.previewVideo.load();
              this.$refs.previewVideo.play().catch(() => {});
            }
          });
        }
      }"
      class="bg-white dark:bg-neutral-900 rounded-2xl shadow-xl border border-gray-200/70 dark:border-white/10 overflow-hidden"
    >

      {{-- Tabs --}}
      <div class="p-4 sm:p-6 border-b border-gray-200/70 dark:border-white/10">
        <div class="flex flex-wrap gap-2">
          @foreach($cats as $c)
            <button
              type="button"
              @click="active='{{ $c }}'"
              class="px-4 py-2 rounded-xl text-sm font-semibold transition border"
              :class="active === '{{ $c }}'
                ? 'bg-gradient-to-r from-red-600 to-pink-600 text-white border-transparent shadow'
                : 'bg-white dark:bg-neutral-900 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5'">
              {{ $c }}
            </button>
          @endforeach
        </div>
      </div>

      {{-- Content --}}
      <div class="p-4 sm:p-6">
        @foreach($cats as $c)
          <div x-show="active === '{{ $c }}'" x-transition.opacity.duration.200>
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $c }}</h2>
              <span class="text-xs text-gray-500 dark:text-gray-400">
                {{ ($services[$c] ?? collect())->count() }} item(s)
              </span>
            </div>

            @php $items = $services[$c] ?? collect(); @endphp

            @if($items->count() === 0)
              <div class="rounded-2xl border border-dashed border-gray-300 dark:border-white/10 p-10 text-center">
                <p class="text-gray-600 dark:text-gray-300 font-semibold">No uploads yet.</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                  Upload using the form above.
                </p>
              </div>
            @else
              <div class="overflow-x-auto rounded-2xl border border-gray-200 dark:border-white/10">
                <table class="w-full text-left">
                  <thead class="bg-gray-50 dark:bg-neutral-800 border-b border-gray-200 dark:border-white/10">
                    <tr>
                      <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Preview</th>
                      <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Category</th>
                      <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300">Uploaded</th>
                      <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-300 text-right">Action</th>
                    </tr>
                  </thead>

                  <tbody class="divide-y divide-gray-100 dark:divide-white/5 bg-white dark:bg-neutral-950">
                    @foreach($items as $service)
                      @php
                        $path = $service->media ?? $service->image;
                        $src  = $path ? asset('storage/'.$path) : '';
                        $isVideo = ($service->media_type ?? 'image') === 'video';
                      @endphp

                      <tr class="hover:bg-gray-50/70 dark:hover:bg-white/5 transition">
                        {{-- Preview --}}
                        <td class="px-4 py-3">
                          <button type="button"
                                  @click="openPreview('{{ $src }}', '{{ $service->service_type }}', {{ $isVideo ? 'true' : 'false' }})"
                                  class="w-20 h-14 rounded-lg overflow-hidden ring-1 ring-gray-200 dark:ring-white/10 shadow-sm bg-black relative">
                            @if($isVideo)
                              <div class="w-full h-full bg-gradient-to-br from-pink-600/40 via-slate-900 to-black flex items-center justify-center relative">
                                <div class="absolute inset-0 bg-black/25"></div>
                                <span class="relative w-8 h-8 rounded-full bg-white/15 border border-white/20 flex items-center justify-center">
                                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white ml-0.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M6.3 4.84A1 1 0 015 5.72v8.56a1 1 0 001.55.83l6.6-4.28a1 1 0 000-1.66l-6.6-4.33z" />
                                  </svg>
                                </span>
                              </div>
                            @else
                              <img src="{{ $src }}" alt="{{ $service->service_type }}" class="w-full h-full object-cover">
                            @endif
                          </button>
                        </td>

                        {{-- Category --}}
                        <td class="px-4 py-3">
                          <div class="font-semibold text-gray-900 dark:text-white">
                            {{ $service->service_type }}
                          </div>
                          <div class="text-xs text-gray-500 dark:text-gray-400">
                            ID: {{ $service->id }}
                            @if($isVideo)
                              <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-pink-100 text-pink-700 dark:bg-pink-500/10 dark:text-pink-200">
                                VIDEO
                              </span>
                            @else
                              <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-white/70">
                                IMAGE
                              </span>
                            @endif
                          </div>
                        </td>

                        {{-- Uploaded --}}
                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                          {{ optional($service->created_at)->format('M d, Y') }}
                          <div class="text-xs text-gray-400">
                            {{ optional($service->created_at)->format('h:i A') }}
                          </div>
                        </td>

                        {{-- Action --}}
                        <td class="px-4 py-3 text-right">
                          <button type="button"
                                  @click="
                                    deleteOpen=true;
                                    deleteAction='{{ route('services.destroy', $service->id) }}';
                                  "
                                  class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                                         bg-red-600 text-white hover:bg-red-700 transition shadow">
                            Delete
                          </button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        @endforeach
      </div>

      {{-- Delete Confirm Modal --}}
      <div x-show="deleteOpen" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="display:none;">
        <div class="absolute inset-0 bg-black/60" @click="deleteOpen=false"></div>

        <div class="relative w-full max-w-md bg-white dark:bg-neutral-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-white/10 overflow-hidden">
          <div class="p-5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-500/10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                </svg>
              </div>
              <div>
                <p class="font-bold text-gray-900 dark:text-white">Confirm Delete</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">This action cannot be undone.</p>
              </div>
            </div>

            <button @click="deleteOpen=false"
                    class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white text-2xl leading-none">
              &times;
            </button>
          </div>

          <div class="p-5">
            <p class="text-sm text-gray-600 dark:text-gray-300">
              Are you sure you want to delete this service upload?
            </p>

            <div class="mt-6 flex items-center justify-end gap-3">
              <button @click="deleteOpen=false"
                      class="px-4 py-2 rounded-xl border border-gray-300 dark:border-white/10
                             text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/5 transition">
                Cancel
              </button>

              <form :action="deleteAction" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 text-white hover:bg-red-700 transition shadow">
                  Yes, Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      {{-- Preview Modal --}}
      <div x-show="previewOpen" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="display:none;">
        <div class="absolute inset-0 bg-black/70" @click="closePreview()"></div>

        <div class="relative w-full max-w-4xl bg-white dark:bg-neutral-900 rounded-2xl overflow-hidden
                    shadow-2xl border border-white/10">
          <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-white/10">
            <p class="font-bold text-gray-900 dark:text-white" x-text="previewTitle"></p>
            <button @click="closePreview()"
                    class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white text-2xl leading-none">
              &times;
            </button>
          </div>

          <div class="p-4 bg-black">
            <template x-if="!previewIsVideo">
              <img :src="previewSrc" alt="Preview" class="w-full max-h-[75vh] object-contain rounded-xl">
            </template>

            <template x-if="previewIsVideo">
              <video
                x-ref="previewVideo"
                :src="previewSrc"
                class="w-full max-h-[75vh] rounded-xl bg-black"
                controls
                playsinline
                preload="metadata"
              ></video>
            </template>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection