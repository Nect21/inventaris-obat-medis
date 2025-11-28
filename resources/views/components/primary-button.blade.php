<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 rounded-xl font-bold text-[#111] uppercase tracking-widest transition-transform transform hover:scale-105']) }} style="background:#4A8FE7; border:3px solid #000; box-shadow:5px 5px 0 #000;">
    {{ $slot }}
</button>
