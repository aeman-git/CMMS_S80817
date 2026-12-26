<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-mono bg-[#F8FAFC] antialiased min-h-screen">

        <!-- Top Branding Bar -->
        <div class="border-b border-[#CBD5E1] bg-[#0F172A] height-14">
            <div class="max-w-7xl mx-auto px-6 flex items-center justify-between height-full">
                <a href="{{ route('login') }}" class="flex items-center gap-2">
                    <i class="ti-ship text-xl text-[#00A8E8]"></i>
                    <span class="text-xl font-bold text-[#F8FAFC]">APERTURE LABORATORIES</span>
                </a>
                <div class="text-right">
                    <span class="text-xs text-slate-400/60">
                        MARITIME ASSET & MAINTENANCE DIVISION
                    </span>
                </div>
            </div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-[#00A8E8]" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>

        <!-- Footer Status -->
        <div class="border-t border-[#CBD5E1] bg-[#0F172A] text-xs text-slate-400/60 fixed bottom-0 left-0 right-0 height-12">
            <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
                GLaDOS Maintenance Sub-Routine v3.11: <span class="text-[#00A8E8] font-mono">NOMINAL</span>
            </div>
        </div>
    </body>
</html>