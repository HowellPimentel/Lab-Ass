<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased" style="font-family: 'Inter', sans-serif;">
    <div class="min-h-screen flex">
        {{-- Left panel — decorative gradient --}}
        <div
            class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-500">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 800 800" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="400" cy="400" r="350" fill="none" stroke="white" stroke-width="1" />
                    <circle cx="400" cy="400" r="280" fill="none" stroke="white" stroke-width="1" />
                    <circle cx="400" cy="400" r="210" fill="none" stroke="white" stroke-width="1" />
                    <circle cx="400" cy="400" r="140" fill="none" stroke="white" stroke-width="1" />
                </svg>
            </div>
            <div class="relative z-10 flex flex-col justify-center px-16 text-white">
                <h1 class="text-5xl font-bold leading-tight mb-6">Welcome back.</h1>
                <p class="text-lg text-indigo-100 leading-relaxed max-w-md">
                    Sign in to access your dashboard, manage your account, and stay connected.
                </p>
                <div class="mt-12 flex items-center gap-4">
                    <div class="flex -space-x-3">
                        <div
                            class="w-10 h-10 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center text-xs font-semibold">
                            JD</div>
                        <div
                            class="w-10 h-10 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center text-xs font-semibold">
                            AK</div>
                        <div
                            class="w-10 h-10 rounded-full bg-white/20 border-2 border-white/40 flex items-center justify-center text-xs font-semibold">
                            MR</div>
                    </div>
                    <p class="text-sm text-indigo-200">Join 1,000+ users already on board</p>
                </div>
            </div>
        </div>

        {{-- Right panel — form --}}
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center px-6 py-12 bg-gray-50 dark:bg-gray-950">
            <div class="w-full max-w-md">
                {{-- Logo --}}
                <div class="mb-8 flex justify-center lg:justify-start">
                    <a href="/" class="flex items-center gap-3 group">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:shadow-indigo-500/40 transition-shadow">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m4.5 12 7.5-7.5L19.5 12M5.25 11.25V20.25a.75.75 0 0 0 .75.75h3a.75.75 0 0 0 .75-.75v-4.5a.75.75 0 0 1 .75-.75h2.25a.75.75 0 0 1 .75.75v4.5c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75v-9" />
                            </svg>
                        </div>
                        <span
                            class="text-xl font-bold text-gray-900 dark:text-white">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>

                {{-- Form card --}}
                <div
                    class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl shadow-gray-200/50 dark:shadow-none dark:border dark:border-gray-800 p-8">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <p class="mt-8 text-center text-xs text-gray-400 dark:text-gray-600">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>