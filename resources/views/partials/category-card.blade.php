<a href="{{ route('mcqs', $category->slug) }}" class="sc-card sc-card-link p-md">
    <span class="icon-tile {{ Ui::colorTone($category->color) }}"><i class="bi {{ Ui::icon($category->icon) }}"></i></span>
    <div class="mt-3 mb-0 fs-6 fw-bold text-slate-900 hover-brand">{{ $category->name }}</div>
    <p class="mt-2 mb-0 small text-slate-500 lh-relaxed line-clamp-2">{{ $category->description }}</p>
    <div class="mt-auto pt-3 d-flex align-items-center gap-2 small-xs fw-semibold text-slate-500">
        <span>{{ Ui::number($category->question_count ?? 0) }} Questions</span>
        <span class="dot"></span>
        <span>{{ $category->test_count ?? 0 }} Tests</span>
    </div>
</a>
