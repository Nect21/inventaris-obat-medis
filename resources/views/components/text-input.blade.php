@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full pr-4 py-3 rounded-xl border-2 text-[#111] bg-white']) }} style="border-color:#000;">
