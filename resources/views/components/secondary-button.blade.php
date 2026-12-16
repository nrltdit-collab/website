<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-bold text-xs text-navy-950 shadow-xs hover:bg-slate-50 active:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-royal-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
