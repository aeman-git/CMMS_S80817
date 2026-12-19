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
<body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen">

<div class="flex min-h-screen bg-slate-950 text-slate-100">

    <!-- Left Sidebar -->
    <div class="w-64 shrink-0 bg-slate-900 border-r border-slate-800">
        <!-- Top Brand/Area -->
        <div class="flex h-16 items-center justify-between px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <i class="ti-ship text-xl text-cyan-400"></i>
                <span class="text-xl font-bold text-white">Shipyard CMMS</span>
            </a>
            <span class="text-xs text-slate-400">
                Logged in as <strong class="font-medium">{{ Auth::guard('web')->user()?->name ?? 'Guest' }}</strong>
            </span>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-white bg-slate-800 hover:bg-slate-800/80 transition-colors">
                <i class="ti-home mr-2"></i> Dashboard
            </a>

            <a href="{{ route('vessels.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-gray-200 hover:bg-slate-800/60 hover:text-white transition-colors">
                <i class="ti-folder mr-2"></i> Vessels & Equipment
            </a>

            <a href="{{ route('work-orders.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-gray-200 hover:bg-slate-800/60 hover:text-white transition-colors">
                <i class="ti-package mr-2"></i> Work Orders
            </a>

            <a href="{{ route('spare-parts.index') }}" class="block px-6 py-3 rounded-md text-sm font-medium text-gray-200 hover:bg-slate-800/60 hover:text-white transition-colors">
                <i class="ti-package mr-2"></i> Spare Parts
            </a>

            <!-- Logout form at bottom of sidebar -->
            <div class="mt-8 pt-6 border-t border-slate-800/50">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm text-red-400 hover:text-red-300">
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
            <header class="mb-6 bg-slate-800/50 backdrop-blur-sm p-4 rounded">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-slate-100">{{ $header }}</h2>
                    @if(isset($subheader))
                    <p class="text-sm text-slate-400">{{ $subheader }}</p>
                    @endif
                </div>
            </header>
            @endisset
            @yield('content')
        </div>
    </div>
</div>

@scripts
@stack('scripts')
</body>
</html>