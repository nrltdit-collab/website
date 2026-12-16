@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200 bg-white text-navy-950 text-sm placeholder:text-slate-400 focus:border-royal-600 focus:ring-royal-600 rounded-xl shadow-xs transition']) }}>
