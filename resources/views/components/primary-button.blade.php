<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#00A8E8] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#0096D6] active:bg-[#0077AB] focus:outline-none focus:ring-2 focus:ring-[#00A8E8] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>