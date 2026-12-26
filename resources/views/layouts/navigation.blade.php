<nav x-data="{ open: false }" class="bg-[#0F172A] border-b border-[#CBD5E1]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <i class="ti-ship text-xl text-[#00A8E8] fill-current"></i>
                    </a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                <a href="{{ route('dashboard')" class="text-[#CBD5E1] hover:text-[#00A8E8] text-sm font-medium transition-colors">
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard')" class="text-[#CBD5E1] block py-2 px-4 rounded hover:bg-[#1e293b] transition-colors">
                Dashboard
            </a>
        </div>
    </div>
</nav>