@props([
    'label',
    'value',
    'color' => 'text-blue-600',
])

<article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
    <p class="mt-3 text-3xl font-bold {{ $color }}">{{ $value }}</p>
</article>