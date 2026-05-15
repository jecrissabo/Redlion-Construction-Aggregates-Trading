<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'redlion') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased">
        @include('layouts.loader')

        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 lg:pl-72">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="min-h-screen">
                @yield('content')
            </main>
        </div>

        {{-- ✅ VOICE WELCOME AFTER LOGIN --}}
        @if(session('welcome_voice'))
<script>
(function () {
    const name = @json(session('welcome_name', 'Admin'));

    function getGreeting() {
        const h = new Date().getHours();
        if (h < 12) return "Good morning";
        if (h < 18) return "Good afternoon";
        return "Good evening";
    }

    function speakWelcome() {
        if (!('speechSynthesis' in window)) return;

        const text = `Hello ${getGreeting()}. Welcome back ${name}.`;

        const utter = new SpeechSynthesisUtterance(text);

        // 🔥 Adjust tone for female style
        utter.rate = 0.95;   // softer
        utter.pitch = 1.2;   // slightly higher pitch (female tone)

        const voices = window.speechSynthesis.getVoices();

        // ✅ Try to find a FEMALE voice first
        const femaleVoice =
            voices.find(v =>
                /female|woman|girl|samantha|zira|google uk english female/i.test(v.name)
            ) ||
            voices.find(v => /en-US|en-GB|English/i.test(v.lang));

        if (femaleVoice) {
            utter.voice = femaleVoice;
        }

        window.speechSynthesis.cancel();
        window.speechSynthesis.speak(utter);
    }

    if (window.speechSynthesis.getVoices().length) {
        speakWelcome();
    } else {
        window.speechSynthesis.onvoiceschanged = () => speakWelcome();
    }

})();
</script>
@endif
    </body>
</html>
