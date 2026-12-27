@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-cafe-accent focus:ring-cafe-accent rounded-md shadow-sm']) }}>
