@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8] focus:ring-2 focus:ring-[#00A8E8]/20 transition duration-150']) }}>