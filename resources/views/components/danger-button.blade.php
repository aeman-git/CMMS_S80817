<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#FF6B00] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#FF8050] active:bg-[#FF5800] focus:outline-none focus:ring-2 focus:ring-[#FF6B00] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>