<div class="d-inline-flex gap-1 p-1 bg-slate-100 rounded-3">
    @foreach ($tabs as $key => $label)
        <a href="{{ request()->url() }}?period={{ $key }}"
           class="px-3 py-1 rounded-2 small fw-semibold {{ $period === $key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500' }}">{{ $label }}</a>
    @endforeach
</div>
