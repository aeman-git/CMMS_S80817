<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-[#CBD5E1] rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#00A8E8] focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>