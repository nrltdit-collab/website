@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-bold text-slate-700']) }}>
    {{ $value ?? $slot }}
</label>
