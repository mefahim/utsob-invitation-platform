<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} — Preview</title>
    
    <!-- Google Fonts: Dual-Script Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Serif+Bengali:wght@300;400;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Alpine.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F8F9FA;
            font-family: var(--utsob-font-body-latin, 'Plus Jakarta Sans', sans-serif);
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-start items-center p-2 sm:p-4">
    <div id="utsobPreviewContainer" class="w-full max-w-lg mx-auto transition-all duration-300">
        {!! $renderedHtml !!}
    </div>

    <!-- Real-Time postMessage Bridge Receiver (Sub-30ms updates) -->
    <script>
        (function() {
            window.addEventListener('message', function(event) {
                if (!event.data || event.data.type !== 'UTSOB_STUDIO_UPDATE') return;

                const startTime = performance.now();
                const payload = event.data.payload;
                if (!payload) return;

                const scope = document.querySelector('.utsob-theme-scope');

                // 1. Theme Color Updates
                if (payload.theme && payload.theme.colors && scope) {
                    const c = payload.theme.colors;
                    if (c.primary) scope.style.setProperty('--utsob-color-primary', c.primary);
                    if (c.secondary) scope.style.setProperty('--utsob-color-secondary', c.secondary);
                    if (c.accent) scope.style.setProperty('--utsob-color-accent', c.accent);
                    if (c.background) scope.style.setProperty('--utsob-color-background', c.background);
                    if (c.text_main) scope.style.setProperty('--utsob-color-text-main', c.text_main);
                    if (c.text_muted) scope.style.setProperty('--utsob-color-text-muted', c.text_muted);
                }

                // 2. Direct DOM Field Updates
                if (payload.hero) {
                    const h = payload.hero;
                    
                    // Title
                    const titleEl = document.querySelector('[data-field="title"]');
                    if (titleEl && h.title !== undefined) {
                        titleEl.textContent = h.title || 'Celebration Title';
                    }

                    // Honorees
                    const honoreesEl = document.querySelector('[data-field="honorees"]');
                    if (honoreesEl) {
                        if (h.honorees && h.honorees.trim() !== '') {
                            honoreesEl.textContent = h.honorees;
                            honoreesEl.classList.remove('hidden');
                        } else {
                            honoreesEl.classList.add('hidden');
                        }
                    }

                    // Date
                    const dateEl = document.querySelector('[data-field="date"]');
                    if (dateEl) {
                        const val = dateEl.querySelector('.content-val');
                        if (h.date && h.date.trim() !== '') {
                            if (val) val.textContent = h.date;
                            dateEl.classList.remove('hidden');
                        } else {
                            dateEl.classList.add('hidden');
                        }
                    }

                    // Time
                    const timeEl = document.querySelector('[data-field="time"]');
                    if (timeEl) {
                        const val = timeEl.querySelector('.content-val');
                        if (h.time && h.time.trim() !== '') {
                            if (val) val.textContent = h.time;
                            timeEl.classList.remove('hidden');
                        } else {
                            timeEl.classList.add('hidden');
                        }
                    }

                    // Venue
                    const venueEl = document.querySelector('[data-field="venue"]');
                    if (venueEl) {
                        const val = venueEl.querySelector('.content-val');
                        if (h.venue && h.venue.trim() !== '') {
                            if (val) val.textContent = h.venue;
                            venueEl.classList.remove('hidden');
                        } else {
                            venueEl.classList.add('hidden');
                        }
                    }

                    // Quote
                    const quoteEl = document.querySelector('[data-field="quote"]');
                    if (quoteEl) {
                        const val = quoteEl.querySelector('.content-val');
                        if (h.quote && h.quote.trim() !== '') {
                            if (val) val.textContent = h.quote;
                            quoteEl.classList.remove('hidden');
                        } else {
                            quoteEl.classList.add('hidden');
                        }
                    }
                }

                const elapsed = performance.now() - startTime;

                // Send ACK back to parent with measurement
                if (window.parent && window.parent !== window) {
                    window.parent.postMessage({
                        type: 'UTSOB_STUDIO_ACK',
                        elapsed_ms: elapsed,
                        timestamp: Date.now()
                    }, '*');
                }
            });

            // Signal frame ready
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({ type: 'UTSOB_FRAME_READY' }, '*');
            }
        })();
    </script>
</body>
</html>
