<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-xl font-bold text-white uppercase tracking-widest bg-red-600 transition-transform transform hover:scale-105']) }} style="border:3px solid #000; box-shadow:5px 5px 0 #000;">
    {{ $slot }}
</button>
