<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Shipyard CMMS') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.1.0/tabler-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-mono antialiased bg-[#F8FAFC] min-h-screen">

<div class="flex min-h-screen bg-[#F8FAFC]">

    <!-- Left Sidebar -->
    <div class="w-64 shrink-0 bg-[#0F172A] border-r border-[#CBD5E1]">
        <!-- Top Brand/Area -->
        <div class="flex h-16 items-center justify-between px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <svg class="text-[00A8E8] mx-2 opacity-80" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1C5.94 1 1 5.94 1 12s4.94 11 11 11 11-4.94 11-11S18.06 1 12 1zm0 2C7.01 2 2 7.01 2 12s5.01 10 11 10-5.99-10-11-10S2 9.01 2 12zM4.98 17L7 20.02L15 6.95L17 8.96L13.99 15.97L4.98 17zM15 13L13.99 15.97L7 20.02L5 16.96L3.01 12L5 7.04L7 3.98L13.99 9.95L15 13z"/>
                </svg>
                <span class="text-xl font-bold text-[#F8FAFC]">APERTURE LABORATORIES</span>
            </a>
            <div class="text-right">
                <span class="text-xs text-slate-400/60">
                    MARITIME ASSET & MAINTENANCE DIVISION
                </span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-[#CBD5E1] bg-[#0F172A] hover:bg-[#1e293b] transition-colors">
                <i class="ti-home mr-2"></i> Dashboard
            </a>

            <a href="{{ route('vessels.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-[#CBD5E1] bg-[#0F172A] hover:bg-[#1e293b] transition-colors">
                <i class="ti-folder mr-2"></i> Vessels & Equipment
            </a>

            <a href="{{ route('work-orders.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-[#CBD5E1] bg-[#0F172A] hover:bg-[#1e293b] transition-colors">
                <i class="ti-package mr-2"></i> Work Orders
            </a>

            <a href="{{ route('spare-parts.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-[#CBD5E1] bg-[#0F172A] hover:bg-[#1e293b] transition-colors">
                <i class="ti-package mr-2"></i> Spare Parts
            </a>

            <!-- Logout form at bottom of sidebar -->
            <div class="mt-8 pt-6 border-t border-slate-800/50">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm text-[#FF6B00] hover:text-[#FF8050]">
                        <i class="ti-logout mr-2 align-middle"></i> Log Out
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 p-8 overflow-x-auto">
        @include('cmms.partials.messages')

        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            @isset($header)
            <header class="mb-6 bg-[#F8FAFC] border-b border-[#CBD5E1] rounded p-4">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-[#0F172A]">{{ $header }}</h2>
                    @if(isset($subheader))
                    <p class="text-sm text-slate-500">{{ $subheader }}</p>
                    @endif
                </div>
            </header>
            @endisset
            @yield('content')
        </div>
    </div>
</div>

<!-- Footer Status Indicator -->
<div class="border-t border-[#CBD5E1] bg-[#0F172A] text-xs text-slate-400/60 fixed bottom-0 left-0 right-0 height-12">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
        <span>
            GLaDOS Maintenance Sub-Routine v3.11: <span class="text-[#00A8E8] font-mono">NOMINAL</span>
        </span>
        <span class="hidden sm:block text-right">
            <i class="ti-ship text-[#00A8E8] mr-1"></i>
            <a href="#" class="text-decoration-none text-[#CBD5E1] hover:text-[#00A8E8]" style="font-family: 'Figtree', sans-serif;">
                APERTURE LABORATORIES
            </a>
        </span>
    </div>
</div>

@scripts
@stack('scripts')
</body>
</html>