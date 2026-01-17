@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300 shadow-sm']) }}>
