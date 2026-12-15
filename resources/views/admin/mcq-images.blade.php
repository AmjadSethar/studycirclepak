@extends('layouts.admin')

@section('page-title', 'MCQ Images')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">MCQ Images</h1>
        <p class="page-sub">Branded MCQ images for Facebook groups that block links. Post the questions, then the answer key in the comments a few hours later.</p>
    </div>

    <form method="GET" action="{{ route('admin.mcq-images') }}" class="sc-card p-md d-flex flex-wrap align-items-end gap-3" data-no-loading>
        <div>
            <label class="form-label small fw-semibold" for="mi-exam">Exam</label>
            <select id="mi-exam" name="exam" class="form-select" style="min-width: 170px">
                <option value="">Any exam</option>
                @foreach ($exams as $e)
                    <option value="{{ $e->slug }}" @selected($exam?->slug === $e->slug)>{{ $e->shortName() }} ({{ number_format($e->tagged_count) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mi-category">Subject</label>
            <select id="mi-category" name="category" class="form-select" style="min-width: 220px">
                <option value="">All subjects (with an exam)</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected($category?->slug === $c->slug)>{{ $c->name }} ({{ number_format($c->question_count) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mi-count">Questions</label>
            <select id="mi-count" name="count" class="form-select">
                @foreach ([1, 3, 4, 5, 6, 8, 10] as $n)<option value="{{ $n }}" @selected($count === $n)>{{ $n }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mi-difficulty">Difficulty</label>
            <select id="mi-difficulty" name="difficulty" class="form-select">
                <option value="">Any</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $d)<option value="{{ $d }}" @selected($difficulty === $d)>{{ $d }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mi-layout">Layout</label>
            <select id="mi-layout" name="layout" class="form-select">
                @foreach (\App\Http\Controllers\Admin\McqImageController::LAYOUTS as $value => $layoutName)<option value="{{ $value }}" @selected($layout === $value)>{{ $layoutName }}</option>@endforeach
            </select>
        </div>
        <button class="btn btn-primary btn-md"><i class="bi bi-shuffle"></i> Generate new set</button>
    </form>

    @if ($questions->isEmpty())
        @include('partials.empty-state', ['icon' => 'image', 'title' => 'No questions found', 'description' => 'Try another subject or difficulty.'])
    @else
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-primary btn-md" id="mi-download-all"><i class="bi bi-download"></i> Download all images</button>
            <span class="small text-slate-500">Images are drawn in your browser; nothing is saved on the server.</span>
        </div>

        <div class="row g-4" id="mi-previews"></div>

        <div class="sc-card p-md">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h2 class="card-title-sm mb-0">Answer post (text)</h2>
                <div class="d-flex align-items-center gap-3">
                    <label class="small d-flex align-items-center gap-1 mb-0"><input type="checkbox" id="mi-with-expl" checked> Include short explanations</label>
                    <button type="button" class="btn btn-outline btn-sm" id="mi-copy"><i class="bi bi-clipboard"></i> Copy</button>
                </div>
            </div>
            <textarea id="mi-answers" class="form-control mt-3" rows="10" readonly></textarea>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
    const questions = @json($questions);
    if (!questions.length) return;
    const subject = @json($label);
    const layout = @json($layout);
    const site = 'studycirclepak.com';
    const W = 1080;
    const C = { brand: '#2563eb', accent: '#7c3aed', ink: '#0f172a', body: '#334155', muted: '#64748b', line: '#e2e8f0', soft: '#f1f5f9', good: '#059669', goodSoft: '#ecfdf5' };
    const FONT = 'Inter, "Segoe UI", Arial, sans-serif';

    function wrap(ctx, text, maxWidth) {
        const lines = [];
        for (const para of String(text).split(/\n/)) {
            let line = '';
            for (const word of para.split(/\s+/).filter(Boolean)) {
                const test = line ? line + ' ' + word : word;
                if (ctx.measureText(test).width > maxWidth && line) { lines.push(line); line = word; } else { line = test; }
            }
            lines.push(line);
        }
        return lines;
    }

    function roundRect(ctx, x, y, w, h, r, fill) {
        ctx.beginPath();
        ctx.roundRect(x, y, w, h, r);
        ctx.fillStyle = fill;
        ctx.fill();
    }

    function header(ctx, title, tag) {
        const g = ctx.createLinearGradient(0, 0, W, 0);
        g.addColorStop(0, C.brand); g.addColorStop(1, C.accent);
        ctx.fillStyle = g; ctx.fillRect(0, 0, W, 150);
        roundRect(ctx, 56, 39, 72, 72, 18, 'rgba(255,255,255,.18)');
        ctx.fillStyle = '#fff'; ctx.font = `800 34px ${FONT}`; ctx.textBaseline = 'middle'; ctx.textAlign = 'center';
        ctx.fillText('SC', 92, 76);
        ctx.textAlign = 'left';
        ctx.font = `800 40px ${FONT}`; ctx.fillText('StudyCirclePak', 150, 60);
        ctx.font = `500 25px ${FONT}`; ctx.fillStyle = 'rgba(255,255,255,.88)'; ctx.fillText(title, 150, 102);
        if (tag) {
            ctx.font = `700 24px ${FONT}`;
            const tw = ctx.measureText(tag).width + 40;
            roundRect(ctx, W - 56 - tw, 53, tw, 46, 23, 'rgba(255,255,255,.2)');
            ctx.fillStyle = '#fff'; ctx.textAlign = 'center'; ctx.fillText(tag, W - 56 - tw / 2, 77); ctx.textAlign = 'left';
        }
        ctx.textBaseline = 'alphabetic';
    }

    function footer(ctx, H, text) {
        ctx.fillStyle = C.soft; ctx.fillRect(0, H - 96, W, 96);
        ctx.fillStyle = C.line; ctx.fillRect(0, H - 96, W, 2);
        ctx.font = `600 26px ${FONT}`; ctx.fillStyle = C.body; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(text, W / 2, H - 48);
        ctx.textAlign = 'left'; ctx.textBaseline = 'alphabetic';
    }

    // Draws (or, with draw = false, only measures) a list of questions starting at y; returns the bottom y.
    function body(ctx, items, y, s, draw, numbers, showAnswer) {
        const x = 64, w = W - 128;
        items.forEach((q, i) => {
            ctx.font = `700 ${Math.round(31 * s)}px ${FONT}`;
            const qLines = wrap(ctx, `${numbers[i]}. ${q.text}`, w);
            qLines.forEach((line) => { y += 40 * s; if (draw) { ctx.fillStyle = C.ink; ctx.fillText(line, x, y); } });
            y += 22 * s;
            ctx.font = `500 ${Math.round(27 * s)}px ${FONT}`;
            const keys = Object.keys(q.options);
            const twoCols = keys.every((k) => ctx.measureText(`${k}) ${q.options[k]}`).width < w / 2 - 50 * s);
            const optH = 50 * s;
            keys.forEach((k, j) => {
                const col = twoCols ? j % 2 : 0;
                const row = twoCols ? Math.floor(j / 2) : j;
                const ox = x + col * (w / 2 + 8 * s);
                const oy = y + row * (optH + 10 * s);
                const ow = twoCols ? w / 2 - 8 * s : w;
                if (draw) {
                    const correct = showAnswer && k === q.answer;
                    roundRect(ctx, ox, oy, ow, optH, 12 * s, correct ? C.goodSoft : C.soft);
                    ctx.fillStyle = correct ? C.good : C.brand; ctx.font = `800 ${Math.round(26 * s)}px ${FONT}`; ctx.textBaseline = 'middle';
                    ctx.fillText(k, ox + 20 * s, oy + optH / 2);
                    ctx.fillStyle = correct ? C.good : C.body; ctx.font = `${correct ? 700 : 500} ${Math.round(27 * s)}px ${FONT}`;
                    let label = q.options[k];
                    while (ctx.measureText(label).width > ow - 70 * s && label.length > 4) label = label.slice(0, -2);
                    if (label !== q.options[k]) label = label.trimEnd() + '…';
                    ctx.fillText(label, ox + 56 * s, oy + optH / 2);
                    ctx.textBaseline = 'alphabetic';
                }
            });
            const rows = twoCols ? 2 : 4;
            y += rows * optH + (rows - 1) * 10 * s;
            if (i < items.length - 1) {
                y += 26 * s;
                if (draw) { ctx.fillStyle = C.line; ctx.fillRect(x, y, w, 2); }
                y += 4 * s;
            }
        });
        return y;
    }

    // Largest text scale at which the questions fit between the header and the footer.
    function fitScale(ctx, items, H, numbers) {
        for (let s = 1.9; s >= 0.55; s -= 0.05) {
            if (body(ctx, items, 190, s, false, numbers, false) <= H - 96 - 36) return s;
        }
        return 0.55;
    }

    function render(items, numbers, H, title, tag, footText, showAnswer) {
        const canvas = document.createElement('canvas');
        canvas.width = W; canvas.height = H;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, W, H);
        header(ctx, title, tag);
        const s = fitScale(ctx, items, H, numbers);
        const used = body(ctx, items, 190, s, false, numbers, showAnswer) - 190;
        const top = 190 + Math.max(0, (H - 96 - 36 - 190 - used) / 2);
        body(ctx, items, top, s, true, numbers, showAnswer);
        footer(ctx, H, footText);
        return canvas;
    }

    function start() {
    const stamp = new Date().toISOString().slice(0, 10);
    const slug = subject.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    const images = [];
    const all = questions.map((_, i) => i + 1);
    if (layout === 'single') {
        questions.forEach((q, i) => images.push({
            name: `${slug}-mcq-${i + 1}.png`, label: `Question ${i + 1}`,
            canvas: render([q], [i + 1], 1080, `${subject} MCQs`, `Q${i + 1}/${questions.length}`, `Comment your answer · More MCQs at ${site}`, false),
        }));
    } else {
        images.push({
            name: `${slug}-mcqs-${stamp}.png`, label: 'Questions',
            canvas: render(questions, all, 1350, `${subject} MCQs`, `${questions.length} MCQs`, `Comment your answers · Practice free at ${site}`, false),
        });
    }
    images.push({
        name: `${slug}-answers-${stamp}.png`, label: 'Answer key',
        canvas: render(questions, all, questions.length > 1 ? 1350 : 1080, `${subject} MCQs — Answers`, 'Answer key', `Thousands more free MCQs at ${site}`, true),
    });

    const previews = document.getElementById('mi-previews');
    function download(img) {
        img.canvas.toBlob((blob) => {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob); a.download = img.name;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(a.href), 2000);
        }, 'image/png');
    }
    images.forEach((img) => {
        const col = document.createElement('div');
        col.className = 'col-12 col-md-6 col-xl-4';
        const card = document.createElement('div');
        card.className = 'sc-card p-md';
        img.canvas.style.width = '100%'; img.canvas.style.height = 'auto'; img.canvas.style.borderRadius = '.5rem'; img.canvas.style.border = '1px solid var(--slate-200)';
        const bar = document.createElement('div');
        bar.className = 'd-flex align-items-center justify-content-between mt-3';
        bar.innerHTML = '<span class="small fw-semibold text-slate-700"></span><button type="button" class="btn btn-outline btn-sm"><i class="bi bi-download"></i> Download</button>';
        bar.querySelector('span').textContent = img.label;
        bar.querySelector('button').addEventListener('click', () => download(img));
        card.append(img.canvas, bar);
        col.append(card);
        previews.append(col);
    });
    document.getElementById('mi-download-all').addEventListener('click', () => images.forEach((img, i) => setTimeout(() => download(img), i * 400)));

    // Answer text for the comments: plain text, no link, so groups that block links accept it.
    const box = document.getElementById('mi-answers');
    const withExpl = document.getElementById('mi-with-expl');
    function answerText() {
        const lines = [`✅ Answers — ${subject} MCQs`, ''];
        questions.forEach((q, i) => {
            lines.push(`${i + 1}. ${q.answer}) ${q.options[q.answer]}`);
            if (withExpl.checked && q.explanation) {
                const first = q.explanation.split(/(?<=[.!?])\s+/)[0];
                lines.push(`   ${first.length > 220 ? first.slice(0, 217) + '…' : first}`);
            }
        });
        lines.push('', `📚 Practice thousands more free MCQs and mock tests: search "StudyCirclePak" on Google.`);
        box.value = lines.join('\n');
    }
    withExpl.addEventListener('change', answerText);
    answerText();
    document.getElementById('mi-copy').addEventListener('click', async (e) => {
        try { await navigator.clipboard.writeText(box.value); } catch { box.select(); document.execCommand('copy'); }
        e.currentTarget.innerHTML = '<i class="bi bi-check2"></i> Copied';
    });

    }

    // Draw once the web font has loaded, so the images use Inter rather than a fallback font.
    let started = false;
    const go = () => { if (!started) { started = true; start(); } };
    // The font stylesheet loads asynchronously, so wait for the page load event before asking for the faces.
    const loadFonts = () => document.fonts && document.fonts.load
        ? Promise.all(['500', '600', '700', '800'].map((w) => document.fonts.load(`${w} 30px Inter`))).then(go, go)
        : go();
    if (document.readyState === 'complete') loadFonts(); else window.addEventListener('load', loadFonts);
    setTimeout(go, 4000);
})();
</script>
@endpush
