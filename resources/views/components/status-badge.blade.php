@php
    $status = trim(strip_tags($slot->toHtml()));
    $classes = match ($status) {
        'menunggu' => 'bg-amber-100 text-amber-900 ring-1 ring-amber-300',
        'dipinjam' => 'bg-sky-100 text-sky-900 ring-1 ring-sky-300',
        'ditolak' => 'bg-rose-100 text-rose-900 ring-1 ring-rose-300',
        'pengembalian' => 'bg-violet-100 text-violet-900 ring-1 ring-violet-300',
        'selesai' => 'bg-emerald-100 text-emerald-900 ring-1 ring-emerald-300',
        default => 'bg-slate-100 text-slate-800 ring-1 ring-slate-300',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ' . $classes]) }}>
    {{ ucfirst($status) }}
</span>
