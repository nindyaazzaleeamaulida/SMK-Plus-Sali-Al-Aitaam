@props(['jenis' => 'info'])
@php
$gaya = [
    'ok' => ['bg-green-50 border-green-200 text-green-900', 'cek'],
    'peringatan' => ['bg-amber-50 border-amber-200 text-amber-900', 'peringatan'],
    'bahaya' => ['bg-red-50 border-red-200 text-red-900', 'peringatan'],
    'info' => ['bg-sky-50 border-sky-200 text-sky-900', 'info'],
][$jenis];
@endphp
<div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl border px-4 py-3 text-sm '.$gaya[0]]) }} role="status">
    <x-ikon :nama="$gaya[1]" kelas="size-5 mt-px" />
    <div class="flex-1 min-w-0">{{ $slot }}</div>
</div>
