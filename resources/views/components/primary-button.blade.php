<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-kerjaku-primary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider hover:bg-opacity-95 shadow-sm transition duration-150 transform hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kerjaku-primary']) }}>
    {{ $slot }}
</button>
