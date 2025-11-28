<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl font-bold text-[#111] uppercase tracking-widest bg-white transition-transform transform hover:scale-105']) }} style="border:3px solid #000; box-shadow:5px 5px 0 #000;">
    {{ $slot }}
</button>
