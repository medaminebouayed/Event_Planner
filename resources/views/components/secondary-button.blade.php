<button {{ $attributes->merge(['type' => 'button', 'class' => 'px-8 py-4 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-50 transition border border-gray-100']) }}>
    {{ $slot }}
</button>
