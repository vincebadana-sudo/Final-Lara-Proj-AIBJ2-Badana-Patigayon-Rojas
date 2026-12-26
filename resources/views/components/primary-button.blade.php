<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2.5 bg-cafe-button border border-transparent rounded-full font-semibold text-sm text-white hover:bg-cafe-brown focus:bg-cafe-brown active:bg-cafe-dark focus:outline-none focus:ring-2 focus:ring-cafe-accent focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
