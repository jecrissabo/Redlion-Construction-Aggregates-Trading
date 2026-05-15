@extends('layouts.app')

@section('content')
@php
    $senderName = $notification->data['sender_name'] ?? 'Admin';
    $senderEmail = $notification->data['sender_email'] ?? ($notification->data['email'] ?? '');
    $senderPhone = $notification->data['phone'] ?? null;
    $inquiryType = $notification->data['inquiry_type'] ?? 'General Inquiry';
    $hasPhone = !empty($senderPhone);
    $initial = strtoupper(substr($senderName, 0, 1));
    $toValue = old('to', $senderEmail);
    $hasTo = !empty($toValue);
@endphp

<div class="min-h-screen bg-[#f4f5f7] px-4 py-8 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">
        @if(session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-white px-5 py-4 shadow-sm">
                <p class="font-black text-emerald-800">Reply sent</p>
                <p class="mt-1 text-sm text-emerald-700">{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-2xl border border-red-200 bg-white px-5 py-4 shadow-sm">
                <p class="font-black text-red-800">Please review the form</p>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-white px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.22em] text-red-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-red-600"></span>
                    Message Center
                </div>
                <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">
                    Inquiry Workspace
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Review the client message, verify contact details, and send one clean response through email and SMS.
                </p>
            </div>

            <a href="{{ route('notifications.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 shadow-sm transition hover:border-red-200 hover:text-red-700 hover:shadow-md">
                <span>&larr;</span>
                Back
            </a>
        </header>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_460px]">
            <main class="space-y-6">
                <section class="relative overflow-hidden rounded-[2rem] bg-slate-950 text-white shadow-[0_28px_80px_rgba(15,23,42,0.22)]">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-800 via-red-500 to-amber-300"></div>
                    <div class="absolute inset-0 opacity-25"
                         style="background-image: linear-gradient(rgba(255,255,255,0.09) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.09) 1px, transparent 1px); background-size: 44px 44px;"></div>

                    <div class="relative p-5 sm:p-7 lg:p-8">
                        <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="grid h-16 w-16 shrink-0 place-items-center rounded-3xl bg-white text-2xl font-black text-red-700 shadow-2xl">
                                    {{ $initial }}
                                </div>
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-[0.22em] text-red-200">From</p>
                                    <h2 class="mt-2 text-2xl font-black tracking-tight sm:text-3xl">{{ $senderName }}</h2>
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-bold text-white/70">
                                        <span class="rounded-full border border-white/10 bg-white/10 px-3 py-1">{{ $notification->created_at->diffForHumans() }}</span>
                                        <span class="rounded-full border border-white/10 bg-white/10 px-3 py-1">{{ $notification->created_at->format('F j, Y') }}</span>
                                        <span class="rounded-full border border-white/10 bg-white/10 px-3 py-1">{{ $notification->created_at->format('H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-red-300/20 bg-red-500/10 px-4 py-3 text-left md:text-right">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-200">Inquiry Type</p>
                                <p class="mt-1 text-sm font-black text-white">{{ $inquiryType }}</p>
                            </div>
                        </div>

                        <div class="mt-8 rounded-[1.5rem] border border-white/10 bg-white/[0.07] p-5 shadow-inner backdrop-blur">
                            <p class="text-[10px] font-black uppercase tracking-[0.22em] text-white/45">Client Message</p>
                            <div class="mt-4 rounded-2xl bg-white px-5 py-5 text-base leading-8 text-slate-900 shadow-xl">
                                <p class="whitespace-pre-line">{{ $notification->data['message'] ?? 'No message content' }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.07)]">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-red-50 text-red-700">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <p class="mt-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Email</p>
                        <p class="mt-2 break-all text-sm font-black text-slate-950">{{ $senderEmail ?: 'No email found' }}</p>
                    </div>

                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.07)]">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <p class="mt-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">SMS Number</p>
                        <p class="mt-2 break-all text-sm font-black text-slate-950">{{ $senderPhone ?: 'No phone found' }}</p>
                    </div>

                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.07)]">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <p class="mt-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Received</p>
                        <p class="mt-2 text-sm font-black text-slate-950">{{ $notification->created_at->format('F j, Y H:i') }}</p>
                    </div>
                </section>
            </main>

            <aside class="xl:sticky xl:top-6 xl:self-start">
                <section class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_28px_80px_rgba(15,23,42,0.14)]">
                    <div class="bg-gradient-to-r from-red-800 via-red-700 to-red-600 px-5 py-5 text-white sm:px-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.22em] text-red-100">Response Desk</p>
                                <h2 class="mt-2 text-2xl font-black tracking-tight">Send Reply</h2>
                                <p class="mt-2 text-sm leading-6 text-white/75">Email first, SMS included when a number exists.</p>
                            </div>
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-white text-sm font-black text-red-700 shadow-xl">RL</div>
                        </div>
                    </div>

                    <div class="space-y-4 p-5 sm:p-6">
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-1">
                            <div class="rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-800">
                                <span class="font-black">Inquiry:</span> {{ $inquiryType }}
                            </div>

                            @if($hasPhone)
                                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                                    SMS will also be sent to <span class="font-black">{{ $senderPhone }}</span>.
                                </div>
                            @else
                                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                                    No phone number found. Only email will be sent.
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('notifications.reply', $notification->id) }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label class="mb-1.5 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">To</label>
                                <input type="email" name="to" value="{{ $toValue }}" placeholder="client@email.com"
                                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-100 @error('to') border-red-500 @enderror"
                                       required>
                                @error('to')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs {{ $hasTo ? 'text-slate-500' : 'font-semibold text-amber-600' }}">
                                    {{ $hasTo ? 'Auto-filled from notification data. You can still edit it.' : 'No sender email found. Please type the recipient email.' }}
                                </p>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject', 'Re: ' . $inquiryType) }}" placeholder="Re: {{ $inquiryType }}"
                                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-100 @error('subject') border-red-500 @enderror"
                                       required>
                                @error('subject')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">Message</label>
                                <textarea name="message" rows="7" placeholder="Type your reply..."
                                          class="w-full resize-y rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium leading-6 text-slate-900 outline-none transition focus:border-red-500 focus:bg-white focus:ring-4 focus:ring-red-100 @error('message') border-red-500 @enderror"
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-500">This reply will use the same message for email and SMS.</p>
                            </div>

                            <div class="grid grid-cols-1 gap-3 pt-2 sm:grid-cols-2">
                                <a href="{{ route('notifications.index') }}"
                                   class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-black text-slate-700 transition hover:border-red-200 hover:text-red-700 hover:shadow-md">
                                    Cancel
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-red-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-red-200">
                                    Send Reply
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </aside>
        </div>

        <div class="flex justify-center">
            <a href="{{ route('notifications.index') }}"
               class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-red-200 hover:text-red-700 hover:shadow-md">
                <span>&larr;</span>
                Back to all messages
            </a>
        </div>
    </div>
</div>
@endsection
