<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi Luvéra {{ $nomor }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Cormorant+Garamond:wght@500&display=swap" rel="stylesheet">
    <style>
        :root { --gold:#c58d4d; --ink:#e4c998; --bg:#080706; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:#090806; color:var(--ink); font-family:'Cormorant Garamond',Georgia,serif; }
        .sheet { max-width:920px; min-height:650px; margin:24px auto; position:relative; border:2px solid var(--gold); padding:44px 48px 28px; background:linear-gradient(145deg,#0d0b09,#080706); }
        .sheet::before { content:""; position:absolute; inset:10px; border:1px solid rgba(197,141,77,.28); pointer-events:none; }
        .header { display:flex; justify-content:space-between; border-bottom:1px solid var(--gold); padding-bottom:18px; }
        .brand { font-family:'Cinzel',Georgia,serif; font-size:34px; letter-spacing:.24em; }
        .brand small { display:block; font-size:10px; letter-spacing:.38em; margin-top:6px; }
        .title { text-align:right; }
        .title strong { display:block; font-family:'Cinzel',Georgia,serif; font-size:28px; letter-spacing:.18em; }
        .details { display:grid; grid-template-columns:1fr 1fr; gap:24px 44px; margin:38px 0 32px; }
        .row { display:grid; grid-template-columns:150px 14px 1fr; min-height:38px; }
        .row span:last-child { border-bottom:1px dotted rgba(228,201,152,.48); }
        .totals { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
        .total { min-height:76px; border:1px solid var(--gold); border-radius:8px; display:grid; place-items:center; text-align:center; }
        .signatures { display:flex; justify-content:space-between; margin-top:58px; }
        .signatures div { width:34%; text-align:center; border-bottom:1px solid var(--gold); padding-bottom:8px; }
        .footer { margin-top:30px; border-top:1px solid var(--gold); text-align:center; padding-top:16px; color:#bda37a; }
        .actions { text-align:center; margin:18px; }
        .actions button { border:1px solid var(--gold); background:linear-gradient(#e6c89c,#b8895a); color:#1a1209; border-radius:999px; padding:10px 22px; font-family:'Cinzel',Georgia,serif; cursor:pointer; }
        @media (max-width:700px) { .sheet { margin:0; min-height:100vh; padding:28px 18px; }.header{align-items:center}.brand{font-size:22px}.title strong{font-size:19px}.details{grid-template-columns:1fr;gap:8px}.row{grid-template-columns:126px 12px 1fr}.totals{grid-template-columns:1fr}.signatures{margin-top:40px}.actions{margin:10px} }
        @media print { body{background:white;color:#222}.sheet{margin:0;width:100%;max-width:none;min-height:100vh;border:1px solid #9a723e;background:white}.actions{display:none}.sheet::before{border-color:#d5c2a0} }
    </style>
</head>
<body>
    <main class="sheet">
        <header class="header">
            <div class="brand">LUVÉRA<small>EVENT MANAGEMENT</small></div>
            <div class="title"><strong>KWITANSI</strong><span>No. {{ $nomor }}</span></div>
        </header>
        <div class="details">
            <div class="row"><span>Telah terima dari</span><span>:</span><span>{{ $nama }}</span></div>
            <div class="row"><span>Untuk pembayaran</span><span>:</span><span>{{ $paket }}</span></div>
            <div class="row"><span>Terbilang</span><span>:</span><span>{{ $pembayaran === 'Full Payment' ? 'Pembayaran penuh' : 'DP sebesar setengah total tagihan' }}</span></div>
            <div class="row"><span>Tanggal</span><span>:</span><span>{{ $tanggal }}</span></div>
        </div>
        <div class="totals">
            <div class="total"><span>{{ $pembayaran === 'Full Payment' ? 'Pembayaran lunas' : 'DP dibayar' }}</span><strong>{{ number_format($dibayar,0,',','.') }} $</strong></div>
            <div class="total"><span>Total tagihan</span><strong>{{ number_format($total,0,',','.') }} $</strong></div>
            <div class="total"><span>Sisa pembayaran</span><strong>{{ number_format($sisa,0,',','.') }} $</strong></div>
        </div>
        <div class="signatures"><div>Penerima kwitansi</div><div>Hormat kami, Luvéra</div></div>
        <footer class="footer">081118515512 &nbsp; | &nbsp; @luvera.event &nbsp; | &nbsp; www.luveraevent.com</footer>
    </main>
    <div class="actions"><button type="button" onclick="window.print()">Cetak Kwitansi</button></div>
</body>
</html>
