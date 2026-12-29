@props([
    'animated' => true,
    'label' => null,
])

@php
    $ariaLabel = $label ?: get_setting('site_title', 'Berbaris App');
    $uid = 'berbaris_logo_' . \Illuminate\Support\Str::random(6);
@endphp

<svg
    {{ $attributes->merge(['class' => 'block h-9 w-auto md:h-10']) }}
    style="aspect-ratio: 595 / 124; max-height: 40px;"
    viewBox="0 0 595 124"
    role="img"
    aria-label="{{ $ariaLabel }}"
    @if($animated) data-berbaris-animated-logo @endif
>
    <defs>
        <path id="{{ $uid }}_b" d="M24.9 31.6H38.5V45Q38.5 54 36.3 61.8H38.5C40.5 52.2 45.9 47.5 54.6 47.5C65.8 47.5 72.3 56.5 72.3 71.3S65.4 95.4 53.7 95.4C45.8 95.4 40 90.9 38.2 80.9H36L35.7 94.1H24.9ZM48.3 58.1C42.1 58.1 38.5 63.5 38.5 71.1S42.1 84.2 48.2 84.2C54.6 84.2 58.1 79.8 58.1 71.2S54.4 58.1 48.3 58.1Z"/>
        <path id="{{ $uid }}_r" d="M131.6 48.6H142.6L143 64.2H145C145.7 52.9 150.1 47.4 159.1 47.4L163.2 47.7L162.7 62.2Q159.2 61.3 156.2 61.3C148.7 61.3 145.2 66.7 145.2 76.5V94.1H131.6Z"/>
        <path id="{{ $uid }}_a" d="M225.1 61.1C227.8 51.6 235 47.4 247.1 47.4C260.8 47.4 266.8 53.5 266.8 66.9Q266.8 84 268.1 94.1H255.9L254.1 83.4H252.3C249.9 91.5 244.5 95.4 236.4 95.4C228.7 95.4 223.8 90.7 223.8 82.5C223.8 72.9 230.6 70.3 241.2 68.4C250.2 66.7 253.2 66.2 253.2 63.6C253.2 59.7 250.6 57.4 246 57.4C241.5 57.4 238.2 60.2 236.8 64.8ZM253.5 72.2C247 75.2 237 73.8 237 80.5C237 83.8 239 85.7 242.6 85.7C248.5 85.7 253.5 80.9 253.5 75.1Z"/>
        <path id="{{ $uid }}_p" d="M474.8 43.6H485.9L486.8 56.9H488.7C490.4 47.1 495.4 42.3 504.1 42.3C515.8 42.3 522.8 51.4 522.8 66.5C522.8 81.3 516.3 90.6 504.7 90.6C496.2 90.6 491.1 86.2 488.9 77.9H487Q488.9 85.2 488.9 94.3V104.3H474.8ZM498.3 54.1C492.1 54.1 488.8 59.3 488.8 66.5S492.4 79.6 498.3 79.6C504.9 79.6 508 75 508 66.5S504.6 54.1 498.3 54.1Z"/>
        <clipPath id="{{ $uid }}_wave">
            <circle data-field-ink cx="322.6" cy="35.3" r="350"/>
        </clipPath>
        <clipPath id="{{ $uid }}_frame">
            <rect data-field-edge width="595" height="124" rx="0"/>
        </clipPath>
    </defs>

    <g clip-path="url(#{{ $uid }}_frame)">
        <rect width="595" height="124" fill="#0f172a"/>
        <rect data-field-line x="23" y="17" width="549" height="90" rx="7" stroke="#25334b" stroke-width="2.5" stroke-dasharray="7 7" fill="none" opacity="0"/>
        <circle data-field-whistle cx="400" cy="62" r="0" stroke="#a3e635" stroke-width="3.3" fill="none" opacity="0"/>
        <rect data-field-leader x="405" y="0" width="190" height="124" rx="0" fill="#0062ff" stroke="white" stroke-width="0"/>
        <g fill="#a3e635" fill-rule="evenodd">
            <g id="{{ $uid }}_name" data-field-name>
                <use href="#{{ $uid }}_b"/>
                <path d="M122.9 74H91.5C92.2 81.6 95.9 85.5 102.2 85.5C106.7 85.5 109.7 83 111 78.6L123 81C120.7 90.4 113.6 95.4 101.4 95.4C86.5 95.4 78.3 86.4 78.3 71.8C78.3 56.9 87.2 47.4 101.6 47.4C116.5 47.4 123.2 57.1 122.9 74ZM91.8 66.6H110.2C109.8 60.9 106.6 57.6 101.4 57.6C96.7 57.6 93.2 60.5 91.8 66.6Z"/>
                <use href="#{{ $uid }}_r"/>
                <use href="#{{ $uid }}_b" x="145"/>
                <use href="#{{ $uid }}_a"/>
                <use href="#{{ $uid }}_r" x="145.8"/>
                <path d="M315.8 48.5H329.5V94.1H315.8Z"/>
                <path d="M314.5 35.3a8.1 6.65 0 1 0 16.2 0a8.1 6.65 0 1 0 -16.2 0Z"/>
                <path d="M337.3 83.5L347.6 79C349.7 83.2 354 85.4 360.1 85.4C365.2 85.4 367.3 84 367.3 81.3C367.3 74.6 338.3 78.7 338.3 61.4C338.3 52.8 345.9 47.4 357.3 47.4C368.5 47.4 375.7 51.2 379 59.1L368.5 63C366.4 59.1 362.7 57.3 357.7 57.3C353.6 57.3 351.2 58.7 351.2 61C351.2 68.5 379.8 63.4 379.8 80.8C379.8 90 372.4 95.4 359.8 95.4C347.8 95.4 340.3 91.4 337.3 83.5Z"/>
            </g>
            <g data-field-app fill="#ebebeb">
                <use href="#{{ $uid }}_a" x="197.6" y="-4.9"/>
                <use href="#{{ $uid }}_p"/>
                <use href="#{{ $uid }}_p" x="56"/>
            </g>
        </g>
        <g clip-path="url(#{{ $uid }}_wave)">
            <rect width="405.6" height="124" fill="#a3e635"/>
            <use href="#{{ $uid }}_name" fill="black" fill-rule="evenodd" stroke="none"/>
        </g>
    </g>
