<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-royal-600 hover:bg-royal-500 active:bg-royal-700 border border-transparent rounded-xl font-bold text-xs text-white shadow-sm shadow-royal-600/25 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
