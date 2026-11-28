/**
 * UTSOB - Birthday 1 (Vintage Epistle & Celebration Studio)
 * 1:1 High-Fidelity Client Engine & Micro-Interactions
 * Includes Web Audio procedural sound synthesizer, ribbon drag,
 * candle hold-to-blow & microphone detection, wax seal breaking,
 * fountain pen handwriting stroke animator, ticket foil peeling,
 * and ambient particle physics.
 */
(function() {
    'use strict';

    // ==========================================
    // 1. PROCEDURAL WEB AUDIO SYNTHESIZER
    // ==========================================
    let audioCtx = null;
    let noiseBuffer = null;
    let penScratchNode = null;

    function getAudioContext() {
        if (!audioCtx) {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) return null;
            try {
                audioCtx = new AudioContextClass();
            } catch (e) {
                return null;
            }
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        if (!noiseBuffer && audioCtx) {
            const buffer = audioCtx.createBuffer(1, 2 * audioCtx.sampleRate, audioCtx.sampleRate);
            const data = buffer.getChannelData(0);
            for (let i = 0; i < data.length; i++) {
                data[i] = Math.random() * 2 - 1;
            }
            noiseBuffer = buffer;
        }
        return audioCtx;
    }

    function synthNoise({ type = 'bandpass', f = 800, f2 = null, q = 0.7, peak = 0.3, a = 0.04, dur = 0.4, delay = 0 } = {}) {
        const ctx = getAudioContext();
        if (!ctx || !noiseBuffer) return;

        const src = ctx.createBufferSource();
        src.buffer = noiseBuffer;

        const filter = ctx.createBiquadFilter();
        filter.type = type;
        filter.Q.value = q;

        const gain = ctx.createGain();
        const start = ctx.currentTime + delay;

        filter.frequency.setValueAtTime(f, start);
        if (f2) {
            filter.frequency.exponentialRampToValueAtTime(Math.max(10, f2), start + dur);
        }

        gain.gain.setValueAtTime(0.0001, start);
        gain.gain.exponentialRampToValueAtTime(peak, start + a);
        gain.gain.exponentialRampToValueAtTime(0.0001, start + dur);

        src.connect(filter);
        filter.connect(gain);
        gain.connect(ctx.destination);

        src.start(start, Math.random());
        src.stop(start + dur + 0.05);
    }

    function playSound(type) {
        switch (type) {
            case 'light':
                synthNoise({ type: 'bandpass', f: 300, f2: 1400, q: 0.8, peak: 0.16, a: 0.03, dur: 0.45 });
                break;
            case 'ribbon':
                synthNoise({ f: 700, f2: 2600, q: 0.9, peak: 0.12, a: 0.08, dur: 0.7 });
                break;
            case 'paper':
                synthNoise({ f: 1900, q: 0.8, peak: 0.1, a: 0.02, dur: 0.22 });
                synthNoise({ f: 1200, q: 0.8, peak: 0.07, a: 0.02, dur: 0.18, delay: 0.12 });
                break;
            case 'blow':
                synthNoise({ f: 650, q: 0.5, peak: 0.32, a: 0.14, dur: 1.0 });
                break;
            case 'seal':
                synthNoise({ type: 'highpass', f: 2600, q: 0.7, peak: 0.28, a: 0.003, dur: 0.07 });
                synthNoise({ type: 'lowpass', f: 320, q: 1.0, peak: 0.25, a: 0.005, dur: 0.14, delay: 0.02 });
                break;
            case 'stamp':
                synthNoise({ type: 'lowpass', f: 170, q: 1.2, peak: 0.55, a: 0.004, dur: 0.22 });
                synthNoise({ type: 'bandpass', f: 900, q: 1.0, peak: 0.08, a: 0.003, dur: 0.06 });
                break;
        }
    }

    function startPenScratch() {
        if (penScratchNode) return;
        const ctx = getAudioContext();
        if (!ctx || !noiseBuffer) return;

        const src = ctx.createBufferSource();
        src.buffer = noiseBuffer;
        src.loop = true;

        const filter = ctx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.value = 3300;
        filter.Q.value = 1.3;

        const gain = ctx.createGain();
        gain.gain.value = 0;

        src.connect(filter);
        filter.connect(gain);
        gain.connect(ctx.destination);
        src.start();

        const interval = window.setInterval(() => {
            gain.gain.setTargetAtTime(0.012 + 0.03 * Math.random(), ctx.currentTime, 0.02);
        }, 70);

        penScratchNode = {
            stop: () => {
                window.clearInterval(interval);
                gain.gain.setTargetAtTime(0, ctx.currentTime, 0.05);
                setTimeout(() => src.stop(), 300);
                penScratchNode = null;
            }
        };
    }

    function stopPenScratch() {
        if (penScratchNode) {
            penScratchNode.stop();
        }
    }

    function vibrate(ms) {
        try {
            navigator.vibrate?.(ms);
        } catch (e) {}
    }

    function playWithFadeIn(audio, dur = 3000) {
        if (!audio) return;
        audio.volume = 0;
        audio.play().then(() => {
            const start = performance.now();
            const step = (now) => {
                const p = Math.min(1, (now - start) / dur);
                audio.volume = p * p;
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }).catch(() => {
            audio.volume = 1;
        });
    }

    // ==========================================
    // 2. MAIN TEMPLATE INITIALIZER
    // ==========================================
    window.initBirthday1Template = function(containerId, options = {}) {
        const root = document.getElementById(containerId) || document.querySelector('.b1');
        if (!root) return;

        const data = options.data || {};
        const bgMusic = root.querySelector('audio');
        const scroller = root.querySelector('.b1-scroll') || root;
        const ambientBox = root.querySelector('.ambient');

        let isOpened = false;
        let isBlown = false;
        let currentLang = root.getAttribute('data-lang') || 'bn';

        // ------------------------------------------
        // A. Ambient Sparkles & Falling Petals
        // ------------------------------------------
        function createSparkles() {
            if (!ambientBox) return;
            ambientBox.innerHTML = '';
            for (let i = 0; i < 16; i++) {
                const s = document.createElement('span');
                s.className = 'spark';
                s.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 0 C13 8 16 11 24 12 C16 13 13 16 12 24 C11 16 8 13 0 12 C8 11 11 8 12 0Z" fill="currentColor"/></svg>';
                const isEdge = Math.random() < 0.7;
                s.style.left = (isEdge ? (Math.random() < 0.5 ? 4 + 18 * Math.random() : 78 + 18 * Math.random()) : 20 + 60 * Math.random()) + '%';
                s.style.top = (3 + 92 * Math.random()) + '%';
                const size = 7 + 9 * Math.random();
                s.style.width = s.style.height = size + 'px';
                s.style.animationDelay = (6 * Math.random()) + 's';
                s.style.animationDuration = (3.5 + 3 * Math.random()) + 's';
                ambientBox.appendChild(s);
            }
        }
        createSparkles();

        function spawnPetal(targetContainer, opts = {}) {
            const container = targetContainer || ambientBox;
            if (!container) return;
            const img = document.createElement('img');
            img.src = '/templates/birthday_1/petal.webp';
            img.className = opts.cls || 'amb-petal';
            img.alt = '';
            const w = container.clientWidth || 400;
            const h = container.clientHeight || 700;
            const size = (opts.size || 20) * (0.7 + 0.6 * Math.random());
            img.style.width = size + 'px';
            img.style.left = (Math.random() * w) + 'px';
            img.style.position = 'absolute';
            container.appendChild(img);

            const sway = 30 + 50 * Math.random();
            const totalRot = (Math.random() - 0.5) * 720;
            const keyframes = [];
            for (let step = 0; step <= 6; step++) {
                keyframes.push({
                    transform: `translate(${Math.sin(1.3 * step) * sway}px, ${(h + 80) * step / 6}px) rotate(${totalRot * step / 6}deg) rotateX(${50 * step}deg)`,
                    opacity: step === 6 ? 0.6 : 0.95
                });
            }
            const anim = img.animate(keyframes, {
                duration: opts.dur || (9000 + 4000 * Math.random()),
                delay: opts.delay || 0,
                easing: 'linear',
                fill: 'both'
            });
            anim.onfinish = () => img.remove();
        }

        // Periodic Petal Spawner
        let petalTimer = setInterval(() => {
            if (!document.hidden && isOpened) {
                spawnPetal(ambientBox);
            }
        }, 9000);

        // ------------------------------------------
        // B. Cover Ribbon Drag & Open
        // ------------------------------------------
        const coverScene = root.querySelector('.sc-cover');
        const pullZone = root.querySelector('.pull-zone');
        const pullArrow = root.querySelector('.pull-arrow');
        const coverHint = root.querySelector('.cover-hint');
        const tapOpenBtn = root.querySelector('.cover-hint .soft-link');

        let dragStartX = null;
        let dragStartY = null;

        function openCover() {
            if (isOpened) return;
            isOpened = true;

            getAudioContext();
            playSound('ribbon');
            vibrate(30);

            if (bgMusic) {
                playWithFadeIn(bgMusic);
            }

            if (coverScene) {
                coverScene.classList.add('opened');
            }

            setTimeout(() => {
                if (coverScene) coverScene.classList.add('push');
                setTimeout(() => {
                    playSound('paper');
                    if (coverScene) coverScene.classList.remove('on');
                    initCandleScene();
                }, 650);
            }, 500);
        }

        // Tap open button or hint
        if (tapOpenBtn) {
            tapOpenBtn.classList.add('on');
            tapOpenBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                openCover();
            });
            tapOpenBtn.addEventListener('touchend', (e) => {
                e.stopPropagation();
                openCover();
            });
        }
        if (coverHint) {
            coverHint.addEventListener('click', openCover);
        }

        function handleDragStart(clientX, clientY) {
            dragStartX = clientX;
            dragStartY = clientY;
            getAudioContext();
        }

        function handleDragMove(clientX, clientY) {
            if (dragStartX === null) return;
            const dx = clientX - dragStartX;
            if (pullArrow) {
                pullArrow.style.transform = `translateX(${Math.max(-40, Math.min(60, dx))}px)`;
            }
            if (Math.abs(dx) > 40) {
                dragStartX = null;
                dragStartY = null;
                openCover();
            }
        }

        function handleDragEnd(clientX, clientY) {
            if (dragStartX === null) return;
            const dx = Math.abs(clientX - dragStartX);
            const dy = Math.abs(clientY - dragStartY);
            dragStartX = null;
            dragStartY = null;
            if (pullArrow) pullArrow.style.transform = '';
            if (dx < 15 && dy < 15) {
                openCover();
            }
        }

        if (pullZone) {
            pullZone.addEventListener('pointerdown', (e) => {
                handleDragStart(e.clientX, e.clientY);
                try { pullZone.setPointerCapture(e.pointerId); } catch (err) {}
            });
            pullZone.addEventListener('pointermove', (e) => {
                handleDragMove(e.clientX, e.clientY);
            });
            pullZone.addEventListener('pointerup', (e) => {
                handleDragEnd(e.clientX, e.clientY);
            });
            pullZone.addEventListener('pointercancel', () => {
                dragStartX = null;
                dragStartY = null;
                if (pullArrow) pullArrow.style.transform = '';
            });

            pullZone.addEventListener('touchstart', (e) => {
                if (e.touches && e.touches[0]) {
                    handleDragStart(e.touches[0].clientX, e.touches[0].clientY);
                }
            }, { passive: true });
            pullZone.addEventListener('touchmove', (e) => {
                if (e.touches && e.touches[0]) {
                    handleDragMove(e.touches[0].clientX, e.touches[0].clientY);
                }
            }, { passive: true });
            pullZone.addEventListener('touchend', (e) => {
                if (e.changedTouches && e.changedTouches[0]) {
                    handleDragEnd(e.changedTouches[0].clientX, e.changedTouches[0].clientY);
                }
            }, { passive: true });

            pullZone.addEventListener('click', openCover);
            pullZone.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openCover();
                }
            });
        }

        // Tapping anywhere on the cover image also triggers opening
        if (coverScene) {
            const coverImg = coverScene.querySelector('img.full');
            if (coverImg) {
                coverImg.style.cursor = 'pointer';
                coverImg.addEventListener('click', (e) => {
                    if (!e.target.closest('.lang')) {
                        openCover();
                    }
                });
            }
        }

        setTimeout(() => {
            if (coverScene) coverScene.classList.add('ready');
            root.classList.add('ready');
        }, 100);

        // ------------------------------------------
        // C. Polaroid Candle & Wish Scene
        // ------------------------------------------
        const wishScene = root.querySelector('.sc-wish');
        const polaBig = root.querySelector('.pola-big');
        const polaWin = root.querySelector('.pola-win');
        const blowUi = root.querySelector('.blow-ui');
        const holdBtn = root.querySelector('.hold');
        const meterCircle = root.querySelector('.hold .meter');
        const micBtn = root.querySelector('.blow-ui .soft-link');
        const touchHint = root.querySelector('.wish-hint');
        const heartsBox = root.querySelector('.hearts');

        let candleState = 'idle'; // idle, lit, blowing, blown
        let blowProgress = 0;
        let blowRaf = null;
        let isHolding = false;
        let micStream = null;
        let micAnalyser = null;

        function initCandleScene() {
            if (!wishScene) return;
            wishScene.classList.add('on');
            candleState = 'ready';
        }

        function lightCandle() {
            if (candleState !== 'ready') return;
            candleState = 'lit';
            playSound('light');
            vibrate(20);

            wishScene.classList.add('started');
            if (touchHint) touchHint.style.display = 'none';

            const introImg = polaWin?.querySelector('.v-intro');
            const revealImg = polaWin?.querySelector('.v-reveal');

            if (introImg) introImg.classList.remove('on');
            if (revealImg) revealImg.classList.add('on');

            setTimeout(() => {
                if (blowUi) blowUi.classList.add('on');
                startBlowMonitor();
            }, 600);
        }

        if (polaBig) {
            polaBig.addEventListener('click', () => {
                if (candleState === 'ready') {
                    lightCandle();
                }
            });
        }
        if (touchHint) {
            touchHint.addEventListener('click', lightCandle);
        }

        function spawnHearts() {
            if (!heartsBox) return;
            for (let i = 0; i < 9; i++) {
                const heart = document.createElement('i');
                heart.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 4.5 6.7 4.5c2.1 0 3.6 1.2 5.3 3.1 1.7-1.9 3.2-3.1 5.3-3.1 3.7 0 5.8 3.9 4.3 7.3C19.5 16.4 12 21 12 21z" fill="currentColor"/></svg>';
                heartsBox.appendChild(heart);
                const xOffset = (Math.random() - 0.5) * 220;
                const yOffset = -160 - 140 * Math.random();
                const scale = 0.6 + 0.9 * Math.random();

                heart.animate([
                    { transform: 'translate(-50%, 0) scale(0.2)', opacity: 0 },
                    { opacity: 1, offset: 0.25 },
                    { transform: `translate(calc(-50% + ${xOffset}px), ${yOffset}px) scale(${scale}) rotate(${xOffset / 8}deg)`, opacity: 0 }
                ], {
                    duration: 1800 + 700 * Math.random(),
                    delay: 90 * i,
                    easing: 'cubic-bezier(.2,.6,.3,1)',
                    fill: 'both'
                }).onfinish = () => heart.remove();
            }
        }

        function extinguishCandle() {
            if (candleState === 'blown') return;
            candleState = 'blown';
            cancelAnimationFrame(blowRaf);

            if (micStream) {
                micStream.getTracks().forEach(t => t.stop());
                micStream = null;
            }

            playSound('blow');
            vibrate(30);

            const revealImg = polaWin?.querySelector('.v-reveal');
            const blowImg = polaWin?.querySelector('.v-blow');
            if (revealImg) revealImg.classList.remove('on');
            if (blowImg) blowImg.classList.add('on');

            if (blowUi) blowUi.classList.remove('on');

            spawnHearts();
            for (let i = 0; i < 16; i++) {
                spawnPetal(root.querySelector('.petal-fall'), { size: 24, dur: 2200 + 1000 * Math.random(), delay: 400 * Math.random() });
            }

            setTimeout(() => {
                playSound('paper');
                wishScene.classList.remove('on');
                root.classList.remove('locked');
                initTitleReveal();
            }, 2000);
        }

        function startBlowMonitor() {
            let lastTime = performance.now();
            const pcm = new Float32Array(1024);

            const check = (now) => {
                if (candleState !== 'lit') return;
                const dt = Math.min(0.05, (now - lastTime) / 1000);
                lastTime = now;

                let micLevel = 0;
                if (micAnalyser) {
                    micAnalyser.getFloatTimeDomainData(pcm);
                    let sum = 0;
                    for (let i = 0; i < pcm.length; i++) sum += pcm[i] * pcm[i];
                    micLevel = Math.sqrt(sum / pcm.length);
                }

                const delta = isHolding ? dt / 0.8 : (micLevel > 0.09 ? dt / 1.1 : -dt / 1.5);
                blowProgress = Math.max(0, Math.min(1, blowProgress + delta));

                if (meterCircle) {
                    meterCircle.style.strokeDashoffset = String(276.5 * (1 - blowProgress));
                }

                if (blowProgress >= 1) {
                    extinguishCandle();
                    return;
                }
                blowRaf = requestAnimationFrame(check);
            };
            blowRaf = requestAnimationFrame(check);
        }

        if (holdBtn) {
            const startHold = (e) => { e.preventDefault(); isHolding = true; holdBtn.classList.add('pressing'); };
            const stopHold = () => { isHolding = false; holdBtn.classList.remove('pressing'); };

            holdBtn.addEventListener('pointerdown', startHold);
            holdBtn.addEventListener('pointerup', stopHold);
            holdBtn.addEventListener('pointercancel', stopHold);
            holdBtn.addEventListener('keydown', (e) => {
                if (e.key === ' ' || e.key === 'Enter') { e.preventDefault(); startHold(e); }
            });
            holdBtn.addEventListener('keyup', stopHold);
        }

        if (micBtn) {
            micBtn.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: false, noiseSuppression: false } });
                    const ctx = getAudioContext();
                    if (!ctx) return;
                    const analyser = ctx.createAnalyser();
                    analyser.fftSize = 1024;
                    ctx.createMediaStreamSource(stream).connect(analyser);
                    micStream = stream;
                    micAnalyser = analyser;
                    micBtn.textContent = (currentLang === 'bn') ? 'এবার মাইকে ফুঁ দাও…' : 'Blow into the mic now…';
                    micBtn.disabled = true;
                } catch (err) {
                    micBtn.style.display = 'none';
                }
            });
        }

        // ------------------------------------------
        // D. Title Section Sequential Reveal
        // ------------------------------------------
        const titleSec = root.querySelector('.s-title');

        function initTitleReveal() {
            if (!titleSec) return;
            const timeline = [
                ['bow', 250],
                ['for', 650],
                ['happy', 900],
                ['box', 900],
                ['ded', 2200],
                ['under', 2900],
                ['name', 3200],
                ['meta', 3500],
                ['bn', 3800],
                ['seal', 4200]
            ];

            titleSec.classList.add('in-title');

            timeline.forEach(([name, delay]) => {
                setTimeout(() => {
                    const el = titleSec.querySelector(`.t-${name}`);
                    if (el) el.classList.add('in');
                    if (name === 'seal') {
                        playSound('stamp');
                        vibrate(25);
                    }
                }, delay);
            });
        }

        // ------------------------------------------
        // E. Memory Gallery & Lightbox
        // ------------------------------------------
        const lightbox = root.querySelector('.lightbox');
        const lbCard = root.querySelector('.lb-card');
        const memCards = root.querySelectorAll('.s-memories .mem');

        memCards.forEach((card, idx) => {
            card.addEventListener('click', () => {
                if (!lightbox || !lbCard) return;
                playSound('paper');
                lbCard.innerHTML = card.innerHTML;
                lightbox.classList.add('on');
            });
        });

        if (lightbox) {
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target.closest('.sr-only')) {
                    lightbox.classList.remove('on');
                }
            });
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && lightbox.classList.contains('on')) {
                    lightbox.classList.remove('on');
                }
            });
        }

        // ------------------------------------------
        // F. Open-When Envelopes
        // ------------------------------------------
        const oweButtons = root.querySelectorAll('.owe');
        oweButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                btn.classList.add('read');
                playSound('seal');
                vibrate(20);
                const title = btn.querySelector('span')?.textContent || '';
                const secret = btn.getAttribute('data-secret') || '';
                if (lightbox && lbCard) {
                    lbCard.innerHTML = `<div class="lb-note"><h3>${title}</h3><p>${secret}</p></div>`;
                    lightbox.classList.add('on');
                }
            });
        });

        // ------------------------------------------
        // G. Hanging Clothespin Tags Sway
        // ------------------------------------------
        const noteTags = root.querySelectorAll('.s-notes .note');
        noteTags.forEach((tag) => {
            tag.addEventListener('click', () => {
                tag.classList.remove('in', 'again');
                void tag.offsetWidth; // Force reflow
                tag.classList.add('in', 'again');
                playSound('paper');
            });
        });

        // ------------------------------------------
        // H. Gift Coupon Stickers Drag & Peel
        // ------------------------------------------
        const tickets = root.querySelectorAll('.s-gifts .ticket');
        tickets.forEach((ticket) => {
            const sticker = ticket.querySelector('.sticker');
            if (!sticker) return;

            let peelStart = null;
            let currentX = 0;
            let ticketWidth = ticket.offsetWidth || 300;

            const peelOff = () => {
                sticker.classList.add('off');
                playSound('paper');
                vibrate(15);
            };

            sticker.addEventListener('pointerdown', (e) => {
                peelStart = e.clientX;
                ticketWidth = ticket.offsetWidth || 300;
                currentX = 0;
                sticker.classList.add('dragging');
                try { sticker.setPointerCapture(e.pointerId); } catch (err) {}
                getAudioContext();
            });

            sticker.addEventListener('pointermove', (e) => {
                if (peelStart === null) return;
                currentX = Math.max(0, e.clientX - peelStart);
                sticker.style.transform = `translateX(${currentX * 0.9}px) rotate(${currentX * 0.05}deg)`;
                sticker.style.boxShadow = `${-(0.04 * currentX)}px ${0.05 * currentX}px ${0.12 * currentX}px rgba(40,15,10,.35)`;
            });

            const endPeel = () => {
                if (peelStart === null) return;
                peelStart = null;
                sticker.classList.remove('dragging');
                sticker.style.transform = '';
                sticker.style.boxShadow = '';
                if (currentX > 0.32 * ticketWidth || currentX < 6) {
                    peelOff();
                }
            };

            sticker.addEventListener('pointerup', endPeel);
            sticker.addEventListener('pointercancel', endPeel);
        });

        // ------------------------------------------
        // I. Letter Wax Seal Crack & Fountain Pen Writing
        // ------------------------------------------
        const envSealBtn = root.querySelector('.env-seal');
        const envWrap = root.querySelector('.env-wrap');
        const letterSheet = root.querySelector('.sheet');
        const inkContainer = root.querySelector('.sheet .ink');
        const penNib = root.querySelector('.sheet .nib');
        const skipBtn = root.querySelector('.s-letters .skip');

        let isWriting = false;
        let penRaf = null;

        function finishWriting() {
            isWriting = false;
            stopPenScratch();
            cancelAnimationFrame(penRaf);
            if (penNib) penNib.classList.remove('on');
            if (inkContainer) inkContainer.classList.remove('writing');
            if (skipBtn) skipBtn.style.display = 'none';

            const lines = inkContainer?.querySelectorAll('.ln') || [];
            lines.forEach((l) => {
                l.classList.add('done');
                l.style.clipPath = '';
            });
        }

        if (skipBtn) {
            skipBtn.addEventListener('click', finishWriting);
        }

        function writeLetter() {
            if (!inkContainer || !penNib) return;
            isWriting = true;
            if (skipBtn) skipBtn.style.display = 'inline-block';
            penNib.classList.add('on');
            inkContainer.classList.add('writing');

            const lines = Array.from(inkContainer.querySelectorAll('.ln'));
            let currentLineIdx = 0;

            function runLine(idx) {
                if (!isWriting) return;
                if (idx >= lines.length) {
                    finishWriting();
                    return;
                }

                const line = lines[idx];
                const innerSpan = line.querySelector('span') || line;
                const lineWidth = Math.max(10, innerSpan.offsetWidth);
                const isSig = line.classList.contains('sig');
                const sigOffset = isSig ? line.offsetWidth - lineWidth : 0;

                const startLeft = inkContainer.offsetLeft + line.offsetLeft + sigOffset;
                const startTop = inkContainer.offsetTop + line.offsetTop + line.offsetHeight * 0.82;
                const duration = Math.max(800, lineWidth * 9.5);
                const startTime = performance.now();

                startPenScratch();

                function step(now) {
                    if (!isWriting) return;
                    const elapsed = now - startTime;
                    const progress = Math.min(1, elapsed / duration);

                    const rightInset = Math.max(0, 100 - (sigOffset + progress * lineWidth) / line.offsetWidth * 100);
                    line.style.clipPath = `inset(-20% ${rightInset}% -20% 0)`;

                    const nibX = startLeft + progress * lineWidth;
                    const nibY = startTop - penNib.offsetHeight * 0.98 + 1.5 * Math.sin(now / 45);
                    penNib.style.transform = `translate(${nibX}px, ${nibY}px)`;

                    if (progress < 1) {
                        penRaf = requestAnimationFrame(step);
                    } else {
                        stopPenScratch();
                        line.classList.add('done');
                        line.style.clipPath = '';
                        const nextIsGap = line.nextElementSibling?.classList.contains('gap');
                        setTimeout(() => runLine(idx + 1), nextIsGap ? 800 : 250);
                    }
                }
                penRaf = requestAnimationFrame(step);
            }

            runLine(0);
        }

        if (envSealBtn) {
            envSealBtn.addEventListener('click', async () => {
                if (envWrap.classList.contains('cracked')) return;
                playSound('seal');
                vibrate(35);

                envWrap.classList.add('cracked');
                await new Promise(r => setTimeout(r, 700));

                playSound('paper');
                envWrap.classList.add('away');
                await new Promise(r => setTimeout(r, 600));

                envWrap.style.display = 'none';
                if (letterSheet) letterSheet.classList.add('show');

                setTimeout(writeLetter, 400);
            });
        }

        // ------------------------------------------
        // J. Reply Form Envelope Folding & Flying
        // ------------------------------------------
        const replyForm = root.querySelector('.card-form');
        const replyTextarea = root.querySelector('.card-form textarea');
        const rEnv = root.querySelector('.r-env');
        const rSeal = root.querySelector('.r-seal');
        const rBouquet = root.querySelector('.r-bouquet');
        const sendBtn = root.querySelector('button.send');
        const replyStage = root.querySelector('.reply-stage');

        if (replyForm) {
            replyForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = replyTextarea?.value.trim();
                if (!text) return;

                sendBtn.disabled = true;
                sendBtn.textContent = (currentLang === 'bn') ? 'পাঠানো হচ্ছে…' : 'Sending…';

                replyForm.classList.add('folding');
                playSound('paper');
                await new Promise(r => setTimeout(r, 900));

                if (rEnv) rEnv.classList.add('on');
                if (rSeal) rSeal.classList.add('on');
                playSound('stamp');
                vibrate(25);
                await new Promise(r => setTimeout(r, 700));

                if (rEnv) rEnv.classList.add('fly');
                if (rSeal) rSeal.classList.add('fly');
                playSound('ribbon');
                await new Promise(r => setTimeout(r, 900));

                if (rBouquet) rBouquet.classList.add('on');
                for (let i = 0; i < 8; i++) {
                    spawnPetal(replyStage, { size: 24, dur: 3500 + 1000 * Math.random(), delay: 200 * i });
                }

                sendBtn.style.display = 'none';
                const successMsg = document.createElement('p');
                successMsg.className = 'sent';
                successMsg.textContent = (currentLang === 'bn') 
                    ? 'তোমার চিরকুট পৌঁছে গেছে ' + (data.from || '') + '-এর কাছে'
                    : 'Your note reached ' + (data.from || '');
                replyStage.after(successMsg);
            });
        }

        // ------------------------------------------
        // K. Scroll-Triggered Day to Evening Background
        // ------------------------------------------
        const bgPaper = root.querySelector('.bg-paper-img');
        const bgEvening = root.querySelector('.bg-evening-img');

        function onScroll() {
            const scrollTop = scroller.scrollTop || window.scrollY || 0;
            const scrollHeight = scroller.scrollHeight || document.body.scrollHeight || 1;
            const progress = scrollTop / (scrollHeight - (scroller.clientHeight || window.innerHeight));

            if (progress > 0.45) {
                if (bgPaper) bgPaper.classList.remove('on');
                if (bgEvening) bgEvening.classList.add('on');
            } else {
                if (bgPaper) bgPaper.classList.add('on');
                if (bgEvening) bgEvening.classList.remove('on');
            }
        }

        scroller.addEventListener('scroll', onScroll, { passive: true });

        // Scroll Hint Buttons
        root.querySelectorAll('button.hint').forEach((hint) => {
            hint.addEventListener('click', (e) => {
                const nextSec = e.currentTarget.closest('.sec')?.nextElementSibling;
                if (nextSec) {
                    nextSec.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // ------------------------------------------
        // L. Floating Music Player Controller
        // ------------------------------------------
        const musicWidget = root.querySelector('.music');
        const musicToggle = root.querySelector('.music__toggle');
        const musicPlayBtn = root.querySelector('.music__play');

        if (musicWidget && bgMusic) {
            if (musicToggle) {
                musicToggle.addEventListener('click', () => {
                    musicWidget.classList.toggle('is-open');
                });
            }
            if (musicPlayBtn) {
                musicPlayBtn.addEventListener('click', () => {
                    if (bgMusic.paused) {
                        bgMusic.play().catch(() => {});
                        musicPlayBtn.setAttribute('aria-pressed', 'true');
                        musicWidget.classList.add('is-playing');
                    } else {
                        bgMusic.pause();
                        musicPlayBtn.setAttribute('aria-pressed', 'false');
                        musicWidget.classList.remove('is-playing');
                    }
                });
            }

            bgMusic.addEventListener('play', () => {
                musicWidget.classList.add('is-playing');
                if (musicPlayBtn) musicPlayBtn.setAttribute('aria-pressed', 'true');
            });
            bgMusic.addEventListener('pause', () => {
                musicWidget.classList.remove('is-playing');
                if (musicPlayBtn) musicPlayBtn.setAttribute('aria-pressed', 'false');
            });
        }

        // Document visibility listener for audio pause/resume
        document.addEventListener('visibilitychange', () => {
            if (!bgMusic) return;
            if (document.hidden) {
                if (!bgMusic.paused) {
                    bgMusic.dataset.wasPlaying = 'true';
                    bgMusic.pause();
                }
            } else {
                if (bgMusic.dataset.wasPlaying === 'true') {
                    delete bgMusic.dataset.wasPlaying;
                    bgMusic.play().catch(() => {});
                }
            }
        });

        // ------------------------------------------
        // M. Bilingual Language Switcher
        // ------------------------------------------
        const langBtns = root.querySelectorAll('.lang button');
        langBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const lang = btn.getAttribute('data-lang');
                if (!lang || lang === currentLang) return;
                currentLang = lang;
                root.setAttribute('data-lang', lang);
                langBtns.forEach(b => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
                // Toggle text elements with lang alternates
                root.querySelectorAll('[data-bn][data-en]').forEach(el => {
                    el.textContent = el.getAttribute(`data-${lang}`) || '';
                });
            });
        });

        // Intersection observer for section entrance
        const rvObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    rvObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        root.querySelectorAll('.rv:not(.in)').forEach(el => rvObserver.observe(el));
    };

    // Auto-initialize if root present
    function autoInit() {
        const root = document.querySelector('.b1');
        if (root) {
            window.initBirthday1Template(root.id || 'utsobBirthday1Root');
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', autoInit);
    } else {
        autoInit();
    }
})();
