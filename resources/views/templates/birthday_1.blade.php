@php
    $theme = $theme ?? [];
    $data = array_merge([
        'to' => 'নুসরাত',
        'from' => 'রাহাত',
        'birthday' => '2026-11-02',
        'age' => '২৫',
        'birthday_formatted' => '২ নভেম্বর ২০২৬',
        'bangla_date' => 'সোমবার · ১৭ কার্তিক ১৪৩৩ বঙ্গাব্দ',
        'short_date' => '২ নভে ২০২৬',
        'dedication' => 'আমার প্রিয় মানুষটাকে',
        'days_together' => '৮৬৪',
        'music_title' => 'Acoustic Memories',
        'music_artist' => 'UTSOB Studio',
        'notes' => [
            ['title' => 'অনেক হাসি', 'text' => 'সারা বছর যেন এমন করেই হাসো, যেমন প্রথম দিন হেসেছিলে।'],
            ['title' => 'নতুন শহর', 'text' => 'এই বছর একসাথে সিলেট যাবো, চা-বাগানে হাঁটবো।'],
            ['title' => 'নিশ্চিন্ত ঘুম', 'text' => 'কোনো ডেডলাইন যেন তোমার ঘুম কেড়ে না নেয়।'],
            ['title' => 'স্বপ্নের কাছে', 'text' => 'যা চাও, প্রতিদিন তার এক ধাপ কাছে যাও।'],
        ],
        'memories' => [
            ['src' => asset('templates/birthday_1/memory-1.webp'), 'caption' => 'কাশবনে প্রথম হাঁটা', 'date' => '১২ অক্টোবর ২০২৪'],
            ['src' => asset('templates/birthday_1/memory-2.webp'), 'caption' => 'ছাদের সেই সন্ধ্যা', 'date' => '২০ জানুয়ারি ২০২৫'],
            ['src' => asset('templates/birthday_1/memory-3.webp'), 'caption' => 'বৃষ্টির রাত', 'date' => '৩ জুলাই ২০২৫'],
            ['src' => asset('templates/birthday_1/memory-4.webp'), 'caption' => 'তোমার গত জন্মদিন', 'date' => '২ নভেম্বর ২০২৫'],
        ],
        'letter' => [
            'greeting' => 'প্রিয় নুসরাত,',
            'paragraphs' => [
                'আজ তোমার জন্মদিন, আর আমি সকাল থেকে ভাবছি কী লিখবো। শেষে বুঝলাম, সব কথা লেখা যায় না, কিছু কথা শুধু অনুভব করা যায়।',
                'তোমার সাথে কাটানো প্রতিটা দিন আমার কাছে ছোট্ট উৎসবের মতো — বৃষ্টির বিকেলে চা, রিকশায় অকারণ ঘোরা, তোমার হঠাৎ হেসে ফেলা।',
                'এই নতুন বছরে আরও সাহসী হও, আরও হাসো। আমি পাশে আছি, সবসময়।',
            ],
            'signoff' => 'তোমারই,',
            'signature' => 'রাহাত',
        ],
        'open_when' => [
            ['title' => 'খুলো যখন মন খারাপ', 'text' => 'মনে রেখো, তুমি একা নও। একটা ফোন দাও — আমি চা নিয়ে চলে আসবো।'],
            ['title' => 'খুলো যখন আমাকে মিস করো', 'text' => 'চোখ বন্ধ করো। ছাদের সেই সন্ধ্যাটা মনে করো। আমি ওখানেই আছি।'],
            ['title' => 'খুলো পরের জন্মদিনে', 'text' => 'আরেকটা বছর একসাথে! এবারের ইচ্ছেটা কি পূরণ হয়েছে?'],
        ],
        'coupons' => [
            ['title' => 'একটা লম্বা রিকশা রাইড', 'text' => 'যেকোনো সন্ধ্যায়, যতক্ষণ চাও'],
            ['title' => 'আনলিমিটেড ফুচকা', 'text' => 'এক দিনের জন্য, কোনো প্রশ্ন নয়'],
            ['title' => 'পুরো একটা দিন তোমার', 'text' => 'সেদিন সব সিদ্ধান্ত তুমি নেবে'],
        ],
    ], $data ?? ($payload['data'] ?? []));

    $lang = $data['lang'] ?? 'bn';
    $isEmbed = $isEmbed ?? false;
