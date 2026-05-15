<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reply to Admin • RedLion</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    html { scroll-behavior: smooth; }
  </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-neutral-950 via-neutral-900 to-black text-white">

  <div class="max-w-2xl mx-auto px-4 py-10">

    <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">

      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-2xl font-extrabold">Reply to Admin</h1>
          <p class="text-sm text-white/60 mt-1">Your message will be sent directly to RedLion Admin.</p>
        </div>

        <a href="#reply-form"
           class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 font-bold">
          Reply Now →
        </a>
      </div>

      @if(session('success'))
        <div class="mt-4 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 p-4">
          <div class="font-bold text-emerald-200">Sent!</div>
          <div class="text-sm text-emerald-100/90">{{ session('success') }}</div>
        </div>
      @endif

      <div class="mt-6 rounded-2xl border border-white/10 bg-black/30 p-4">
        <div class="text-xs tracking-widest font-extrabold text-red-300/90">ORIGINAL SUBJECT</div>
        <div class="mt-2 text-white/90">{{ $payload['subject'] ?? '—' }}</div>

        <div class="mt-4 text-xs tracking-widest font-extrabold text-red-300/90">ORIGINAL MESSAGE</div>
        <div class="mt-2 text-white/70 whitespace-pre-line">{{ $payload['original'] ?? '—' }}</div>
      </div>

      <div id="reply-form" class="mt-8">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 class="text-xl font-extrabold">Write your reply</h2>
            <p class="text-sm text-white/60 mt-1">We’ll send this to Admin. Your email will be used as Reply-To.</p>
          </div>

          <span class="shrink-0 inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold
                       border border-white/10 bg-white/5 text-white/70">
            INLINE FORM
          </span>
        </div>

        <form method="POST" action="{{ route('public.reply.send', $token) }}" class="mt-5 space-y-4">
          @csrf

          <div>
            <label class="text-sm font-bold text-white/80">Your Email</label>
            <input type="email" name="from_email" value="{{ old('from_email') }}"
                   class="mt-2 w-full px-4 py-3 rounded-2xl bg-white/5 border border-white/10 outline-none
                          focus:ring-4 focus:ring-red-500/20"
                   placeholder="you@example.com" required>
            @error('from_email')
              <p class="text-sm text-red-300 mt-2">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="text-sm font-bold text-white/80">Message</label>
            <textarea name="message" rows="7"
                      class="mt-2 w-full px-4 py-3 rounded-2xl bg-white/5 border border-white/10 outline-none
                             focus:ring-4 focus:ring-red-500/20"
                      placeholder="Type your reply..." required>{{ old('message') }}</textarea>
            @error('message')
              <p class="text-sm text-red-300 mt-2">{{ $message }}</p>
            @enderror
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
            <p class="text-xs text-white/50">
              Tip: Double-check your email before sending.
            </p>

            <button type="submit"
                    class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-gradient-to-r from-red-600 to-rose-600 hover:opacity-95 font-extrabold">
              Send to Admin →
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>

</body>
</html>