</svg>

@if($animated)
@once
<script>
(function () {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const INTRO = 950;
    const END = INTRO + 5450;
    const SCROLL_THRESHOLD = 24;

    const blend = (a, b, p) => a + (b - a) * p;
    const clamp = (n) => Math.max(0, Math.min(n, 1));
    function ease(t, start, duration) {
        const u = clamp((t - start) / duration);
        return u * u * (3 - 2 * u);
    }

    function initAnimatedLogo(svg) {
        if (!svg || svg.dataset.berbarisLogoInit === '1') return;
        svg.dataset.berbarisLogoInit = '1';

        const whistle = svg.querySelector('[data-field-whistle]');
        const leader = svg.querySelector('[data-field-leader]');
        const ink = svg.querySelector('[data-field-ink]');
        const line = svg.querySelector('[data-field-line]');
        const edge = svg.querySelector('[data-field-edge]');
        const app = svg.querySelector('[data-field-app]');

        if (!whistle || !leader || !ink || !line || !edge || !app) return;

        const scattered = [
            [62, 6], [118, 2], [178, 8], [228, 4],
            [54, 40], [114, 48], [176, 28], [232, 42],
            [68, 68], [122, 70], [182, 66], [226, 70]
        ];
        const slots = [0, 1, 2, 4, 5, 6, 7, 3, 8, 9, 10, 11];

        let members = null;
        let frame = null;
        let previous = null;
        let position = END;
        let hasPlayedOnScroll = false;

        function prepareGlyph(node, cx, cy) {
            const reference = node.getAttribute('href');
            const source = reference ? svg.querySelector(reference) : node;
            const outline = source.getAttribute('d');
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            const seed = `M${cx - 8} ${cy}a8 8 0 1 0 16 0a8 8 0 1 0 -16 0Z`;
            const contours = outline.match(/M[^M]+/g).map((segment, hole) => {
                path.setAttribute('d', segment);
                const length = path.getTotalLength();
                const count = Math.max(32, Math.ceil(length / 2));
                const points = Array.from({ length: count }, (_, j) => path.getPointAtLength(j * length / count));
                const area = points.reduce((sum, p, j) => {
                    const next = points[(j + 1) % count];
                    return sum + p.x * next.y - p.y * next.x;
                }, 0);
                const start = Math.atan2(points[0].y - cy, points[0].x - cx);
                return points.map((p, j) => {
                    const angle = start + Math.sign(area) * 2 * Math.PI * j / count;
                    const radius = hole ? 0 : 8;
                    return [cx + radius * Math.cos(angle), cy + radius * Math.sin(angle), p.x, p.y];
                });
            });
            node.replaceWith(path);
            let lastShape;
            return (x, y, grow) => {
                path.setAttribute('transform', `translate(${x - cx} ${y - cy})`);
                if (grow === lastShape) return;
                lastShape = grow;
                if (grow === 0 || grow === 1) {
                    path.setAttribute('d', grow ? outline : seed);
                    return;
                }
                const shape = contours.map((points, hole) => {
                    const p = hole ? clamp((grow - 0.45) / 0.55) : grow;
                    if (!p) return '';
                    return 'M' + points.map(([a, b, u, v]) => `${blend(a, u, p).toFixed(2)},${blend(b, v, p).toFixed(2)}`).join(' ') + 'Z';
                }).join('');
                path.setAttribute('d', shape);
            };
        }

        function ensureMembers() {
            if (members) return;
            members = Array.from(svg.querySelectorAll('[data-field-name] > *, [data-field-app] > *'), (node, i) => {
                const slot = slots[i];
                const row = Math.floor(slot / 4);
                const box = node.getBBox();
                const x = box.x + box.width / 2;
                const y = box.y + box.height / 2;
                const draw = prepareGlyph(node, x - Number(node.getAttribute('x') || 0), y - Number(node.getAttribute('y') || 0));
                return {
                    draw,
                    row,
                    x,
                    y,
                    dot: i === 7,
                    startX: scattered[slot][0] * 595 / 360,
                    startY: Math.max(10, Math.min(114, scattered[slot][1] * 124 / 72)),
                    rankX: (96 + 32 * (slot % 4)) * 595 / 360,
                    rankY: (20 + 16 * row) * 124 / 72,
                    beat: i > 6 ? i - 1 : i
                };
            });
        }

        function drawField(t) {
            ensureMembers();

            // Fase transisi mulus dari logo normal ke lapangan formasi (0 -> INTRO)
            if (t < INTRO) {
                whistle.setAttribute('r', 0);
                whistle.setAttribute('opacity', 0);

                const retract = ease(t, 0, 420);
                ink.setAttribute('r', 350 * (1 - retract));

                const foldBlock = ease(t, 240, 480);
                const cx = blend(500, 400, ease(t, 300, 460));
                const halfWidth = blend(95, 11, foldBlock);
                const halfHeight = blend(62, 11, ease(t, 240, 400));

                leader.setAttribute('x', cx - halfWidth);
                leader.setAttribute('y', 62 - halfHeight);
                leader.setAttribute('width', halfWidth * 2);
                leader.setAttribute('height', halfHeight * 2);
                leader.setAttribute('rx', 11 * foldBlock);
                leader.setAttribute('stroke-width', 3.2 * ease(t, 440, 280));

                line.setAttribute('opacity', foldBlock);
                edge.setAttribute('rx', 10 * foldBlock);

                const toLime = ease(t, 360, 320);
                app.setAttribute('fill', `rgb(${blend(235, 163, toLime)},${blend(235, 230, toLime)},${blend(235, 53, toLime)})`);

                const scatter = ease(t, 480, 450);
                for (const m of members) {
                    const shrink = ease(t, 180 + m.beat * 18, 300);
                    const grow = 1 - shrink;
                    const x = blend(m.x, m.startX, scatter);
                    const y = blend(m.y, m.startY, scatter);
                    m.draw(x, y, grow);
                }
                return;
            }

            const mt = t - INTRO;
            const second = mt >= 2380;
            const call = second ? ease(mt, 2380, 560) : ease(mt, 450, 1350);
            whistle.setAttribute('r', 5 + 65 * call);
            whistle.setAttribute('opacity', 0.9 * (1 - call) * clamp(call * 7));

            const gather = 1 - (1 - clamp((mt - 600) / 1200)) ** 4;
            const march = 15 * (ease(mt, 1830, 250) + ease(mt, 2180, 250));
            const block = ease(mt, 2690, 640);
            const cx = 400 + 100 * ease(mt, 2480, 540);
            const halfWidth = 11 + 84 * block;
            const halfHeight = 11 + 51 * ease(mt, 2810, 520);

            leader.setAttribute('x', cx - halfWidth);
            leader.setAttribute('y', 62 - halfHeight);
            leader.setAttribute('width', halfWidth * 2);
            leader.setAttribute('height', halfHeight * 2);
            leader.setAttribute('rx', 11 * (1 - block));
            leader.setAttribute('stroke-width', 3.2 * (1 - ease(mt, 2550, 320)));

            line.setAttribute('opacity', 1 - block);
            edge.setAttribute('rx', 10 * (1 - block));

            const white = ease(mt, 3090, 310);
            app.setAttribute('fill', `rgb(${blend(163, 235, white)},${blend(230, 235, white)},${blend(53, 235, white)})`);

            for (const m of members) {
                const fan = ease(mt, 2550 + m.row * 90, 820);
                const settle = m.row === 2 ? ease(mt, 2890, 660) : fan;
                const grow = ease(mt, 3650 + 60 * m.beat, 400);
                const arc = (m.row - 1) * 20 * Math.sin(settle * Math.PI);
                const x = blend(blend(m.startX, m.rankX, gather) + march, m.x, fan);
                const rowY = blend(m.startY, m.rankY, gather);
                const y = blend(rowY, m.dot ? 28 : 68, settle) + arc;
                const landing = m.dot ? ease(mt, 4660, 180) : grow;
                const lift = m.dot ? 7 * ease(mt, 4480, 180) : 0;
                m.draw(x, blend(y - lift, m.y, landing), grow);
            }

            ink.setAttribute('r', 350 * ease(mt, 4810, 640));
        }

        function tick(now) {
            if (previous !== null) {
                position = Math.min(END, position + (now - previous));
            }
            previous = now;
            drawField(position);
            if (position < END) {
                frame = requestAnimationFrame(tick);
            } else {
                frame = null;
            }
        }

        function playOnce() {
            if (reduced.matches) return;
            cancelAnimationFrame(frame);
            position = 0;
            previous = null;
            drawField(0);
            frame = requestAnimationFrame(tick);
        }

        function onScroll() {
            if (reduced.matches || hasPlayedOnScroll) return;
            if (window.scrollY > SCROLL_THRESHOLD) {
                hasPlayedOnScroll = true;
                window.removeEventListener('scroll', onScroll);
                playOnce();
            }
        }

        reduced.addEventListener('change', () => {
            if (reduced.matches) {
                cancelAnimationFrame(frame);
                frame = null;
                if (members) drawField(END);
            }
        });

        window.addEventListener('scroll', onScroll, { passive: true });
    }

    function boot() {
        document.querySelectorAll('[data-berbaris-animated-logo]').forEach(initAnimatedLogo);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
    document.addEventListener('livewire:navigated', boot);
})();
</script>
@endonce
@endif