@endphp

<!-- Luxury Typography: Google Fonts for Bengali & English Handcraft -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;500;600&family=Atma:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,600&family=Galada&family=Great+Vibes&family=Hind+Siliguri:wght@400;500;600&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">

@php
    $b1CssPath = public_path('css/templates/birthday_1.css');
    $b1CssVersion = file_exists($b1CssPath) ? filemtime($b1CssPath) : time();
    $b1JsPath = public_path('js/templates/birthday_1.js');
    $b1JsVersion = file_exists($b1JsPath) ? filemtime($b1JsPath) : time();
@endphp
<!-- Scoped Template Stylesheet -->
<link rel="stylesheet" href="{{ asset('css/templates/birthday_1.css') }}?v={{ $b1CssVersion }}">

<div class="b1-stage">
    <div id="utsobBirthday1Root" 
         class="b1 locked {{ $isEmbed ? 'is-embed' : '' }}" 
         data-lang="{{ $lang }}" 
         lang="{{ $lang }}" 
         data-lenis-prevent="true">

        <!-- Ambient Atmospheric Background -->
        <div class="bg" aria-hidden="true">
            <img class="bgv bg-paper-img on" src="{{ asset('templates/birthday_1/bg-paper-poster.jpg') }}" alt="">
            <img class="bgv bg-evening-img" src="{{ asset('templates/birthday_1/bg-evening-poster.jpg') }}" alt="">
            <div class="ambient"></div>
        </div>

        <!-- Scrollable Invitation Body -->
        <div class="b1-scroll">
            <main>

                <!-- SECTION 3: Hero Title Section -->
                <section class="sec s-title">
                    <img class="t-bow" src="{{ asset('templates/birthday_1/bow.webp') }}" alt="" aria-hidden="true">
                    
                    <div class="t-stamp" aria-hidden="true">
                        <img src="{{ asset('templates/birthday_1/stamp.webp') }}" alt="">
                        <span>{{ $data['short_date'] }}</span>
                    </div>

                    <div class="title-box">
                        @if(!empty($data['from']))
                            <p class="t-for st" data-bn="{{ $data['from'] }}-এর পক্ষ থেকে" data-en="from {{ $data['from'] }}">
                                {{ $data['from'] }}-এর পক্ষ থেকে
                            </p>
                        @endif

                        <h1 class="t-happy" data-bn="শুভ জন্মদিন" data-en="Happy Birthday">
                            শুভ জন্মদিন
                        </h1>

                        @if(!empty($data['dedication']))
                            <p class="t-ded">{{ $data['dedication'] }}</p>
                        @endif

                        <svg class="t-under" viewBox="0 0 300 26" aria-hidden="true">
                            <path pathLength="1" d="M6 16 C 60 6, 110 22, 160 12 S 250 6, 280 14 M268 6 c 6 -8 18 -2 10 8 l -6 6 l -7 -6 c -8 -9 3 -15 9 -8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        </svg>

                        <p class="t-name st">{{ $data['to'] }}</p>

                        <p class="t-meta st">
                            {{ $data['age'] }}-এ পা দিলে · {{ $data['birthday_formatted'] }}
                        </p>

                        <p class="t-bn st">
                            {{ $data['bangla_date'] }}
                        </p>
                    </div>

                    <img class="t-seal st" src="{{ asset('templates/birthday_1/seal.webp') }}" alt="" aria-hidden="true">

                    <button type="button" class="hint">
                        <span class="mouse" aria-hidden="true"></span>
                        <span data-bn="নিচে স্ক্রল করো" data-en="Scroll down">নিচে স্ক্রল করো</span>
                    </button>
                </section>

                <!-- SECTION 4: Memory Gallery Spread -->
                @if(!empty($data['memories']) && count($data['memories']) > 0)
                    <section class="sec s-memories">
                        <header class="head rv">
                            <h2 data-bn="স্মৃতির পাতা" data-en="Our pages">স্মৃতির পাতা</h2>
                            <p data-bn="ছবিতে ট্যাপ করে কাছ থেকে দেখো" data-en="Tap a photo to look closer">ছবিতে ট্যাপ করে কাছ থেকে দেখো</p>
                        </header>

                        <div class="spread">
                            @php
                                $rotations = [-3, 2.5, -1.5, 3, -2.5, 2, -3.5, 1.5];
                            @endphp
                            @foreach($data['memories'] as $idx => $mem)
                                @php
                                    $rot = $rotations[$idx % 8];
                                    $yOffset = ($idx % 2 === 1) ? 26 : 0;
                                    $tapeRot = ($idx % 2 === 1) ? 7 : -6;
                                @endphp
                                <button type="button" 
                                        class="mem" 
                                        style="--r: {{ $rot }}deg; --y: {{ $yOffset }}px; --tr: {{ $tapeRot }}deg;" 
                                        data-i="{{ $idx }}">
                                    @if($idx === 0)
                                        <img class="clip" src="{{ asset('templates/birthday_1/clip.webp') }}" alt="" aria-hidden="true">
                                    @else
                                        <img class="wt" src="{{ asset('templates/birthday_1/' . ($idx % 2 ? 'washi2.webp' : 'washi1.webp')) }}" alt="" aria-hidden="true">
                                    @endif
                                    <img class="ph" src="{{ $mem['src'] }}" alt="{{ $mem['caption'] ?? '' }}" loading="lazy" draggable="false">
                                    <span class="cap-box">
                                        @if(!empty($mem['caption']))
                                            <span class="cap">{{ $mem['caption'] }}</span>
                                        @endif
                                        @if(!empty($mem['date']))
                                            <span class="date">{{ $mem['date'] }}</span>
                                        @endif
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <!-- Milestone Days Counter Card -->
                        @if(!empty($data['days_together']))
                            <div class="stamp-card rv">
                                <img src="{{ asset('templates/birthday_1/stamp.webp') }}" alt="">
                                <div class="stamp-band">
                                    <span class="num">{{ $data['days_together'] }}</span>
                                    <span data-bn="দিন একসাথে" data-en="days together">দিন একসাথে</span>
                                </div>
                                <svg class="postmark" viewBox="0 0 220 120" aria-hidden="true">
                                    <g fill="none" stroke="currentColor">
                                        <circle cx="60" cy="60" r="50" stroke-width="3"></circle>
                                        <circle cx="60" cy="60" r="40" stroke-width="1.5"></circle>
                                        <path d="M118 38 q 12 -8 24 0 t 24 0 t 24 0 t 24 0 M118 60 q 12 -8 24 0 t 24 0 t 24 0 t 24 0 M118 82 q 12 -8 24 0 t 24 0 t 24 0 t 24 0" stroke-width="3"></path>
                                    </g>
                                    <text x="60" y="66" text-anchor="middle" fill="currentColor">{{ $data['short_date'] }}</text>
                                </svg>
                            </div>
                        @endif

                        <button type="button" class="hint">
                            <span class="mouse" aria-hidden="true"></span>
                            <span data-bn="নিচে স্ক্রল করো" data-en="Scroll down">নিচে স্ক্রল করো</span>
                        </button>
                    </section>
                @endif

                <!-- SECTION 5: Letter Reveal on Parchment -->
                <section class="sec s-letters">
                    <div class="lpage">
                        <img class="lp-img" src="{{ asset('templates/birthday_1/letter-page.webp') }}" alt="">
                        <h2 class="lp-head" data-bn="তোমার জন্য চিঠি" data-en="A letter for you">তোমার জন্য চিঠি</h2>

                        <div class="lp-area">
                            <!-- Sealed Envelope Overlay with Wax Seal -->
                            <div class="env-wrap">
                                <img class="env" src="{{ asset('templates/birthday_1/envelope.webp') }}" alt="">
                                <button type="button" class="env-seal" aria-label="সিলটা ভাঙো">
                                    <img class="s-whole" src="{{ asset('templates/birthday_1/seal.webp') }}" alt="">
                                    <img class="s-l" src="{{ asset('templates/birthday_1/seal-l.webp') }}" alt="">
                                    <img class="s-r" src="{{ asset('templates/birthday_1/seal-r.webp') }}" alt="">
                                </button>
                                <p class="hand-hint env-hint" aria-hidden="true" data-bn="সিলটা ভাঙো" data-en="Break the seal">সিলটা ভাঙো</p>
                            </div>

                            <!-- Unsealed Letter Parchment Sheet -->
                            <article class="sheet" aria-label="তোমার জন্য চিঠি">
                                <div class="ink">
                                    <span class="ln greet"><span>{{ $data['letter']['greeting'] ?? 'প্রিয় নুসরাত,' }}</span></span>
                                    <span class="gap"></span>

                                    @foreach($data['letter']['paragraphs'] ?? [] as $para)
                                        <span class="ln"><span>{{ $para }}</span></span>
                                        <span class="gap"></span>
                                    @endforeach

                                    <span class="ln sig"><span>{{ $data['letter']['signoff'] ?? 'তোমারই,' }}</span></span>
                                    <span class="ln sig name"><span>{{ $data['letter']['signature'] ?? 'রাহাত' }}</span></span>
                                </div>
                                <img class="nib" src="{{ asset('templates/birthday_1/pen-nib.png') }}" alt="" aria-hidden="true">
                            </article>
                        </div>
                    </div>

                    <button type="button" class="soft-link skip" style="display:none;" data-bn="পুরো চিঠি দেখো" data-en="Show the whole letter">
                        পুরো চিঠি দেখো
                    </button>

                    <!-- Open When Envelopes -->
                    @if(!empty($data['open_when']) && count($data['open_when']) > 0)
                        <div class="ow">
                            <p class="ow-title rv" data-bn="আরও কয়েকটা খাম…" data-en="A few more envelopes…">আরও কয়েকটা খাম…</p>
                            <div class="ow-row">
                                @php
                                    $envelopeAngles = [-4, 2, 5];
                                @endphp
                                @foreach($data['open_when'] as $i => $ow)
                                    <button type="button" 
                                            class="owe rv" 
                                            style="--r: {{ $envelopeAngles[$i % 3] }}deg;" 
                                            data-secret="{{ $ow['text'] }}">
                                        <img class="e" src="{{ asset('templates/birthday_1/envelope.webp') }}" alt="">
                                        <img class="s" src="{{ asset('templates/birthday_1/seal.webp') }}" alt="">
                                        <span>{{ $ow['title'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <button type="button" class="hint">
                        <span class="mouse" aria-hidden="true"></span>
                        <span data-bn="নিচে স্ক্রল করো" data-en="Scroll down">নিচে স্ক্রল করো</span>
                    </button>
                </section>

                <!-- SECTION 6: Hanging Clothespin Wishes -->
                @if(!empty($data['notes']) && count($data['notes']) > 0)
                    <section class="sec s-notes">
                        <header class="head rv">
                            <h2 data-bn="ছোট্ট চিরকুট" data-en="Little notes">ছোট্ট চিরকুট</h2>
                            <p data-bn="এই বছরের জন্য কয়েকটা ইচ্ছে — ছুঁলে দুলে ওঠে" data-en="A few wishes for this year — touch one">
                                এই বছরের জন্য কয়েকটা ইচ্ছে — ছুঁলে দুলে ওঠে
                            </p>
                        </header>

                        @php
                            $tagsConfig = [
                                ['src' => 'tag1.webp', 'top' => 0.31],
                                ['src' => 'tag3.webp', 'top' => 0.29],
                                ['src' => 'tag2.webp', 'top' => 0.27],
                            ];
                            $noteChunks = array_chunk($data['notes'], 2);
                        @endphp

                        <div class="lines">
                            @foreach($noteChunks as $chunkIdx => $chunk)
                                <div class="line">
                                    <img class="rib" src="{{ asset('templates/birthday_1/ribbon.webp') }}" alt="" aria-hidden="true">
                                    <div class="tags">
                                        @foreach($chunk as $tagSubIdx => $note)
                                            @php
                                                $overallIdx = $chunkIdx * 2 + $tagSubIdx;
                                                $tagCfg = $tagsConfig[$overallIdx % count($tagsConfig)];
                                            @endphp
                                            <button type="button" 
                                                    class="note" 
                                                    style="animation-delay: {{ 0.25 * $tagSubIdx }}s, {{ 2.4 + 0.25 * $tagSubIdx }}s;">
                                                <img class="tagimg" src="{{ asset('templates/birthday_1/' . $tagCfg['src']) }}" alt="" draggable="false">
                                                <img class="pin" src="{{ asset('templates/birthday_1/clothespin.webp') }}" alt="" aria-hidden="true">
                                                <span class="txt" style="top: {{ 100 * $tagCfg['top'] }}%;">
                                                    @if(!empty($note['title']))
                                                        <h3>{{ $note['title'] }}</h3>
                                                    @endif
                                                    @if(!empty($note['text']))
                                                        <p>{{ $note['text'] }}</p>
                                                    @endif
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="hint">
                            <span class="mouse" aria-hidden="true"></span>
                            <span data-bn="নিচে স্ক্রল করো" data-en="Scroll down">নিচে স্ক্রল করো</span>
                        </button>
                    </section>
                @endif

                <!-- SECTION 7: Interactive Peel-Off Gift Coupons -->
                @if(!empty($data['coupons']) && count($data['coupons']) > 0)
                    <section class="sec s-gifts">
                        <header class="head rv">
                            <h2 data-bn="উপহার" data-en="Gifts">উপহার</h2>
                            <p data-bn="স্টিকারটা টেনে তুলে দেখো" data-en="Peel the sticker to see">স্টিকারটা টেনে তুলে দেখো</p>
                        </header>

                        <div class="tickets">
                            @foreach($data['coupons'] as $coupon)
                                <div class="ticket rv">
                                    <img src="{{ asset('templates/birthday_1/ticket.webp') }}" alt="" draggable="false">
                                    <div class="tx">
                                        @if(!empty($coupon['title']))
                                            <h3>{{ $coupon['title'] }}</h3>
                                        @endif
                                        @if(!empty($coupon['text']))
                                            <p>{{ $coupon['text'] }}</p>
                                        @endif
                                    </div>
                                    <button type="button" class="sticker" aria-label="টেনে তোলো →">
                                        <span data-bn="টেনে তোলো →" data-en="peel →">টেনে তোলো →</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="hint">
                            <span class="mouse" aria-hidden="true"></span>
                            <span data-bn="নিচে স্ক্রল করো" data-en="Scroll down">নিচে স্ক্রল করো</span>
                        </button>
                    </section>
                @endif

                <!-- SECTION 8: Interactive Reply Card & Folding -->
                <section class="sec s-reply">
                    <header class="head rv">
                        <h2 data-bn="এবার তোমার পালা" data-en="Your turn">এবার তোমার পালা</h2>
                    </header>

                    <div class="reply-stage">
                        <form class="card-form rv" id="utsobReplyForm">
                            <img src="{{ asset('templates/birthday_1/notecard.webp') }}" alt="">
                            <label for="replyTextarea" class="sr-only">
                                {{ $data['from'] }}-কে কিছু লেখো
                            </label>
                            <textarea id="replyTextarea" 
                                      maxlength="600" 
                                      placeholder="লেখো যা মনে আসে…" 
                                      required></textarea>
                        </form>

                        <img class="r-env" src="{{ asset('templates/birthday_1/envelope.webp') }}" alt="" aria-hidden="true">
                        <img class="r-seal" src="{{ asset('templates/birthday_1/seal.webp') }}" alt="" aria-hidden="true">
                        <img class="r-bouquet" src="{{ asset('templates/birthday_1/bouquet.webp') }}" alt="" aria-hidden="true">
                    </div>

                    <button class="send" type="submit" form="utsobReplyForm" data-bn="খামে ভরে পাঠাও" data-en="Seal & send">
                        খামে ভরে পাঠাও
                    </button>

                    <p class="form-note" data-bn="এটি নমুনা — আসল শুভেচ্ছায় উত্তর সরাসরি {{ $data['from'] }}-এর কাছে যাবে।" data-en="This is a sample — on a real wish, your reply goes straight to {{ $data['from'] }}.">
                        এটি নমুনা — আসল শুভেচ্ছায় উত্তর সরাসরি {{ $data['from'] }}-এর কাছে যাবে।
                    </p>
                </section>

                <!-- SECTION 9: Closing Scene & Footer -->
                <section class="sec s-end">
                    <img class="end-bow" src="{{ asset('templates/birthday_1/bow.webp') }}" alt="" aria-hidden="true">

                    <p class="end-line rv" data-bn="আবারও শুভ জন্মদিন, {{ $data['to'] }}" data-en="Happy birthday again, {{ $data['to'] }}">
                        আবারও শুভ জন্মদিন, {{ $data['to'] }}
                    </p>

                    @if(!empty($data['from']))
                        <p class="end-from rv" data-bn="— ভালোবাসা নিয়ে, {{ $data['from'] }}" data-en="— with love, {{ $data['from'] }}">
                            — ভালোবাসা নিয়ে, {{ $data['from'] }}
                        </p>
                    @endif

                    @if(!$isEmbed)
                        <button type="button" class="soft-link restart" onclick="window.location.reload()" data-bn="আবার শুরু থেকে" data-en="Start again">
                            আবার শুরু থেকে
                        </button>
                    @endif

                    <div class="credit">
                        <p class="text-center text-xs opacity-60">
                            Crafted with <strong class="text-utsob-garnet">UTSOB (উৎসব)</strong> — The Free Digital Celebration Studio
                        </p>
                    </div>
                </section>

            </main>
        </div>

        <!-- SECTION 1: The Opening Cover (Overlaid on Top of Scroller) -->
        <section class="scene sc-cover on" aria-label="{{ $data['to'] }}-এর জন্য">
            <img class="full" src="{{ asset('templates/birthday_1/cover.jpg') }}" alt="">

            <h1 class="cover-for" data-bn="{{ $data['to'] }}-এর জন্য" data-en="For {{ $data['to'] }}">
                {{ $data['to'] }}-এর জন্য
            </h1>

            <div class="pull-zone" role="button" tabindex="0" aria-label="ফিতাটা টেনে খোলো">
                <span class="pull-arrow" aria-hidden="true"></span>
            </div>

            <div class="cover-hint">
                <p class="hand-hint" data-bn="ফিতেটা টেনে খোলো" data-en="Pull the ribbon to open">ফিতেটা টেনে খোলো</p>
                <button type="button" class="soft-link" tabindex="-1" data-bn="অথবা এখানে ট্যাপ করো" data-en="or just tap here">
                    অথবা এখানে ট্যাপ করো
                </button>
            </div>

            <!-- Brand Aesthetic Watermark -->
            <div class="cover-watermark" aria-hidden="true" style="position: absolute; right: 18px; bottom: 18px; font-family: var(--f-display); font-size: 22px; color: rgba(168, 130, 58, 0.45); pointer-events: none; z-index: 10;">
                উৎসব
            </div>
        </section>

        <!-- SECTION 2: The Polaroid Candle & Wish Scene -->
        <section class="scene sc-wish clear tapmode" aria-label="তোমার জন্য একটা মোমবাতি">
            <p class="wish-top" data-bn="তোমার জন্য একটা মোমবাতি" data-en="A candle, just for you">তোমার জন্য একটা মোমবাতি</p>

            <div class="pola-big">
                <div class="pola-win">
                    <img class="v-intro on" src="{{ asset('templates/birthday_1/candle-intro-poster.jpg') }}" alt="">
                    <img class="v-reveal" src="{{ asset('templates/birthday_1/candle-reveal-poster.jpg') }}" alt="">
                    <img class="v-blow" src="{{ asset('templates/birthday_1/candle-blow-end.jpg') }}" alt="">
                </div>
                <img class="pola-frame" src="{{ asset('templates/birthday_1/polaroid.webp') }}" alt="" draggable="false">
                <div class="hearts"></div>
            </div>

            <button type="button" class="hand-hint wish-hint" data-bn="ছবিটা ছুঁয়ে দেখো" data-en="Touch the photo">
                ছবিটা ছুঁয়ে দেখো
            </button>

            <div class="blow-ui">
                <p class="wish-note" data-bn="চোখ বন্ধ করে একটা ইচ্ছে করো…&#10;তারপর ফুঁ দাও" data-en="Close your eyes, make a wish…&#10;then blow">
                    চোখ বন্ধ করে একটা ইচ্ছে করো…<br>তারপর ফুঁ দাও
                </p>

                <button type="button" class="hold" aria-label="এখানে ট্যাপ করে ফুঁ দাও">
                    <svg viewBox="0 0 100 100" aria-hidden="true">
                        <circle class="track" cx="50" cy="50" r="44"></circle>
                        <circle class="meter" cx="50" cy="50" r="44"></circle>
                    </svg>
                    <span class="puff" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <path d="M8 20h20a6 6 0 1 0-6-6M6 28h28a6 6 0 1 1-6 6M10 24h14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
                        </svg>
                    </span>
                </button>

                <p class="hold-label" aria-hidden="true" data-bn="এখানে ট্যাপ করে ফুঁ দাও" data-en="Tap here to blow">এখানে ট্যাপ করে ফুঁ দাও</p>

                <button type="button" class="soft-link" data-bn="অথবা মাইকে ফুঁ দাও" data-en="or blow into the mic">
                    অথবা মাইকে ফুঁ দাও
                </button>
            </div>

            <div class="petal-fall" aria-hidden="true"></div>
        </section>

        <!-- Lightbox Modal Overlay -->
        <div class="lightbox" role="dialog" aria-modal="true" aria-label="বন্ধ করো">
            <button type="button" class="sr-only" autofocus>বন্ধ করো</button>
            <div class="lb-card"></div>
        </div>

        <!-- Bilingual Language Selector Pill -->
        <div class="lang" role="group" aria-label="Language">
            <button type="button" data-lang="bn" aria-pressed="{{ $lang === 'bn' ? 'true' : 'false' }}">বাং</button>
            <button type="button" data-lang="en" aria-pressed="{{ $lang === 'en' ? 'true' : 'false' }}">EN</button>
        </div>

        <!-- Floating Background Music Player -->
        <audio src="{{ asset('templates/birthday_1/music.mp3') }}" loop preload="none"></audio>
        
        <div class="music" style="position: absolute; bottom: 1rem; right: 1rem; z-index: 60;">
            <button type="button" class="music__toggle" aria-label="Toggle Music" style="width: 2.75rem; height: 2.75rem; border-radius: 9999px; background: rgba(255,255,255,0.85); backdrop-filter: blur(4px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(168,130,58,0.4); cursor: pointer;">
                <svg viewBox="0 0 24 24" style="width: 1.25rem; height: 1.25rem; fill: currentColor; color: #4a1020;">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </button>
            <div class="music__panel" style="display: none; position: absolute; bottom: 3.25rem; right: 0; background: rgba(255,255,255,0.95); backdrop-filter: blur(8px); padding: 0.75rem 1rem; border-radius: 1rem; box-shadow: 0 8px 24px rgba(0,0,0,0.2); border: 1px solid rgba(168,130,58,0.3); min-width: 200px;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <button type="button" class="music__play" style="width: 2rem; height: 2rem; border-radius: 9999px; background: #4a1020; color: #f6eddc; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                        ▶
                    </button>
                    <div>
                        <p style="margin: 0; font-size: 0.8rem; font-weight: bold; color: #4a1020;">{{ $data['music_title'] }}</p>
                        <p style="margin: 0; font-size: 0.7rem; color: #6b4c44;">{{ $data['music_artist'] }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Standalone Interaction Engine Script -->
<script src="{{ asset('js/templates/birthday_1.js') }}?v={{ $b1JsVersion }}"></script>
