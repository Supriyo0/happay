@props(['dark' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center ' . ($dark ? 'rounded-xl bg-white/95 px-2.5 py-1 shadow-sm' : '')]) }}>
    <img src="{{ asset('images/happay-logo.png') }}" alt="{{ config('app.name', 'Happy Pay') }} (Happay)" class="h-8 w-auto object-contain select-none">
</span>
