<button {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-primary hover:bg-primary-dark transition text-white px-10 py-4 rounded-xl font-bold text-sm shadow-xl shadow-primary/20 flex items-center justify-center']) }}>
    {{ $slot }}
</button>
