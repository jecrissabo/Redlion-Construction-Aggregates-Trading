@extends('layouts.app')

@section('content')

<script src="//unpkg.com/alpinejs" defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-neutral-950 dark:via-neutral-950 dark:to-black relative overflow-hidden">

  {{-- BACKGROUND --}}
  <div class="absolute -top-56 -left-56 w-[720px] h-[720px] bg-blue-500/15 blur-[180px] rounded-full animate-floatSlow"></div>
  <div class="absolute -bottom-64 -right-56 w-[760px] h-[760px] bg-fuchsia-500/10 blur-[210px] rounded-full animate-floatSlow2"></div>

  <div class="relative max-w-5xl mx-auto px-4 py-10">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white">Messages</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Your latest notifications</p>
      </div>

      {{-- DELETE ALL --}}
      <div x-data="{ openDeleteAll:false }">
        <button type="button"
                @click="openDeleteAll=true"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl font-extrabold text-xs
                       border border-rose-200/70 dark:border-rose-500/20
                       bg-rose-50/70 dark:bg-rose-500/10
                       text-rose-700 dark:text-rose-300
                       shadow-sm hover:shadow-lg hover:-translate-y-[1px]
                       transition active:scale-95">
          <i class="fa-solid fa-trash-can"></i>
          Delete All
        </button>

        {{-- MODAL --}}
        <div x-show="openDeleteAll"
             x-transition.opacity.duration.200ms
             class="fixed inset-0 flex items-center justify-center z-50"
             style="display:none;">

          <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
               @click="openDeleteAll=false"></div>

          <div x-transition.scale.duration.200ms
               class="relative w-[380px] rounded-3xl
                      bg-white dark:bg-neutral-900
                      border border-slate-200 dark:border-white/10
                      shadow-2xl p-8 text-center">

            <div class="mx-auto mb-4 w-12 h-12 rounded-2xl
                        bg-rose-100 dark:bg-rose-500/10
                        flex items-center justify-center">
              <i class="fa-solid fa-triangle-exclamation text-rose-600 dark:text-rose-400 text-lg"></i>
            </div>

            <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">
              Delete All Notifications?
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
              This action cannot be undone.
            </p>

            <div class="mt-6 flex justify-center gap-4">
              <button type="button"
                      @click="openDeleteAll=false"
                      class="px-5 py-2.5 rounded-xl
                             border border-slate-300 dark:border-white/10
                             bg-white dark:bg-white/5
                             text-slate-700 dark:text-slate-200
                             hover:bg-slate-100 dark:hover:bg-white/10
                             transition font-medium">
                Cancel
              </button>

              <form action="{{ route('notifications.destroyAll') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl
                               bg-rose-500 hover:bg-rose-600
                               text-white font-semibold
                               shadow-md hover:shadow-lg
                               transition active:scale-95">
                  Yes, Delete All
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>

    {{-- SUCCESS TOAST --}}
    @if(session('success'))
      <div x-data="{ show: true }"
           x-init="setTimeout(() => show = false, 2400)"
           x-show="show"
           x-transition.opacity.duration.250ms
           class="mb-5 rounded-2xl border border-emerald-200/70 dark:border-emerald-400/20
                  bg-emerald-50/80 dark:bg-emerald-500/10
                  px-5 py-4 shadow-sm">
        <div class="flex items-start gap-3">
          <div class="w-9 h-9 rounded-xl bg-emerald-600/10 text-emerald-700 dark:text-emerald-300
                      flex items-center justify-center border border-emerald-200/60 dark:border-emerald-400/20">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <div class="flex-1">
            <p class="font-extrabold text-slate-900 dark:text-white text-sm">Done</p>
            <p class="text-sm text-emerald-800/90 dark:text-emerald-200/90">{{ session('success') }}</p>
          </div>
          <button @click="show=false"
                  class="w-9 h-9 rounded-xl border border-emerald-200/60 dark:border-emerald-400/20
                         hover:bg-emerald-100/60 dark:hover:bg-emerald-500/10 transition">
            ✕
          </button>
        </div>
      </div>
    @endif

    {{-- CARD --}}
    <div class="rounded-3xl border border-slate-200/60 dark:border-white/10 bg-white/70 dark:bg-white/5 backdrop-blur-2xl shadow-xl overflow-hidden">
      <div class="h-[70vh] overflow-y-auto px-6 py-6 space-y-4">

        @forelse($notifications as $notification)
          @php
            $sender = $notification->data['sender_name'] ?? 'Admin';
            $msg    = $notification->data['message'] ?? 'Notification';
          @endphp

          <a href="{{ route('notifications.show', $notification->id) }}"
             class="group relative block p-4 rounded-2xl
                    bg-white dark:bg-white/5 border border-slate-200/70 dark:border-white/10
                    hover:shadow-lg hover:-translate-y-[1px]
                    transition">

            <div class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500"
                 style="background: radial-gradient(900px circle at 10% 0%, rgba(59,130,246,.10), transparent 40%),
                                radial-gradient(900px circle at 100% 60%, rgba(168,85,247,.10), transparent 45%);">
            </div>

            <div class="relative flex justify-between items-start gap-4">

              <div class="min-w-0">
                <div class="font-bold text-sm text-slate-800 dark:text-white flex items-center gap-2">
                  <span class="truncate">{{ $sender }}</span>

                  @if(is_null($notification->read_at))
                    <span class="inline-flex items-center gap-1 text-[10px] font-extrabold
                                 px-2 py-0.5 rounded-full
                                 bg-blue-600/10 text-blue-700 dark:text-blue-300
                                 border border-blue-200/60 dark:border-blue-400/20">
                      <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                      NEW
                    </span>
                  @endif
                </div>

                <div class="text-sm text-slate-500 dark:text-slate-300 break-words mt-1 msg-clamp">
                  {{ $msg }}
                </div>

                <div class="text-xs text-slate-400 dark:text-slate-500 mt-2">
                  {{ $notification->created_at->diffForHumans() }}
                </div>
              </div>

              <div x-data="{ open:false }" class="shrink-0">
                <button type="button"
                        @click.prevent.stop="open=true"
                        class="w-9 h-9 rounded-xl flex items-center justify-center
                               border border-slate-200 dark:border-white/10
                               hover:bg-rose-50 dark:hover:bg-rose-500/10 transition">
                  <i class="fa-regular fa-trash-can text-rose-500"></i>
                </button>

                <div x-show="open"
                     x-transition.opacity.duration.200ms
                     class="fixed inset-0 flex items-center justify-center z-50"
                     style="display:none;"
                     @click.self="open=false">

                  <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

                  <div x-transition.scale.duration.200ms
                       class="relative bg-white dark:bg-neutral-900 rounded-2xl p-6 shadow-xl w-[320px]
                              border border-slate-200/70 dark:border-white/10">

                    <p class="font-extrabold text-slate-900 dark:text-white mb-1">Delete message?</p>
                    <p class="text-sm text-slate-500 dark:text-slate-300 mb-4">This action cannot be undone.</p>

                    <div class="flex justify-end gap-3">
                      <button type="button"
                              @click="open=false"
                              class="px-4 py-2 border border-slate-200 dark:border-white/10 rounded-xl
                                     bg-white dark:bg-white/5 hover:bg-slate-50 dark:hover:bg-white/10 transition">
                        Cancel
                      </button>

                      <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition active:scale-95">
                          Delete
                        </button>
                      </form>
                    </div>
                  </div>
                </div>

              </div>

            </div>
          </a>

        @empty
          <div class="text-center py-10 text-slate-500">No notifications</div>
        @endforelse

      </div>
    </div>

  </div>
</div>

<style>
@keyframes floatSlow { 0%,100%{transform:translate(0,0)} 50%{transform:translate(18px,14px)} }
@keyframes floatSlow2 { 0%,100%{transform:translate(0,0)} 50%{transform:translate(-16px,-12px)} }
.animate-floatSlow{animation:floatSlow 10s ease-in-out infinite}
.animate-floatSlow2{animation:floatSlow2 12s ease-in-out infinite}

.msg-clamp{
  display:-webkit-box;
  -webkit-box-orient:vertical;
  -webkit-line-clamp:2;
  overflow:hidden;
}
</style>

@endsection