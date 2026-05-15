<link href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" rel="stylesheet">
<script src="//unpkg.com/alpinejs" defer></script>

<nav x-data="{ open: false }" class="relative z-50">
  @php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $latestUnreadNotifications = auth()->user()
        ->unreadNotifications()
        ->latest()
        ->take(5)
        ->get();
  @endphp

  <div class="lg:hidden sticky top-0">
    <div class="absolute inset-0 backdrop-blur-xl border-b border-red-900/20 shadow-[0_12px_35px_rgba(127,29,29,0.14)]"
         style="bg-500;"></div>
    <div class="absolute top-0 left-10 w-40 h-40 bg-red-200/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-0 right-10 w-48 h-48 bg-rose-200/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative px-4 sm:px-6">
      <div class="flex justify-between items-center h-20">
        <a href="{{ route('dashboard') }}" class="group flex items-center">
          <div class="relative">
            <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-red-500/45 via-red-400/30 to-rose-300/20 blur-md opacity-30 group-hover:opacity-45 transition"></div>
            <div class="relative w-14 h-14 rounded-2xl bg-white border border-red-100 shadow-lg flex items-center justify-center overflow-hidden">
              <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}" class="w-11 h-11 object-contain" alt="Logo">
            </div>
          </div>
        </a>

        <div class="flex items-center gap-3">
          <div x-data="{ notifOpen: false }" class="relative hidden sm:block">
            <button
              @click="notifOpen = !notifOpen"
              class="relative h-11 w-11 rounded-2xl bg-white/80 border border-red-100 shadow-sm flex items-center justify-center text-gray-600 hover:text-red-600 hover:shadow-md hover:-translate-y-0.5 transition duration-200"
              aria-label="Notifications"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405C18.21 15.21 18 14.702 18 14.172V11
                  a6.002 6.002 0 00-4-5.659V4
                  a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.172
                  c0 .53-.21 1.038-.595 1.423L4 17h5m6 0
                  v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>

              @if($unreadCount > 0)
                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-[20px] px-1.5 text-[10px] font-extrabold text-white bg-gradient-to-r from-red-500 to-rose-500 rounded-full ring-2 ring-white shadow">
                  {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
              @endif
            </button>

            <div
              x-show="notifOpen"
              @click.away="notifOpen = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 transform translate-y-2 scale-95"
              x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
              x-transition:leave-end="opacity-0 transform translate-y-2 scale-95"
              class="absolute right-0 mt-4 w-[24rem] rounded-3xl border border-red-100 bg-white/95 backdrop-blur-xl shadow-[0_25px_60px_rgba(0,0,0,0.15)] overflow-hidden"
              style="display:none;"
            >
              <div class="px-5 py-4 border-b border-red-100 bg-gradient-to-r from-red-50/90 via-rose-50/85 to-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-11 h-11 rounded-2xl bg-white shadow-sm border border-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.172V11
                        a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341
                        C7.67 6.165 6 8.388 6 11v3.172c0 .53-.21 1.038-.595 1.423L4 17h5" />
                    </svg>
                  </div>
                  <div>
                    <div class="text-sm font-extrabold text-gray-900">Notifications</div>
                    <div class="text-xs text-gray-500">
                      @if($unreadCount > 0)
                        You have {{ $unreadCount }} unread message(s)
                      @else
                        You&rsquo;re all caught up
                      @endif
                    </div>
                  </div>
                </div>

                @if($unreadCount > 0)
                  <a href="{{ route('notifications.index') }}"
                     class="text-xs font-bold text-red-600 hover:text-red-700">
                    View all
                  </a>
                @endif
              </div>

              <div class="max-h-80 overflow-y-auto">
                @forelse($latestUnreadNotifications as $notification)
                  <a href="{{ route('notifications.show', $notification->id) }}"
                     class="group block px-5 py-4 border-b border-gray-100 hover:bg-red-50/50 transition">
                    <div class="flex gap-3">
                      <div class="flex-shrink-0">
                        <div class="w-11 h-11 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center">
                          <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                          </svg>
                        </div>
                      </div>

                      <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                          <p class="text-sm font-bold text-gray-900 truncate">
                            {{ $notification->data['title'] ?? ($notification->data['sender_name'] ?? 'New Notification') }}
                          </p>
                          <span class="mt-1 w-2.5 h-2.5 rounded-full bg-red-500 flex-shrink-0"></span>
                        </div>

                        <p class="mt-1 text-sm text-gray-600 leading-snug line-clamp-2">
                          {{ $notification->data['message'] ?? 'You have a new notification.' }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                          {{ optional($notification->created_at)->diffForHumans() }}
                        </p>
                      </div>
                    </div>
                  </a>
                @empty
                  <div class="px-6 py-12 text-center">
                    <div class="mx-auto w-14 h-14 rounded-full bg-red-50 border border-red-100 flex items-center justify-center">
                      <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.172V11
                          a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341
                          C7.67 6.165 6 8.388 6 11v3.172c0 .53-.21 1.038-.595 1.423L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                      </svg>
                    </div>
                    <div class="mt-4 text-sm font-bold text-gray-900">No notifications</div>
                    <div class="mt-1 text-sm text-gray-500">You don&rsquo;t have any unread messages right now.</div>
                  </div>
                @endforelse
              </div>

              <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('notifications.index') }}"
                   class="text-sm font-bold text-red-600 hover:text-red-700">
                  View all messages
                </a>

                @if($unreadCount > 0)
                  <form method="POST" action="{{ route('notifications.markAllRead') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-gray-600 hover:text-gray-800">
                      Mark all as read
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>

          <button @click="open = !open"
                  class="h-11 w-11 rounded-2xl bg-white/80 border border-red-100 shadow-sm flex items-center justify-center text-gray-600 hover:text-red-600 hover:shadow-md transition">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden relative border-t border-red-100 bg-gradient-to-b from-white/95 via-red-50/70 to-rose-50/75 backdrop-blur-xl shadow-lg">
      <div class="px-4 py-4 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="mobile-link {{ request()->routeIs('dashboard') ? 'mobile-link-active' : 'mobile-link-inactive' }}">
          Dashboard
        </a>

        <a href="{{ route('projects.create') }}"
           class="mobile-link {{ request()->routeIs('projects.create') ? 'mobile-link-active' : 'mobile-link-inactive' }}">
          Post
        </a>

        <a href="{{ route('services.index') }}"
           class="mobile-link {{ request()->routeIs('services.*') ? 'mobile-link-active' : 'mobile-link-inactive' }}">
          Services
        </a>

        <a href="{{ route('projects.staff') }}"
           class="mobile-link {{ request()->routeIs('projects.staff') ? 'mobile-link-active' : 'mobile-link-inactive' }}">
          Staff
        </a>
      </div>

      <div class="border-t border-red-100 px-4 py-4">
        @auth
          <div class="font-bold text-gray-900">{{ auth()->user()->name }}</div>
          <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
        @endauth

        <div class="mt-4 space-y-2">
          <a href="{{ route('profile.edit') }}" class="mobile-link mobile-link-inactive">
            Profile
          </a>

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); this.closest('form').submit();"
               class="mobile-link mobile-link-inactive">
              Log Out
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>

  <aside class="hidden lg:flex fixed inset-y-0 left-0 w-72 p-5">
    <div class="relative flex h-full w-full flex-col overflow-visible rounded-[2rem] border border-red-900/20 backdrop-blur-xl shadow-[0_25px_60px_rgba(127,29,29,0.16)]"
         style="background-color:#B12B2B;">
      <div class="absolute -top-8 left-8 h-32 w-32 rounded-full bg-red-300/30 blur-3xl pointer-events-none"></div>
      <div class="absolute bottom-10 right-4 h-40 w-40 rounded-full bg-rose-300/25 blur-3xl pointer-events-none"></div>

      <div class="relative flex flex-col h-full px-5 py-6">
        <a href="{{ route('dashboard') }}" class="group flex items-center justify-center">
          <div class="relative">
            <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-red-500/45 via-red-400/30 to-rose-300/20 blur-md opacity-30 group-hover:opacity-45 transition"></div>
            <div class="relative w-16 h-16 rounded-2xl bg-white border border-red-100 shadow-lg flex items-center justify-center overflow-hidden">
              <img src="{{ asset('images/REDLION LOGO REGULAR.png') }}" class="w-12 h-12 object-contain" alt="Logo">
            </div>
          </div>
        </a>

        <div class="mt-8 rounded-3xl border border-red-200/80 bg-gradient-to-b from-red-50/85 to-red-50/55 p-3 shadow-[0_18px_40px_rgba(239,68,68,0.08)] backdrop-blur-sm">
          <div class="text-xs font-bold uppercase tracking-[0.2em] text-black-600/90 px-3 pb-2">Navigation</div>

          <div class="space-y-2">
            <a href="{{ route('dashboard') }}"
               class="nav-pill {{ request()->routeIs('dashboard') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
              Dashboard
            </a>

            <a href="{{ route('projects.create') }}"
               class="nav-pill {{ request()->routeIs('projects.create') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
              Post
            </a>

            <a href="{{ route('services.index') }}"
               class="nav-pill {{ request()->routeIs('services.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
              Services
            </a>

            <a href="{{ route('projects.staff') }}"
               class="nav-pill {{ request()->routeIs('projects.staff') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
              Staff
            </a>
          </div>
        </div>

        <div class="mt-6">
          <div x-data="{ notifOpen: false }" class="relative">
            <button
              @click="notifOpen = !notifOpen"
              class="sidebar-action-button"
            >
              <span class="flex items-center gap-3">
                <span class="relative flex h-11 w-11 items-center justify-center rounded-2xl bg-red-50 border border-red-100">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405C18.21 15.21 18 14.702 18 14.172V11
                      a6.002 6.002 0 00-4-5.659V4
                      a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.172
                      c0 .53-.21 1.038-.595 1.423L4 17h5m6 0
                      v1a3 3 0 11-6 0v-1m6 0H9" />
                  </svg>

                  @if($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-[20px] px-1.5 text-[10px] font-extrabold text-white bg-gradient-to-r from-red-500 to-rose-500 rounded-full ring-2 ring-white shadow">
                      {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                  @endif
                </span>

                <span class="text-left">
                  <span class="block text-sm font-bold text-gray-900">Notifications</span>
                  <span class="block text-xs text-gray-500">
                    {{ $unreadCount > 0 ? $unreadCount . ' unread message(s)' : 'No new messages' }}
                  </span>
                </span>
              </span>

              <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
              </svg>
            </button>

            <div
              x-show="notifOpen"
              @click.away="notifOpen = false"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-x-3 scale-95"
              x-transition:enter-end="opacity-100 translate-x-0 scale-100"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-x-0 scale-100"
              x-transition:leave-end="opacity-0 translate-x-3 scale-95"
              class="absolute left-full top-0 ml-4 w-[24rem] rounded-3xl border border-red-100 bg-white/95 backdrop-blur-xl shadow-[0_25px_60px_rgba(0,0,0,0.15)] overflow-hidden z-50"
              style="display:none;"
            >
              <div class="px-5 py-4 border-b border-red-100 bg-gradient-to-r from-red-50/90 via-rose-50/85 to-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-11 h-11 rounded-2xl bg-white shadow-sm border border-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.172V11
                        a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341
                        C7.67 6.165 6 8.388 6 11v3.172c0 .53-.21 1.038-.595 1.423L4 17h5" />
                    </svg>
                  </div>
                  <div>
                    <div class="text-sm font-extrabold text-gray-900">Notifications</div>
                    <div class="text-xs text-gray-500">
                      @if($unreadCount > 0)
                        You have {{ $unreadCount }} unread message(s)
                      @else
                        You&rsquo;re all caught up
                      @endif
                    </div>
                  </div>
                </div>

                @if($unreadCount > 0)
                  <a href="{{ route('notifications.index') }}"
                     class="text-xs font-bold text-red-600 hover:text-red-700">
                    View all
                  </a>
                @endif
              </div>

              <div class="max-h-80 overflow-y-auto">
                @forelse($latestUnreadNotifications as $notification)
                  <a href="{{ route('notifications.show', $notification->id) }}"
                     class="group block px-5 py-4 border-b border-gray-100 hover:bg-red-50/50 transition">
                    <div class="flex gap-3">
                      <div class="flex-shrink-0">
                        <div class="w-11 h-11 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center">
                          <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                          </svg>
                        </div>
                      </div>

                      <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                          <p class="text-sm font-bold text-gray-900 truncate">
                            {{ $notification->data['title'] ?? ($notification->data['sender_name'] ?? 'New Notification') }}
                          </p>
                          <span class="mt-1 w-2.5 h-2.5 rounded-full bg-red-500 flex-shrink-0"></span>
                        </div>

                        <p class="mt-1 text-sm text-gray-600 leading-snug line-clamp-2">
                          {{ $notification->data['message'] ?? 'You have a new notification.' }}
                        </p>

                        <p class="mt-2 text-xs text-gray-400">
                          {{ optional($notification->created_at)->diffForHumans() }}
                        </p>
                      </div>
                    </div>
                  </a>
                @empty
                  <div class="px-6 py-12 text-center">
                    <div class="mx-auto w-14 h-14 rounded-full bg-red-50 border border-red-100 flex items-center justify-center">
                      <svg class="w-6 h-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.172V11
                          a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341
                          C7.67 6.165 6 8.388 6 11v3.172c0 .53-.21 1.038-.595 1.423L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                      </svg>
                    </div>
                    <div class="mt-4 text-sm font-bold text-gray-900">No notifications</div>
                    <div class="mt-1 text-sm text-gray-500">You don&rsquo;t have any unread messages right now.</div>
                  </div>
                @endforelse
              </div>

              <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('notifications.index') }}"
                   class="text-sm font-bold text-red-600 hover:text-red-700">
                  View all messages
                </a>

                @if($unreadCount > 0)
                  <form method="POST" action="{{ route('notifications.markAllRead') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-gray-600 hover:text-gray-800">
                      Mark all as read
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        </div>

        <div class="mt-auto pt-6">
          <div x-data="{ userOpen: false }" class="relative" @click.outside="userOpen = false">
            <button @click="userOpen = !userOpen" class="sidebar-action-button">
              <span class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-500 to-rose-400 text-white flex items-center justify-center font-bold shadow">
                  {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>

                <span class="text-left">
                  <span class="block text-sm font-bold text-gray-900 leading-tight">@auth {{ auth()->user()->name }} @endauth</span>
                  <span class="block text-xs text-gray-500 leading-tight">Administrator</span>
                </span>
              </span>

              <svg class="w-4 h-4 text-gray-400 transition" :class="{ 'rotate-180 text-red-500': userOpen }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
              </svg>
            </button>

            <div
              x-show="userOpen"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-2 scale-95"
              x-transition:enter-end="opacity-100 translate-y-0 scale-100"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0 scale-100"
              x-transition:leave-end="opacity-0 translate-y-2 scale-95"
              class="user-dropup-menu absolute z-50 w-56 overflow-hidden rounded-2xl border border-red-100 bg-white shadow-[0_20px_45px_rgba(15,23,42,0.16)]"
              style="display:none;"
            >
              <div class="px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-red-50/90 via-rose-50/85 to-white">
                <div class="text-sm font-bold text-gray-900">@auth {{ auth()->user()->name }} @endauth</div>
                <div class="text-xs text-gray-500">@auth {{ auth()->user()->email }} @endauth</div>
              </div>

              <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>

              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                  Log Out
                </x-dropdown-link>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </aside>
</nav>

<style>
  .line-clamp-2{
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;
  }

  .nav-pill{
    display:flex;
    align-items:center;
    justify-content:flex-start;
    width:100%;
    padding:.95rem 1rem;
    border-radius:1rem;
    font-size:.95rem;
    font-weight:700;
    transition:all .25s ease;
  }

  .nav-pill-active{
    background: linear-gradient(135deg, rgba(239,68,68,.96), rgba(244,63,94,.82), rgba(251,113,133,.72));
    color:#fff;
    box-shadow:0 10px 22px rgba(239,68,68,0.18);
  }

  .nav-pill-inactive{
    color:#4b5563;
    background:#fff;
    border:1px solid rgba(254, 202, 202, .8);
  }

  .nav-pill-inactive:hover{
    color:#dc2626;
    background:#fff5f5;
  }

  .mobile-link{
    display:block;
    width:100%;
    padding:.9rem 1rem;
    border-radius:1rem;
    font-size:.95rem;
    font-weight:700;
    transition:all .25s ease;
  }

  .mobile-link-active{
    background: linear-gradient(135deg, rgba(239,68,68,.96), rgba(244,63,94,.82), rgba(251,113,133,.72));
    color:#fff;
    box-shadow:0 10px 22px rgba(239,68,68,0.18);
  }

  .mobile-link-inactive{
    background:#fff;
    color:#374151;
    border:1px solid rgba(254, 202, 202, .8);
  }

  .mobile-link-inactive:hover{
    background:#fff5f5;
    color:#dc2626;
  }

  .sidebar-action-button{
    display:flex;
    align-items:center;
    justify-content:space-between;
    width:100%;
    gap:1rem;
    padding:1rem;
    border-radius:1.5rem;
    border:1px solid rgba(254, 202, 202, .78);
    background:linear-gradient(135deg, rgba(255,255,255,.88), rgba(254,242,242,.80), rgba(255,255,255,.86));
    box-shadow:0 10px 25px rgba(127, 29, 29, 0.05);
    transition:all .25s ease;
  }

  .sidebar-action-button:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(239,68,68,.08);
    border-color:rgba(252, 165, 165, .85);
  }

  .user-dropup-menu{
    right:0;
    bottom:calc(100% + 0.75rem);
  }
</style>
