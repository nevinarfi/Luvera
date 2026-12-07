<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Luvéra Event Organizer – Pesan Acara</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#060504; --panel:#0d0b09; --panel2:#17130f; --line:#a8794a; --text:#f3e6d0; --muted:#c9b79e; --gold:#d9b88a; --font-body:'DM Sans',Arial,sans-serif; --font-display:'Cinzel',Georgia,serif; }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; scroll-padding-top:74px; }
        body { margin:0; min-height:100vh; background:
            radial-gradient(55% 32% at 50% 0%,rgba(92,74,47,.22),transparent 70%),
            radial-gradient(45% 28% at 8% 48%,rgba(83,57,31,.08),transparent 70%),
            linear-gradient(180deg,#090706 0%,#060504 55%,#080706 100%); color:var(--text); font-family:var(--font-body); font-size:clamp(1rem,.96rem + .2vw,1.125rem); line-height:1.6; }
        button,input,select,textarea { font:inherit; }
        .page { width:min(980px,100%); min-height:100vh; margin:0 auto; padding:74px 20px 56px; }
        .top { position:sticky; top:0; z-index:20; height:68px; background:rgba(6,5,4,.91); backdrop-filter:blur(12px); border-bottom:1px solid rgba(217,184,138,.12); }
        .top-inner { height:100%; max-width:980px; margin:auto; padding:0 20px; display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .top-logo { color:var(--gold); text-decoration:none; font-family:var(--font-display); font-size:1.125rem; letter-spacing:.18em; transition:color .2s ease; }
        .top-logo:hover { color:#f2dcb9; }
        .nav { display:flex; align-items:center; gap:clamp(14px,2.4vw,28px); }
        .nav a { position:relative; color:var(--gold); text-decoration:none; text-transform:uppercase; font-size:.875rem; font-weight:600; letter-spacing:.035em; padding:8px 0; }
        .nav a::after { content:""; position:absolute; left:0; right:100%; bottom:2px; height:1px; background:var(--gold); transition:right .25s ease; }
        .nav a:hover::after,.nav a:focus-visible::after { right:0; }
        .nav a:hover,.nav a:focus-visible { border-bottom:1px solid var(--gold); outline:none; }
        .top-order { border:1px solid rgba(217,184,138,.72); border-radius:999px; background:transparent; color:var(--gold); cursor:pointer; text-transform:uppercase; min-height:44px; font-size:.875rem; font-weight:700; letter-spacing:.04em; padding:9px 18px; transition:.2s ease; }
        .top-order:hover { background:var(--gold); color:#1a1209; }
        .content { display:grid; }
        .panel { position:relative; width:100%; min-height:320px; display:flex; align-items:center; justify-content:center; text-align:left; padding:68px 0; border-top:1px solid rgba(217,184,138,.12); }
        #home { min-height:490px; border-top:0; text-align:center; padding:56px 0 72px; background:radial-gradient(65% 70% at 50% 38%,rgba(151,112,69,.10),transparent 72%); }
        .panel-inner { width:min(760px,100%); }
        .panel h2 { margin:0 0 18px; color:var(--gold); font-family:var(--font-display); font-size:clamp(1.65rem,1.25rem + 1.5vw,2.25rem); line-height:1.2; font-weight:600; letter-spacing:.025em; }
        .eyebrow { color:var(--gold); text-transform:uppercase; letter-spacing:.18em; font-size:.8125rem; font-weight:700; margin:0 0 8px; }
        .brand-logo { display:none; }
        .hero-monogram { color:var(--gold); font-family:Georgia,serif; font-size:72px; font-style:italic; line-height:.9; text-shadow:0 12px 30px rgba(217,184,138,.10); }
        #home h1 { margin:6px 0 0; color:var(--gold); font-family:var(--font-display); font-size:clamp(36px,9vw,64px); font-weight:400; letter-spacing:.26em; }
        #home .hero-sub { color:var(--gold); font-size:.875rem; font-weight:600; letter-spacing:.22em; }
        #home .tagline { margin:18px 0 30px; color:var(--gold); font-family:Georgia,serif; font-size:clamp(1.125rem,3vw,1.5rem); font-style:italic; letter-spacing:.035em; }
        .lead { margin:0 auto; max-width:600px; color:var(--muted); line-height:1.7; }
        .event-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-top:18px; }
        .pack-grid { display:grid; gap:16px; margin-top:22px; }
        #recent-events,
        #event-locations { align-items:flex-start; }
        #recent-events .panel-inner,
        #event-locations .panel-inner { max-width:920px; }
        .location-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin-top:22px; }
        .location-card { min-width:0; border:1px solid rgba(217,184,138,.34); border-radius:8px; background:var(--panel2); overflow:hidden; text-align:left; box-shadow:0 16px 36px rgba(0,0,0,.16); transition:transform .25s ease,border-color .25s ease; }
        .location-card:hover { transform:translateY(-4px); border-color:rgba(217,184,138,.72); }
        .location-card img { width:100%; aspect-ratio:16/9; display:block; object-fit:cover; background:#171a32; }
        .location-card h3 { margin:0; padding:13px 16px 14px; text-align:center; font-family:var(--font-display); font-size:1.125rem; line-height:1.35; font-weight:600; }
        .location-card h3 span { color:var(--muted); font-family:var(--font-body); font-size:.875rem; }
        .card { min-height:150px; border:1px solid rgba(217,184,138,.28); border-radius:8px; background:linear-gradient(145deg,rgba(23,19,15,.96),rgba(13,11,9,.96)); padding:20px; text-align:left; transition:transform .25s ease,border-color .25s ease; }
        .package-card { min-height:210px; display:grid; grid-template-columns:230px minmax(0,1fr); align-items:center; gap:22px; padding:16px 20px; }
        .package-photo { width:100%; height:178px; border:1px solid rgba(217,184,138,.62); border-radius:110px 110px 8px 8px; object-fit:cover; background:#17130f; }
        .package-content { min-width:0; }
        .package-content h3 { margin:0; color:var(--gold); font-family:var(--font-display); font-size:clamp(1.3rem,1.06rem + 1vw,1.65rem); line-height:1.25; font-weight:600; }
        .package-content .capacity { margin:0 0 6px; color:var(--text); font-size:1.0625rem; font-weight:600; }
        .package-content ul { margin:0; padding-left:20px; color:var(--text); }
        .package-content li { margin:2px 0; }
        .package-content .btn { display:block; margin-top:12px; }
        .package-content .price { display:inline-block; margin:10px 0 0!important; border:1px solid rgba(217,184,138,.62); border-radius:4px; padding:4px 10px; background:rgba(217,184,138,.12); color:var(--gold)!important; }
        #products .panel-inner { max-width:1180px; }
        .products-layout { display:grid; gap:18px; max-width:820px; margin:22px auto 0; }
        .products-layout .pack-grid { margin-top:0; }
        .additional-list { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin:18px 0 0; padding:0; list-style:none; }
        .additional-item { min-width:0; overflow:hidden; padding:0; }
        .additional-photo { display:block; width:100%; aspect-ratio:4/3; object-fit:cover; background:var(--panel2); }
        .additional-item-body { padding:14px; }
        .additional-item .price { margin-top:0!important; }
        .additional-price-note { margin:0; color:var(--muted); font-size:.9375rem; }
        .card:hover { transform:translateY(-3px); border-color:rgba(217,184,138,.58); }
        .card:not(.package-card) h3 { margin:0 0 8px; font-family:var(--font-display); font-size:1.125rem; line-height:1.3; font-weight:600; color:var(--gold); }
        .card p { margin:0; color:var(--muted); line-height:1.5; }
        .card ul { margin:10px 0 0; padding-left:18px; color:var(--muted); font-size:1rem; }
        .price { color:var(--gold)!important; margin-top:12px!important; font-size:1.0625rem; font-weight:700; font-variant-numeric:tabular-nums; }
        .btn { border:1px solid var(--gold); border-radius:999px; background:linear-gradient(#e6c89c,#b8895a); color:#1a1209; min-height:44px; padding:10px 22px; cursor:pointer; font-size:1rem; letter-spacing:.015em; font-weight:700; }
        .btn.secondary { background:transparent; color:var(--text); }
        .actions { display:flex; justify-content:center; gap:10px; margin-top:16px; }
        dialog { width:min(760px,calc(100% - 24px)); max-height:calc(100vh - 24px); border:1px solid rgba(217,184,138,.62); border-radius:12px; background:#0d0b09; color:var(--text); padding:0; box-shadow:0 28px 80px rgba(0,0,0,.58); }
        dialog::backdrop { background:rgba(3,4,12,.82); backdrop-filter:blur(5px); }
        .dialog-head { position:sticky; top:0; z-index:2; display:flex; justify-content:space-between; align-items:center; gap:12px; background:#0d0b09; border-bottom:1px solid rgba(217,184,138,.18); padding:18px 22px; }
        .dialog-head h2 { margin:0; font-family:var(--font-display); font-size:clamp(1.25rem,4vw,1.5rem); line-height:1.25; }
        .close { width:38px; height:38px; border:1px solid var(--line); border-radius:50%; background:transparent; color:var(--text); cursor:pointer; }
        .form { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; padding:22px; }
        label { display:grid; gap:6px; text-align:left; color:var(--muted); font-size:.9375rem; font-weight:600; }
        label.full { grid-column:1/-1; }
        .choice-group { grid-column:1/-1; min-inline-size:0; border:1px solid rgba(217,184,138,.24); border-radius:10px; padding:14px; text-align:left; }
        .choice-group legend { color:var(--gold); font-family:var(--font-display); font-size:1rem; font-weight:600; padding:0 8px; }
        .choice-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .choice-item { display:flex; align-items:center; gap:9px; border:1px solid rgba(217,184,138,.18); border-radius:8px; padding:10px 12px; color:var(--text); }
        .choice-item input { width:16px; height:16px; accent-color:var(--gold); margin:0; }
        .addon-choice input { flex:none; }
        .addon-choice-price { margin-left:auto; color:var(--gold); white-space:nowrap; font-variant-numeric:tabular-nums; }
        input,select,textarea { width:100%; border:1px solid rgba(217,184,138,.32); border-radius:8px; background:#17130f; color:var(--text); min-width:0; font-size:1rem; font-weight:400; padding:11px 12px; }
        textarea { min-height:90px; resize:vertical; }
        .result { display:none; margin:0 22px 22px; border:1px solid rgba(185,200,255,.55); border-radius:14px; padding:16px; text-align:left; }
        .result.show { display:block; }
        .result pre { white-space:pre-wrap; font-family:inherit; color:var(--text); }
        .err { min-height:20px; margin:0 22px; color:#ffaaa0; }
        .dialog-actions { display:flex; gap:10px; justify-content:flex-end; grid-column:1/-1; }
        .receipt-dialog { width:min(920px,calc(100% - 24px)); border:2px solid #c58d4d; border-radius:4px; background:#090806; color:#e4c998; }
        .receipt-sheet { position:relative; min-height:610px; border:1px solid #c58d4d; margin:18px; padding:42px 48px 28px; background:linear-gradient(145deg,#0d0b09,#080706); }
        .receipt-sheet::before { content:""; position:absolute; inset:10px; border:1px solid rgba(197,141,77,.22); pointer-events:none; }
        .receipt-header { position:relative; display:flex; justify-content:space-between; align-items:flex-start; border-bottom:1px solid #c58d4d; padding-bottom:18px; }
        .receipt-brand { font-family:var(--font-display); font-size:34px; letter-spacing:.24em; }
        .receipt-brand small { display:block; margin-top:6px; font:600 .8125rem var(--font-body); letter-spacing:.14em; }
        .receipt-title { text-align:right; }
        .receipt-title strong { display:block; font-family:var(--font-display); font-size:28px; letter-spacing:.18em; }
        .receipt-title span { display:block; margin-top:8px; }
        .receipt-details { display:grid; grid-template-columns:1fr 1fr; gap:24px 44px; margin:38px 0 32px; }
        .receipt-row { display:grid; grid-template-columns:150px 14px 1fr; align-items:end; min-height:38px; }
        .receipt-row span:last-child { border-bottom:1px dotted rgba(228,201,152,.48); min-height:24px; overflow-wrap:anywhere; }
        .receipt-totals { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
        .receipt-total { min-height:76px; border:1px solid #c58d4d; border-radius:8px; display:grid; place-items:center; text-align:center; padding:10px; font-variant-numeric:tabular-nums; }
        .receipt-signatures { display:flex; justify-content:space-between; margin-top:58px; }
        .receipt-signatures div { width:42%; text-align:center; border-bottom:1px solid #c58d4d; padding-bottom:8px; }
        .receipt-footer { margin-top:30px; border-top:1px solid #c58d4d; text-align:center; padding-top:16px; color:#bda37a; }
        .receipt-actions { padding:0 18px 18px; }
        @media print { body>*:not(.receipt-dialog){display:none!important} .receipt-dialog{position:absolute!important;inset:0!important;width:100%!important;height:auto!important;max-height:none!important;border:0!important;background:white!important}.receipt-actions,.close{display:none!important}.receipt-sheet{margin:0;min-height:100vh;border:0}.receipt-dialog::backdrop{display:none} }
        .footer { border-top:1px solid #2a2118; padding:28px 20px 36px; text-align:center; }
        .footer-brand { color:var(--gold); font-family:var(--font-display); font-size:.875rem; letter-spacing:.28em; margin-bottom:16px; }
        .contacts p { margin:2px 0; color:var(--muted); }
        .contacts { display:flex; justify-content:center; align-items:center; flex-wrap:wrap; gap:12px 28px; }
        .contacts a { color:var(--gold); text-decoration:none; font-size:1rem; overflow-wrap:anywhere; }
        .contacts a:hover,.contacts a:focus-visible { text-decoration:underline; outline:none; }
        @media (max-width:900px) {
            .additional-list { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }
        @media (max-width:800px) {
            html { scroll-padding-top:132px; }
            .top { height:auto; }
            .top-inner { display:grid; grid-template-columns:1fr auto; gap:4px 12px; padding:8px 16px; }
            .top-order { grid-area:1 / 2; padding-inline:16px; }
            .nav { grid-column:1/-1; justify-content:space-between; gap:0 10px; }
            .nav a { padding:7px 0; }
        }
        @media (max-width:720px) {
            .page { padding:44px 16px 48px; }
            .content { gap:0; }
            .panel { min-height:220px; border-radius:0; padding:48px 0; }
            #home { min-height:420px; padding:44px 0 54px; }
            .hero-monogram { font-size:58px; }
            #home h1 { font-size:clamp(34px,12vw,52px); letter-spacing:.16em; }
            #home .hero-sub { letter-spacing:.24em; }
            .event-grid,.pack-grid { grid-template-columns:1fr; }
            .package-card { grid-template-columns:minmax(0,1fr); gap:12px; }
            .package-photo { height:190px; }
            .location-grid { grid-template-columns:1fr; }
            .card { min-height:0; }
            .form { grid-template-columns:minmax(0,1fr); }
            .choice-list { grid-template-columns:1fr; }
            label.full { grid-column:auto; }
            .dialog-actions { justify-content:stretch; }
            .dialog-actions .btn { flex:1; }
            .receipt-details { grid-template-columns:1fr; gap:8px; margin:28px 0 20px; }
        }
        @media (max-width:520px) {
            html { scroll-padding-top:152px; }
            .nav { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
            .form { padding:16px; }
            .dialog-actions { flex-wrap:wrap; }
            .additional-list { grid-template-columns:1fr; }
            .receipt-sheet { min-height:520px; padding:28px 18px 20px; }
            .receipt-header { align-items:center; }
            .receipt-brand { font-size:22px; }
            .receipt-title strong { font-size:19px; }
            .receipt-row { grid-template-columns:minmax(0,1fr) 10px minmax(0,1.35fr); }
            .receipt-totals { grid-template-columns:1fr; }
            .receipt-total { min-height:58px; }
            .receipt-signatures { margin-top:40px; }
            .contacts { gap:6px; flex-direction:column; }
            .contacts a { width:100%; font-size:16px; }
        }
        @media (prefers-reduced-motion:reduce) { html { scroll-behavior:auto; } }
    </style>
</head>
<body>
    <header class="top">
        <div class="top-inner">
            <a class="top-logo" href="#home">LUVÉRA</a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="#home">Home</a>
                <a href="#recent-events">Acara Terbaru</a>
                <a href="#products">Product</a>
                <a href="#additional-package">Additional Package</a>
            </nav>
            <button class="top-order" type="button" data-open-form>Pesan</button>
        </div>
    </header>

    <main class="page">

        <div class="content">
            <section class="panel" id="home">
                <div class="panel-inner">
                    <div class="hero-monogram">L</div>
                    <h1>LUVÉRA</h1>
                    <div class="hero-sub">Event Organizer</div>
                    <p class="tagline">Creating Extraordinary Moments</p>
                    <p class="lead">Event Organizer untuk kamu di dunia kita, kota, Sandy Shores, dan Paleto Bay. Dari pembukaan MC sampai pesta DJ, kami atur seluruh alur acaranya.</p>
                    <div class="actions"><button class="btn" type="button" data-open-form>Pesan acara</button></div>
                </div>
            </section>

            <section class="panel" id="recent-events">
                <div class="panel-inner">
                    <p class="eyebrow">Acara Terbaru</p>
                    <h2>Event Yang Sudah Pernah Ditangani</h2>
                    <div class="event-grid">
                        <article class="card"><h3>Birthday Party</h3><p>Foto dan cerita acara menyusul.</p></article>
                        <article class="card"><h3>Wedding</h3><p>Foto dan cerita acara menyusul.</p></article>
                        <article class="card"><h3>Family Party</h3><p>Foto dan cerita acara menyusul.</p></article>
                    </div>
                </div>
            </section>

            <section class="panel" id="event-locations">
                <div class="panel-inner">
                    <p class="eyebrow">Available Event Location</p>
                    <h2>Pilihan Lokasi Terbaik untuk Momen Istimewa Anda</h2>

                    <div class="location-grid">
                        <article class="location-card">
                            <img src="https://r2.fivemanage.com/pnx6HcdHoMaI4Sg5oLYUZ/LUVERA/8030.png" alt="Kids Space">
                            <h3>KIDS SPACE <span>(8038)</span></h3>
                        </article>
                        <article class="location-card">
                            <img src="https://r2.fivemanage.com/pnx6HcdHoMaI4Sg5oLYUZ/LUVERA/7033.png" alt="Private House">
                            <h3>PRIVATE HOUSE <span>(7033)</span></h3>
                        </article>
                        <article class="location-card">
                            <img src="https://r2.fivemanage.com/pnx6HcdHoMaI4Sg5oLYUZ/LUVERA/1050.png" alt="Paletto Garden">
                            <h3>PALETTO GARDEN <span>(1050)</span></h3>
                        </article>
                        <article class="location-card">
                            <img src="https://r2.fivemanage.com/pnx6HcdHoMaI4Sg5oLYUZ/LUVERA/7061.png" alt="Golf">
                            <h3>GOLF <span>(7160)</span></h3>
                        </article>
                    </div>
                </div>
            </section>

            <section class="panel" id="products">
                <div class="panel-inner">
                    <p class="eyebrow">Product</p>
                    <h2>Product yang bisa dipesan</h2>
                    <div class="products-layout">
                    <div class="main-packages">
                    <div class="pack-grid">
                        <article class="card package-card">
                            <img class="package-photo" src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&amp;fit=crop&amp;w=700&amp;q=84" alt="Luvéra Intimate">
                            <div class="package-content">
                                <h3>LUVÉRA INTIMATE</h3><p class="capacity">Paket untuk 50 Orang</p><ul><li>50 Pkt Makanan</li><li>Surat Ijin Keramaian</li><li>Speaker (2 Unit)</li><li>2 Bodyguard (Per Jam)</li><li>MC (Master of Ceremony)</li><li>Invitation Card Design + Print (50 Pcs)</li></ul><p class="price">HARGA: $200.000</p>
                                <button class="btn" type="button" data-open-form data-package="Luvéra Intimate ($200.000)" aria-label="Pesan Luvéra Intimate">Pesan</button>
                            </div>
                        </article>
                        <article class="card package-card">
                            <img class="package-photo" src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&amp;fit=crop&amp;w=700&amp;q=84" alt="Luvéra Signature">
                            <div class="package-content">
                                <h3>LUVÉRA SIGNATURE</h3><p class="capacity">Paket untuk 80 Orang</p><ul><li>80 Pkt Makanan</li><li>Surat Ijin Keramaian</li><li>Speaker (2 Unit)</li><li>4 Bodyguard (Per Jam)</li><li>MC (Master of Ceremony)</li><li>Invitation Card Design + Print (80 Pcs)</li></ul><p class="price">HARGA: $250.000</p>
                                <button class="btn" type="button" data-open-form data-package="Luvéra Signature ($250.000)" aria-label="Pesan Luvéra Signature">Pesan</button>
                            </div>
                        </article>
                        <article class="card package-card">
                            <img class="package-photo" src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&amp;fit=crop&amp;w=700&amp;q=84" alt="Luvéra Grande">
                            <div class="package-content">
                                <h3>LUVÉRA GRANDE</h3><p class="capacity">Paket untuk 100 Orang</p><ul><li>100 Pkt Makanan</li><li>Surat Ijin Keramaian</li><li>Speaker (2 Unit)</li><li>4 Bodyguard (Per Jam)</li><li>MC (Master of Ceremony)</li><li>Invitation Card Design + Print (100 Pcs)</li></ul><p class="price">HARGA: $350.000</p>
                                <button class="btn" type="button" data-open-form data-package="Luvéra Grande ($350.000)" aria-label="Pesan Luvéra Grande">Pesan</button>
                            </div>
                        </article>
                    </div>
                    </div>
                    </div>
                </div>
            </section>

            @php
                $addonPrices = [
                    'DJ' => '35.000',
                    'Penyanyi' => '30.000',
                    'MC Tambahan' => '20.000',
                    'Live Performance' => '50.000',
                ];
            @endphp

            <section class="panel" id="additional-package" aria-labelledby="additional-package-title">
                <div class="panel-inner">
                    <h2 id="additional-package-title">Additional Package</h2>
                    <p class="additional-price-note">Harga sesuai dengan addon yang dipilih.</p>
                    <ul class="additional-list" role="list">
                        <li class="card additional-item">
                            <img class="additional-photo" src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&amp;fit=crop&amp;w=640&amp;q=82" alt="" loading="lazy">
                            <div class="additional-item-body"><h3>DJ</h3><p class="price">${{ $addonPrices['DJ'] }}</p></div>
                        </li>
                        <li class="card additional-item">
                            <img class="additional-photo" src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&amp;fit=crop&amp;w=640&amp;q=82" alt="" loading="lazy">
                            <div class="additional-item-body"><h3>Penyanyi</h3><p class="price">${{ $addonPrices['Penyanyi'] }}</p></div>
                        </li>
                        <li class="card additional-item">
                            <img class="additional-photo" src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&amp;fit=crop&amp;w=640&amp;q=82" alt="" loading="lazy">
                            <div class="additional-item-body"><h3>MC Tambahan</h3><p class="price">${{ $addonPrices['MC Tambahan'] }}</p></div>
                        </li>
                        <li class="card additional-item">
                            <img class="additional-photo" src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&amp;fit=crop&amp;w=640&amp;q=82" alt="" loading="lazy">
                            <div class="additional-item-body"><h3>Live Performance</h3><p class="price">${{ $addonPrices['Live Performance'] }}</p></div>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </main>

    <dialog id="booking">
        <div class="dialog-head"><h2>Pesan Acara</h2><button class="close" type="button" data-close-form aria-label="Tutup">×</button></div>
        <form class="form" id="order-form">
            <label>Nama karakter (IC)<input id="nama" type="text" autocomplete="off" placeholder="Barongko Panada"></label>
            <label>Nomor HP in-game<input id="hp" type="tel" autocomplete="off" placeholder="081254323562"></label>
            <label>Discord (opsional)<input id="dc" type="text" autocomplete="off" placeholder="barongko"></label>
            <label>Jenis acara<select id="jenis"><option>Ulang tahun</option><option>Wedding</option><option>Family Party</option><option>Acara perusahaan</option><option>Lainnya</option></select></label>
            <label>Tanggal acara<input id="tgl" type="date"></label>
            <label>Jam mulai<input id="jam" type="time"></label>
            <label>Jumlah tamu<input id="tamu" type="number" min="1" placeholder="50"></label>
            <label>Lokasi Acara<select id="kota"><option>Kota</option><option>Sandy Shores</option><option>Paleto Bay</option></select></label>
            <label class="full">Paket<select id="paket"><option>Luvéra Intimate ($200.000)</option><option>Luvéra Signature ($250.000)</option><option>Luvéra Grande ($350.000)</option></select></label>
            <label class="full">Detail lokasi<input id="lokasi" type="text" placeholder="Nama tempat atau koordinat"></label>
            <label>Jumlah DP<input id="bud" type="number" min="0" placeholder="35.000"></label>

            <fieldset class="choice-group">
                <legend>Additional Package</legend>
                <p class="additional-price-note">Harga sesuai dengan addon yang dipilih.</p>
                <div class="choice-list">
                    @foreach ($addonPrices as $addon => $price)
                        <label class="choice-item addon-choice">
                            <input type="checkbox" name="addon" value="{{ $addon }}">
                            <span>{{ $addon }}</span>
                            <span class="addon-choice-price">${{ $price }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="choice-group">
                <legend>Pembayaran</legend>
                <div class="choice-list">
                    <label class="choice-item"><input type="radio" name="pembayaran" value="DP" checked>DP</label>
                    <label class="choice-item"><input type="radio" name="pembayaran" value="Full Payment">Full Payment</label>
                </div>
            </fieldset>

            <label class="full">Catatan tambahan<textarea id="cat"></textarea></label>
            <p class="err full" id="err" role="alert"></p>
            <div class="dialog-actions"><button class="btn secondary" type="button" data-close-form>Batal</button><button class="btn" type="submit">Buat pesanan</button></div>
        </form>
        <div class="result" id="res"><pre id="msg"></pre><div class="actions"><button class="btn" id="cp" type="button">Salin pesanan</button></div></div>
    </dialog>

    <dialog id="receipt" class="receipt-dialog">
        <div class="receipt-sheet">
            <header class="receipt-header">
                <div class="receipt-brand">LUVÉRA<small>Event Organizer</small></div>
                <div class="receipt-title"><strong>KWITANSI</strong><span>No. <b id="receipt-number">-</b></span></div>
            </header>
            <div class="receipt-details">
                <div class="receipt-row"><span>Telah terima dari</span><span>:</span><span id="receipt-client">-</span></div>
                <div class="receipt-row"><span>Untuk pembayaran</span><span>:</span><span id="receipt-package">-</span></div>
                <div class="receipt-row"><span>Terbilang</span><span>:</span><span id="receipt-words">-</span></div>
                <div class="receipt-row"><span>Tanggal</span><span>:</span><span id="receipt-date">-</span></div>
            </div>
            <div class="receipt-totals">
                <div class="receipt-total"><span id="receipt-paid-label">DP dibayar</span><strong id="receipt-paid">-</strong></div>
                <div class="receipt-total"><span>Total tagihan</span><strong id="receipt-total">-</strong></div>
                <div class="receipt-total"><span>Sisa pembayaran</span><strong id="receipt-remaining">-</strong></div>
            </div>
            <div class="receipt-signatures">
                <div>Penerima kwitansi<strong id="receipt-recipient">-</strong></div>
                <div>Hormat kami, Luvéra</div>
            </div>
            <footer class="receipt-footer">081211542158 &nbsp; | &nbsp; @luvera.event &nbsp; | &nbsp; www.luveraevent.com</footer>
        </div>
        <div class="receipt-actions actions"><button class="btn secondary" type="button" id="receipt-close">Tutup</button><button class="btn" type="button" id="receipt-print">Cetak Kwitansi</button></div>
    </dialog>

    <footer class="footer">
        <div class="footer-brand">CREATING EXTRAORDINARY MOMENTS</div>
        <div class="contacts" aria-label="Contact person Luvéra">
            <p >Contact Person: 081211542158</p>
            <p >InstaShot: @luvera.event</p>
            
        </div>
    </footer>

    <script>
        const booking=document.getElementById('booking');
        const packageSelect=document.getElementById('paket');
        document.querySelectorAll('[data-open-form]').forEach(button=>{
            button.addEventListener('click',()=>{
                if(button.dataset.package) packageSelect.value=button.dataset.package;
                booking.showModal();
            });
        });
        document.querySelectorAll('[data-close-form]').forEach(button=>button.addEventListener('click',()=>booking.close()));

        const value=id=>document.getElementById(id).value.trim();
        const formatDate=value=>{try{return new Date(value+'T00:00:00').toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'})}catch(error){return value}};

        document.getElementById('order-form').addEventListener('submit',event=>{
            event.preventDefault();
            const nama=value('nama'),hp=value('hp'),tgl=value('tgl'),tamu=value('tamu');
            const missing=[];
            if(!nama)missing.push('nama karakter');
            if(!hp)missing.push('nomor HP in-game');
            if(!tgl)missing.push('tanggal acara');
            if(!tamu)missing.push('jumlah tamu');
            if(missing.length){document.getElementById('err').textContent='Lengkapi dulu: '+missing.join(', ')+'.';return}
            document.getElementById('err').textContent='';
            const jam=value('jam'),lokasi=value('lokasi'),bud=value('bud');
            const addons=[...document.querySelectorAll('input[name="addon"]:checked')].map(input=>input.value);
            const pembayaran=document.querySelector('input[name="pembayaran"]:checked')?.value||'-';
            const message=['[PESANAN EVENT – LUVÉRA]','',
                'Nama karakter: '+nama,'No. HP: '+hp,'Discord: '+(value('dc')||'-'),
                'Jenis acara: '+value('jenis'),'Tanggal (IC): '+formatDate(tgl)+(jam?', pukul '+jam:''),
                'Jumlah tamu: '+tamu,'Lokasi: '+value('kota')+(lokasi?' – '+lokasi:''),
                'Anggaran: '+(bud?'$'+bud:'Belum ditentukan'),'Paket: '+value('paket'),
                'Addon: '+(addons.length?addons.join(', '):'Tidak ada addon'),
                'Pembayaran: '+pembayaran,
                'Catatan: '+(value('cat')||'-'),'','Mohon info ketersediaan dan harganya. Terima kasih.'
            ].join('\n');
            document.getElementById('msg').textContent=message;
            document.getElementById('res').classList.add('show');

            const submitButton=event.submitter;
            if(submitButton){submitButton.disabled=true;submitButton.textContent='Mengirim...'}

            fetch('{{ route('pesanan.store') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({nama,hp,dc:value('dc'),jenis:value('jenis'),tanggal:tgl,jam,tamu:Number(tamu),kota:value('kota'),lokasi,anggaran:bud?Number(bud):null,paket:value('paket'),addon:addons,pembayaran,catatan:value('cat')})})
                .then(async response=>{const result=await response.json().catch(()=>({message:'Gagal menghubungi server.'}));if(!response.ok)throw new Error(result.message||'Pesanan gagal dikirim.') ;return result})
                .then(result=>{document.getElementById('err').textContent=result.message;if(result.success){showReceipt(nama,value('paket'),pembayaran)}})
                .catch(error=>{document.getElementById('err').textContent=error.message})
                .finally(()=>{if(submitButton){submitButton.disabled=false;submitButton.textContent='Buat pesanan'}});

            document.getElementById('res').scrollIntoView({behavior:'smooth',block:'nearest'});
        });

        const packageTotals={'Luvéra Intimate ($200.000)':200000,'Luvéra Signature ($250.000)':250000,'Luvéra Grande ($350.000)':350000};
        const formatMoney=value=>'$'+new Intl.NumberFormat('id-ID').format(value);

        function showReceipt(nama,packageName,paymentMethod){
            const total=packageTotals[packageName]||0;
            const paid=paymentMethod==='Full Payment'?total:Math.ceil(total/2);
            const remaining=Math.max(total-paid,0);
            const now=new Date();
            document.getElementById('receipt-number').textContent='LV-'+now.toISOString().slice(0,10).replaceAll('-','')+'-'+String(now.getHours()).padStart(2,'0')+String(now.getMinutes()).padStart(2,'0');
            document.getElementById('receipt-client').textContent=nama;
            document.getElementById('receipt-recipient').textContent=nama;
            document.getElementById('receipt-package').textContent=packageName;
            document.getElementById('receipt-date').textContent=now.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
            document.getElementById('receipt-paid-label').textContent=paymentMethod==='Full Payment'?'Pembayaran lunas':'DP dibayar';
            document.getElementById('receipt-paid').textContent=formatMoney(paid);
            document.getElementById('receipt-total').textContent=formatMoney(total);
            document.getElementById('receipt-remaining').textContent=formatMoney(remaining);
            document.getElementById('receipt-words').textContent=paymentMethod==='Full Payment'?'Pembayaran penuh':'DP sebesar setengah total tagihan';
            document.getElementById('receipt').showModal();
        }

        document.getElementById('receipt-close').addEventListener('click',()=>document.getElementById('receipt').close());
        document.getElementById('receipt-print').addEventListener('click',()=>window.print());

        document.getElementById('cp').addEventListener('click',async()=>{
            try{await navigator.clipboard.writeText(document.getElementById('msg').textContent);document.getElementById('cp').textContent='Pesanan disalin'}catch(error){document.getElementById('cp').textContent='Salin manual'}
        });
    </script>
</body>
</html>
