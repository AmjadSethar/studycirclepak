@extends('layouts.admin')

@section('page-title', 'MCQ Videos')

@section('content')
<div class="stack">
    <div>
        <h1 class="page-title">MCQ Videos</h1>
        <p class="page-sub">Vertical quiz clips (1080×1920) for YouTube Shorts, Instagram Reels and TikTok: question, 5-second countdown, then the answer.</p>
    </div>

    <form method="GET" action="{{ route('admin.mcq-videos') }}" class="sc-card p-md d-flex flex-wrap align-items-end gap-3" data-no-loading>
        <div>
            <label class="form-label small fw-semibold" for="mv-exam">Exam</label>
            <select id="mv-exam" name="exam" class="form-select" style="min-width: 170px">
                <option value="">Any exam</option>
                @foreach ($exams as $e)
                    <option value="{{ $e->slug }}" @selected($exam?->slug === $e->slug)>{{ $e->shortName() }} ({{ number_format($e->tagged_count) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mv-category">Subject</label>
            <select id="mv-category" name="category" class="form-select" style="min-width: 220px">
                <option value="">All subjects (with an exam)</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected($category?->slug === $c->slug)>{{ $c->name }} ({{ number_format($c->question_count) }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mv-count">Questions per video</label>
            <select id="mv-count" name="count" class="form-select">
                @foreach ([1, 2, 3] as $n)<option value="{{ $n }}" @selected($count === $n)>{{ $n }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="form-label small fw-semibold" for="mv-difficulty">Difficulty</label>
            <select id="mv-difficulty" name="difficulty" class="form-select">
                <option value="">Any</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $d)<option value="{{ $d }}" @selected($difficulty === $d)>{{ $d }}</option>@endforeach
            </select>
        </div>
        <button class="btn btn-primary btn-md"><i class="bi bi-shuffle"></i> New questions</button>
    </form>

    @if ($questions->isEmpty())
        @include('partials.empty-state', ['icon' => 'camera-reels', 'title' => 'No questions found', 'description' => 'Try another subject or difficulty.'])
    @else
        <div class="row g-4">
            <div class="col-12 col-md-5 col-xl-4">
                <div class="sc-card p-md">
                    <canvas id="mv-canvas" width="1080" height="1920" style="width: 100%; height: auto; border-radius: .75rem; border: 1px solid var(--slate-200); background: #eef2ff"></canvas>
                    <p class="mt-2 mb-0 small-xs text-slate-500 text-center" id="mv-duration"></p>
                </div>
            </div>
            <div class="col-12 col-md-7 col-xl-8 d-flex flex-column gap-3">
                <div class="sc-card p-md">
                    <h2 class="card-title-sm mb-2">Make the video</h2>
                    <label class="small d-flex align-items-center gap-2 mb-2"><input type="checkbox" id="mv-sound" checked> Countdown ticks and answer chime (generated, no music copyright)</label>
                    <label class="small d-flex align-items-center gap-2 mb-3" for="mv-fmt">Video format
                        <select id="mv-fmt" class="form-select form-select-sm" style="width: auto">
                            <option value="mp4">MP4 (all platforms)</option>
                            <option value="webm">WebM (try this if the MP4 video freezes)</option>
                        </select>
                    </label>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline btn-md" id="mv-preview"><i class="bi bi-play-fill"></i> Preview</button>
                        <button type="button" class="btn btn-primary btn-md" id="mv-record"><i class="bi bi-record-circle"></i> Record video</button>
                        <button type="button" class="btn btn-outline btn-md" id="mv-frames" title="Intro, each question, each answer and the end screen as 1080×1920 PNGs, to make your own video"><i class="bi bi-images"></i> Download images</button>
                    </div>
                    <p class="mt-3 mb-0 small text-slate-500" id="mv-status">Recording plays the clip once in real time. Keep this tab open and visible until it finishes.</p>
                    <div id="mv-result" class="mt-3" hidden>
                        <video id="mv-video" controls playsinline style="width: 100%; max-width: 270px; border-radius: .5rem; display: block"></video>
                        <a id="mv-download" class="btn btn-primary btn-md mt-3"><i class="bi bi-download"></i> Download video</a>
                        <p class="mt-2 mb-0 small-xs text-slate-500" id="mv-format"></p>
                    </div>
                </div>
                <div class="sc-card p-md">
                    <div class="d-flex align-items-center justify-content-between">
                        <h2 class="card-title-sm mb-0">Caption <span class="small fw-normal text-slate-500">TikTok, Instagram, Facebook</span></h2>
                        <button type="button" class="btn btn-outline btn-sm" data-copy="mv-caption"><i class="bi bi-clipboard"></i> Copy</button>
                    </div>
                    <textarea id="mv-caption" class="form-control mt-3" rows="7"></textarea>
                </div>
                <div class="sc-card p-md mt-4">
                    <h2 class="card-title-sm mb-0">YouTube</h2>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <label class="small fw-semibold" for="mv-yt-title">Title</label>
                        <button type="button" class="btn btn-outline btn-sm" data-copy="mv-yt-title"><i class="bi bi-clipboard"></i> Copy</button>
                    </div>
                    <input id="mv-yt-title" class="form-control mt-2" maxlength="100">
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <label class="small fw-semibold" for="mv-yt-desc">Description</label>
                        <button type="button" class="btn btn-outline btn-sm" data-copy="mv-yt-desc"><i class="bi bi-clipboard"></i> Copy</button>
                    </div>
                    <textarea id="mv-yt-desc" class="form-control mt-2" rows="12"></textarea>
                </div>
            </div>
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
    const socials = @json(collect(config('app.social', []))->map(fn ($s) => ['label' => $s[1], 'url' => $s[2]])->values());
    const W = 1080, H = 1920, FPS = 30;
    const C = { brand: '#2563eb', accent: '#7c3aed', ink: '#0f172a', body: '#334155', muted: '#64748b', line: '#e2e8f0', good: '#10b981', goodDark: '#047857', warn: '#f43f5e' };
    const FONT = 'Inter, "Segoe UI", Arial, sans-serif';
    const canvas = document.getElementById('mv-canvas');
    const ctx = canvas.getContext('2d');

    // Content stays inside x 70..1010 and y 240..1600: TikTok, Reels and Shorts cover the bottom and the right edge with buttons.
    const X = 70, CW = 940, TOP = 300, BOTTOM = 1300;
    const ease = (x) => 1 - Math.pow(1 - Math.min(1, Math.max(0, x)), 3);

    function wrap(text, maxWidth) {
        const lines = [];
        let line = '';
        for (const word of String(text).split(/\s+/).filter(Boolean)) {
            const test = line ? line + ' ' + word : word;
            if (ctx.measureText(test).width > maxWidth && line) { lines.push(line); line = word; } else { line = test; }
        }
        if (line) lines.push(line);
        return lines;
    }
    function rr(x, y, w, h, r, fill, stroke) {
        ctx.beginPath(); ctx.roundRect(x, y, w, h, r);
        if (fill) { ctx.fillStyle = fill; ctx.fill(); }
        if (stroke) { ctx.strokeStyle = stroke; ctx.lineWidth = 4; ctx.stroke(); }
    }
    function centerText(text, y, font, color) {
        ctx.font = font; ctx.fillStyle = color; ctx.textAlign = 'center'; ctx.fillText(text, W / 2, y); ctx.textAlign = 'left';
    }

    // ---- Layout of each question, at the largest size that fits ----
    function layoutFor(q) {
        for (let size = 66; size >= 38; size -= 2) {
            ctx.font = `800 ${size}px ${FONT}`;
            const qLines = wrap(q.text, CW);
            const qLineH = size * 1.25;
            const optSize = Math.round(size * 0.8);
            ctx.font = `600 ${optSize}px ${FONT}`;
            const opts = Object.keys(q.options).map((k) => ({ key: k, lines: wrap(q.options[k], CW - 150) }));
            if (opts.some((o) => o.lines.length > 2)) continue;
            const optLineH = optSize * 1.25;
            const heights = opts.map((o) => Math.max(116, o.lines.length * optLineH + 52));
            const total = qLines.length * qLineH + 50 + heights.reduce((a, b) => a + b, 0) + 26 * 3;
            if (total <= BOTTOM - TOP) {
                let y = TOP + (BOTTOM - TOP - total) / 2;
                const qY = y;
                y += qLines.length * qLineH + 50;
                opts.forEach((o, j) => { o.y = y; o.h = heights[j]; y += heights[j] + 26; });
                return { size, qLines, qLineH, qY, optSize, optLineH, opts };
            }
        }
        return layoutFor({ ...q, text: q.text.slice(0, 120) + '…' });
    }
    const layouts = questions.map(layoutFor);
    const firstSentence = (s) => { const f = String(s).split(/(?<=[.!?])\s+/)[0] || ''; return f.length > 170 ? f.slice(0, 167) + '…' : f; };

    // ---- Timeline ----
    const COUNT = 5, REVEAL = 4.5;
    const segments = [{ type: 'intro', d: 2.2 }];
    questions.forEach((q, i) => {
        const words = (q.text + ' ' + Object.values(q.options).join(' ')).split(/\s+/).length;
        const read = Math.min(6, Math.max(2.5, 1 + words * 0.13));
        segments.push({ type: 'q', i, read, d: read + COUNT + REVEAL });
    });
    segments.push({ type: 'outro', d: 3.2 });
    let acc = 0;
    segments.forEach((s) => { s.start = acc; acc += s.d; });
    const TOTAL = acc;
    document.getElementById('mv-duration').textContent = `${Math.round(TOTAL)} seconds · ${questions.length} question${questions.length > 1 ? 's' : ''}`;

    // ---- Drawing ----
    function background() {
        const g = ctx.createLinearGradient(0, 0, 0, H);
        g.addColorStop(0, '#eef2ff'); g.addColorStop(1, '#f5f3ff');
        ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
    }
    function header(tag) {
        const g = ctx.createLinearGradient(0, 0, W, 0);
        g.addColorStop(0, C.brand); g.addColorStop(1, C.accent);
        ctx.fillStyle = g; ctx.fillRect(0, 0, W, 220);
        rr(X, 70, 96, 96, 24, 'rgba(255,255,255,.2)');
        ctx.textBaseline = 'middle';
        centerTextAt('SC', X + 48, 119, `800 42px ${FONT}`, '#fff');
        ctx.font = `800 52px ${FONT}`; ctx.fillStyle = '#fff'; ctx.fillText('StudyCirclePak', X + 124, 100);
        ctx.font = `600 32px ${FONT}`; ctx.fillStyle = 'rgba(255,255,255,.88)'; ctx.fillText(`${subject} Quiz`, X + 124, 150);
        if (tag) {
            ctx.font = `800 34px ${FONT}`;
            const tw = ctx.measureText(tag).width + 48;
            rr(W - X - tw, 88, tw, 62, 31, 'rgba(255,255,255,.22)');
            centerTextAt(tag, W - X - tw / 2, 120, `800 34px ${FONT}`, '#fff');
        }
        ctx.textBaseline = 'alphabetic';
    }
    function centerTextAt(text, x, y, font, color) {
        ctx.font = font; ctx.fillStyle = color; ctx.textAlign = 'center'; ctx.fillText(text, x, y); ctx.textAlign = 'left';
    }

    function drawIntro(lt) {
        // Shown in full from the very first frame (no fade-in): platforms use the first frame as the
        // thumbnail, and a fade from blank looked like an empty screen at the start of the video.
        background(); header('');
        const y = 760;
        centerText('🤔', y, `120px ${FONT}`, C.ink);
        centerText(questions.length > 1 ? `Can you answer all ${questions.length}?` : 'Can you answer this?', y + 150, `800 76px ${FONT}`, C.ink);
        centerText(`${subject} MCQ challenge`, y + 240, `600 46px ${FONT}`, C.muted);
        centerText('You get 5 seconds ⏱️', y + 330, `700 44px ${FONT}`, C.brand);
    }

    function drawQuestion(seg, lt) {
        const q = questions[seg.i], L = layouts[seg.i];
        const countStart = seg.read, revealStart = seg.read + COUNT;
        const revealed = lt >= revealStart;
        background(); header(questions.length > 1 ? `Q${seg.i + 1}/${questions.length}` : 'MCQ');

        // Question text slides in.
        const qa = ease(lt / 0.5);
        ctx.globalAlpha = qa;
        ctx.font = `800 ${L.size}px ${FONT}`; ctx.fillStyle = C.ink;
        L.qLines.forEach((line, k) => ctx.fillText(line, X, L.qY + (k + 1) * L.qLineH - L.size * 0.25 + (1 - qa) * 30));
        ctx.globalAlpha = 1;

        // Options appear one after another, then the right one turns green.
        L.opts.forEach((o, j) => {
            const oa = ease((lt - 0.35 - j * 0.15) / 0.4);
            if (oa <= 0) return;
            const correct = o.key === q.answer;
            const ra = revealed ? ease((lt - revealStart) / 0.35) : 0;
            ctx.globalAlpha = oa * (revealed && !correct ? 1 - 0.55 * ra : 1);
            const x = X + (1 - oa) * 80;
            rr(x, o.y, CW, o.h, 28, revealed && correct ? C.good : '#ffffff', revealed && correct ? null : C.line);
            rr(x + 26, o.y + o.h / 2 - 36, 72, 72, 36, revealed && correct ? 'rgba(255,255,255,.25)' : '#eff6ff');
            ctx.textBaseline = 'middle';
            centerTextAt(revealed && correct ? '✓' : o.key, x + 62, o.y + o.h / 2 + 2, `800 38px ${FONT}`, revealed && correct ? '#fff' : C.brand);
            ctx.font = `${revealed && correct ? 800 : 600} ${L.optSize}px ${FONT}`; ctx.fillStyle = revealed && correct ? '#fff' : C.body;
            const top = o.y + o.h / 2 - ((o.lines.length - 1) * L.optLineH) / 2;
            o.lines.forEach((line, k) => ctx.fillText(line, x + 124, top + k * L.optLineH));
            ctx.textBaseline = 'alphabetic';
            ctx.globalAlpha = 1;
        });

        // Timer below the options (full ring while reading, then counting down).
        const cx = W / 2, cy = 1460, r = 92;
        if (!revealed) {
            const left = lt < countStart ? COUNT : Math.max(0, revealStart - lt);
            const frac = left / COUNT;
            const urgent = lt >= countStart && left <= 2;
            ctx.beginPath(); ctx.arc(cx, cy, r, 0, Math.PI * 2); ctx.fillStyle = '#fff'; ctx.fill();
            ctx.lineWidth = 16; ctx.strokeStyle = C.line; ctx.stroke();
            ctx.beginPath(); ctx.arc(cx, cy, r, -Math.PI / 2, -Math.PI / 2 + Math.PI * 2 * frac);
            ctx.strokeStyle = urgent ? C.warn : C.brand; ctx.lineCap = 'round'; ctx.stroke(); ctx.lineCap = 'butt';
            ctx.textBaseline = 'middle';
            centerTextAt(String(Math.ceil(left) || 0), cx, cy + 4, `800 84px ${FONT}`, urgent ? C.warn : C.ink);
            ctx.textBaseline = 'alphabetic';
            centerText(lt < countStart ? 'Read the question…' : 'Comment your answer! 👇', cy + r + 80, `700 42px ${FONT}`, C.muted);
        } else {
            // Answer card with a one-line explanation.
            const ra = ease((lt - revealStart - 0.2) / 0.5);
            ctx.globalAlpha = ra;
            const expl = firstSentence(q.explanation);
            ctx.font = `600 36px ${FONT}`;
            const lines = expl ? wrap(expl, CW - 80).slice(0, 3) : [];
            const h = 120 + lines.length * 48;
            const y = 1360 + (1 - ra) * 40;
            rr(X, y, CW, h, 28, '#ecfdf5', '#a7f3d0');
            ctx.font = `800 44px ${FONT}`; ctx.fillStyle = C.goodDark;
            ctx.fillText(`Answer: ${q.answer}) ${q.options[q.answer]}`.slice(0, 40), X + 40, y + 70);
            ctx.font = `600 36px ${FONT}`; ctx.fillStyle = C.body;
            lines.forEach((line, k) => ctx.fillText(line, X + 40, y + 125 + k * 48));
            ctx.globalAlpha = 1;
        }
    }

    function drawOutro(lt) {
        background(); header('');
        const a = ease(lt / 0.6);
        ctx.globalAlpha = a;
        const y = 700 + (1 - a) * 60;
        centerText('📚', y, `120px ${FONT}`, C.ink);
        centerText('How many did you get right?', y + 150, `800 64px ${FONT}`, C.ink);
        centerText('Follow for a new MCQ every day', y + 240, `600 46px ${FONT}`, C.muted);
        ctx.font = `800 58px ${FONT}`;
        const tw = ctx.measureText('studycirclepak.com').width + 100;
        const g = ctx.createLinearGradient(W / 2 - tw / 2, 0, W / 2 + tw / 2, 0);
        g.addColorStop(0, C.brand); g.addColorStop(1, C.accent);
        rr(W / 2 - tw / 2, y + 320, tw, 116, 58, g);
        ctx.textBaseline = 'middle';
        centerTextAt('studycirclepak.com', W / 2, y + 380, `800 58px ${FONT}`, '#fff');
        ctx.textBaseline = 'alphabetic';
        centerText('Free MCQs & mock tests: CSS · PPSC · FPSC · NTS · HAT', y + 520, `600 36px ${FONT}`, C.muted);
        ctx.globalAlpha = 1;
    }

    function draw(t) {
        const seg = segments.find((s) => t < s.start + s.d) || segments[segments.length - 1];
        const lt = Math.min(t - seg.start, seg.d);
        if (seg.type === 'intro') drawIntro(lt);
        else if (seg.type === 'q') drawQuestion(seg, lt);
        else drawOutro(lt);
    }

    // ---- Sound: ticks during the countdown and a chime on the answer, generated with Web Audio ----
    function schedule(audio, out, base) {
        const beep = (at, freq, dur, vol) => {
            const o = audio.createOscillator(), g = audio.createGain();
            o.type = 'sine'; o.frequency.value = freq;
            g.gain.setValueAtTime(0, at); g.gain.linearRampToValueAtTime(vol, at + 0.01); g.gain.exponentialRampToValueAtTime(0.0001, at + dur);
            o.connect(g); g.connect(out); o.start(at); o.stop(at + dur + 0.05);
        };
        segments.filter((s) => s.type === 'q').forEach((s) => {
            for (let k = 0; k < COUNT; k++) beep(base + s.start + s.read + k, k >= COUNT - 2 ? 1320 : 990, 0.09, 0.35);
            const r = base + s.start + s.read + COUNT;
            beep(r, 880, 0.5, 0.4); beep(r + 0.12, 1320, 0.7, 0.35);
        });
    }

    // ---- Play (preview) and record ----
    let busy = false;
    const status = document.getElementById('mv-status');
    function play(onDone, audioSetup) {
        busy = true;
        const start = performance.now();
        if (audioSetup) audioSetup();
        const frame = () => {
            const t = (performance.now() - start) / 1000;
            draw(Math.min(t, TOTAL));
            if (t < TOTAL) requestAnimationFrame(frame); else { busy = false; onDone && onDone(); }
        };
        requestAnimationFrame(frame);
    }

    document.getElementById('mv-preview').addEventListener('click', () => {
        if (busy) return;
        let audio;
        play(() => audio && audio.close(), () => {
            if (!document.getElementById('mv-sound').checked) return;
            audio = new AudioContext();
            schedule(audio, audio.destination, audio.currentTime + 0.02);
        });
    });

    // Key frames as PNGs (intro, each question with the full timer, each answer, end screen) for editing elsewhere.
    document.getElementById('mv-frames').addEventListener('click', async () => {
        if (busy) return;
        busy = true;
        const slug = subject.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        const shots = [];
        segments.forEach((s) => {
            if (s.type === 'intro') shots.push(['intro', s.start + Math.min(1.5, s.d - 0.1)]);
            else if (s.type === 'q') {
                const n = questions.length > 1 ? `q${s.i + 1}-` : '';
                shots.push([`${n}question`, s.start + s.read + 0.02]);
                shots.push([`${n}answer`, s.start + s.read + COUNT + Math.min(2, REVEAL - 0.2)]);
            } else shots.push(['end', s.start + s.d - 0.2]);
        });
        for (const [k, [name, t]] of shots.entries()) {
            draw(t);
            const blob = await new Promise((r) => canvas.toBlob(r, 'image/png'));
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `${slug}-${k + 1}-${name}.png`;
            a.click();
            setTimeout(() => URL.revokeObjectURL(a.href), 5000);
            await new Promise((r) => setTimeout(r, 400));
        }
        { const s = segments[1]; draw(s.start + s.read + 1); }
        busy = false;
        status.textContent = `Downloaded ${shots.length} images (1080×1920). If Chrome asks, allow multiple downloads.`;
    });

    function pickMime() {
        // H.264 High profile, level 4.0 (fits 1080x1920 at 30 fps) first: sharper text than Baseline.
        // WebM uses a different (software) encoder: the fallback when a computer's MP4 encoder stops mid-clip.
        const mp4 = ['video/mp4;codecs=avc1.640028,mp4a.40.2', 'video/mp4;codecs=avc1.42E01F,mp4a.40.2', 'video/mp4;codecs=avc1,opus', 'video/mp4'];
        const webm = ['video/webm;codecs=vp9,opus', 'video/webm;codecs=vp8,opus', 'video/webm'];
        const types = document.getElementById('mv-fmt').value === 'webm' ? [...webm, ...mp4] : [...mp4, ...webm];
        return types.find((t) => window.MediaRecorder && MediaRecorder.isTypeSupported(t)) || '';
    }

    document.getElementById('mv-record').addEventListener('click', async () => {
        if (busy) return;
        busy = true;
        if (!window.MediaRecorder || !canvas.captureStream) { busy = false; status.textContent = 'This browser cannot record video. Please use Google Chrome on a computer.'; return; }
        const mime = pickMime();
        const stream = canvas.captureStream(FPS);
        let audio = null;
        if (document.getElementById('mv-sound').checked) {
            audio = new AudioContext();
            const dest = audio.createMediaStreamDestination();
            stream.addTrack(dest.stream.getAudioTracks()[0]);
            audio._dest = dest;
            // A suspended audio clock stalls the recording, so make sure it is running first.
            if (audio.state !== 'running') await audio.resume().catch(() => {});
        }
        // 8 Mbps is plenty for text-on-colour slides and easier on slower encoders than 16.
        const rec = new MediaRecorder(stream, { mimeType: mime || undefined, videoBitsPerSecond: 8_000_000 });
        const chunks = [];
        rec.ondataavailable = (e) => e.data.size && chunks.push(e.data);
        rec.onstop = () => {
            const type = rec.mimeType || mime || 'video/webm';
            const ext = type.includes('mp4') ? 'mp4' : 'webm';
            const blob = new Blob(chunks, { type });
            const url = URL.createObjectURL(blob);
            const slug = subject.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            document.getElementById('mv-video').src = url;
            const dl = document.getElementById('mv-download');
            dl.href = url; dl.download = `${slug}-mcq-short-${new Date().toISOString().slice(0, 10)}.${ext}`;
            document.getElementById('mv-format').textContent = ext === 'mp4'
                ? `MP4 · ${(blob.size / 1048576).toFixed(1)} MB · ready for YouTube, Instagram and TikTok.`
                : `WebM · ${(blob.size / 1048576).toFixed(1)} MB · YouTube and TikTok accept WebM; for Instagram, update Chrome (newer versions record MP4).`;
            document.getElementById('mv-result').hidden = false;
            status.textContent = 'Done. Preview it below, then download.';
            if (audio) audio.close();
        };
        status.textContent = `Recording… ${Math.round(TOTAL)} seconds. Keep this tab open and visible.`;
        draw(0);
        rec.start(250);
        // Feed the encoder the intro frame for a moment before the animation and sound start, so the
        // file opens on the intro screen instead of a blank gap while the encoder warms up.
        const track = stream.getVideoTracks()[0];
        const lead = performance.now();
        await new Promise((done) => {
            const hold = () => {
                draw(0);
                if (track && track.requestFrame) track.requestFrame();
                if (performance.now() - lead < 600) requestAnimationFrame(hold); else done();
            };
            requestAnimationFrame(hold);
        });
        play(() => setTimeout(() => rec.stop(), 300), () => { if (audio) schedule(audio, audio._dest, audio.currentTime + 0.02); });
    });

    // ---- Caption ----
    const tag = '#' + subject.replace(/[^A-Za-z0-9]/g, '');
    const caption = document.getElementById('mv-caption');
    caption.value = [
        `${questions.length > 1 ? `Can you answer all ${questions.length}?` : 'Can you answer this?'} 🤔 You have 5 seconds ⏱️`,
        'Comment your answer before the reveal! 👇',
        '',
        'Free MCQs & mock tests for CSS, PPSC, FPSC, NTS & HAT: studycirclepak.com',
        '',
        `#MCQs ${tag} #CSS #PPSC #FPSC #NTS #Pakistan #ExamPreparation #StudyCirclePak #Quiz`,
    ].join('\n');

    // YouTube title and description: same wording every time, filled in for this exam and subject.
    const youtube = socials.find((s) => s.label === 'YouTube');
    const others = socials.filter((s) => s.label !== 'YouTube');
    const count = questions.length > 1 ? `${questions.length} MCQs` : 'MCQ';
    document.getElementById('mv-yt-title').value = `${subject} ${count} | Can you answer before the timer ends?`.slice(0, 100);
    document.getElementById('mv-yt-desc').value = [
        `${subject} ${count}: can you answer before the timer ends? 🧠`,
        '',
        'Comment your answer (A, B, C or D) before the reveal, then check the explanation in the video.',
        '',
        `📚 Practise more ${subject} MCQs with explanations, free:`,
        'https://studycirclepak.com',
        '',
        'On StudyCirclePak you get:',
        '✅ Thousands of MCQs with answers and explanations',
        '✅ Timed mock tests for CSS, PMS, FPSC, PPSC, SPSC, NTS, HAT and GRE',
        '✅ Progress tracking to find your weak areas',
        ...(youtube ? ['', '🔔 Subscribe for new MCQs every week:', youtube.url] : []),
        ...(others.length ? ['', 'Follow StudyCirclePak:', ...others.map((s) => `${s.label}: ${s.url}`)] : []),
        '',
        `${tag}MCQs #StudyCirclePak #MCQs #Pakistan #JobTest #Shorts`,
    ].join('\n');

    document.querySelectorAll('[data-copy]').forEach((btn) => btn.addEventListener('click', async () => {
        const field = document.getElementById(btn.dataset.copy);
        try { await navigator.clipboard.writeText(field.value); } catch { field.select(); document.execCommand('copy'); }
        btn.innerHTML = '<i class="bi bi-check2"></i> Copied';
    }));

    // Draw the first question frame once the web font is ready, so the still preview looks right.
    const still = () => { const s = segments[1]; draw(s.start + s.read + 1); };
    const loadFonts = () => document.fonts && document.fonts.load
        ? Promise.all(['600', '700', '800'].map((w) => document.fonts.load(`${w} 40px Inter`))).then(still, still)
        : still();
    still();
    if (document.readyState === 'complete') loadFonts(); else window.addEventListener('load', loadFonts);
})();
</script>
@endpush
