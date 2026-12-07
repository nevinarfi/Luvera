<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kwitansi Luvéra {{ $nomor }}</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#000;font-family:'Cormorant Garamond',Georgia,'Times New Roman',serif;color:#f3e6d0}
.k{width:900px;height:560px;position:relative;padding:36px 48px;background:radial-gradient(90% 70% at 0% 0%,#2b2217,transparent 60%),radial-gradient(80% 60% at 100% 100%,#2b2217,transparent 60%),#060504;border:1px solid #a8794a;outline:1px solid #a8794a;outline-offset:-10px;margin:20px auto}
.top{display:flex;justify-content:space-between;align-items:flex-start}
.brand .nm{font-size:34px;letter-spacing:.28em;color:#d9b88a}.brand .s{font-size:11px;letter-spacing:.38em;color:#d9b88a;margin-top:2px}
.ttl{text-align:right}.ttl h1{margin:0;font-size:32px;letter-spacing:.14em;color:#d9b88a;font-weight:400}.ttl .no{font-size:15px;color:#a99880;margin-top:4px}
.line{height:1px;background:linear-gradient(90deg,transparent,#a8794a,transparent);margin:14px 0}
table{width:100%;border-collapse:collapse;font-size:21px}td{padding:4px 0;vertical-align:top}td.l{width:210px;color:#a99880}td.v{color:#f3e6d0}
.box{margin-top:14px;display:flex;gap:18px;align-items:stretch}.amt{flex:1;border:1px solid #d9b88a;border-radius:10px;padding:12px 18px;background:#14100b}.amt .a{font-size:15px;color:#a99880}.amt .b{font-size:34px;color:#d9b88a;font-weight:600;letter-spacing:.02em}.amt.s{border-color:#a8794a;background:none}.amt.s .b{font-size:26px;color:#f3e6d0}
.bot{position:absolute;left:48px;right:48px;bottom:20px;height:160px}.bot .c{position:absolute;left:0;right:0;bottom:0;text-align:center;font-size:14px;color:#a8794a;letter-spacing:.06em}.stamp{display:inline-block;border:2px solid #d9b88a;color:#d9b88a;padding:2px 14px;border-radius:6px;letter-spacing:.18em;font-size:16px;transform:rotate(-4deg)}.bot .stamp{position:absolute;left:0;top:34px}.sigs{position:absolute;right:0;top:0;display:flex;gap:34px}.sig{position:relative;width:230px;text-align:center;font-size:16px;color:#a99880;height:112px;display:flex;flex-direction:column;justify-content:space-between}.sig .u{position:absolute;left:0;right:0;bottom:0;border-top:1px solid #a8794a;padding-top:3px;color:#f3e6d0;font-size:17px}.sig .gap{position:absolute;left:0;right:0;bottom:28px;flex:none}
.actions{text-align:center;margin:12px}.actions button{border:1px solid #d9b88a;border-radius:999px;background:linear-gradient(#e6c89c,#b8895a);color:#1a1209;padding:10px 22px;font-family:'Cinzel',Georgia,serif;cursor:pointer}
@media (max-width:940px){body{overflow:auto}.k{width:900px;transform-origin:top left}.stage{width:900px;max-width:100%;overflow-x:auto}}
@media print{body{background:#000}.k{margin:0}.actions{display:none}@page{size:landscape;margin:0}}
</style>
</head>
<body>
<div class="k" id="k">
<div class="top">
<div class="brand"><div class="nm">LUVÉRA</div><div class="s">EVENT MANAGEMENT</div></div>
<div class="ttl"><h1>KWITANSI</h1><div class="no">No. {{ $nomor }}</div></div>
</div>
<div class="line"></div>
<table>
<tr><td class="l">Telah terima dari</td><td class="v">: {{ $nama }}</td></tr>
<tr><td class="l">Untuk pembayaran</td><td class="v">: {{ $paket }}</td></tr>
<tr><td class="l">Terbilang</td><td class="v">: {{ $pembayaran === 'Full Payment' ? 'Pembayaran penuh' : 'DP sebesar setengah total tagihan' }}</td></tr>
<tr><td class="l">Tanggal</td><td class="v">: {{ $tanggal }}</td></tr>
</table>
<div class="box">
<div class="amt"><div class="a">{{ $pembayaran === 'Full Payment' ? 'Pembayaran lunas' : 'DP dibayar' }}</div><div class="b">{{ number_format($dibayar,0,',','.') }} $</div></div>
<div class="amt s"><div class="a">Total tagihan</div><div class="b">{{ number_format($total,0,',','.') }} $</div></div>
<div class="amt s"><div class="a">Sisa pembayaran</div><div class="b">{{ number_format($sisa,0,',','.') }} $</div></div>
</div>
<div class="bot">
<span class="stamp">{{ $pembayaran === 'Full Payment' ? 'LUNAS' : 'DP DITERIMA' }}</span>
<div class="sigs">
<div class="sig"><div class="h">Penerima kwitansi</div><div class="gap"></div><div class="u">Luvéra Event Management</div></div>
<div class="sig"><div class="h">Hormat kami, Luvéra</div>
<div class="gap" style="display:flex;align-items:flex-end;justify-content:center"><svg class="ink" viewBox="0 0 200 60" width="150" height="44"><path d="M8 40 C20 8 32 6 30 28 C28 48 24 52 40 30 C50 16 58 20 52 36 C48 46 60 40 70 26 C78 16 86 22 80 36 C78 44 92 38 104 24 C110 18 114 24 110 34 C108 44 124 42 138 28 C146 20 150 26 146 34 C176 36 188 30 194 22" fill="none" stroke="#e8d3ad" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 52 C70 46 130 50 186 44" fill="none" stroke="#d9b88a" stroke-width="1.4" stroke-linecap="round"/></svg></div>
<div class="u">Luvéra Event Management</div></div>
</div>
<div class="c">081118515512 &nbsp;|&nbsp; @luvera.event &nbsp;|&nbsp; www.luveraevent.com</div>
</div>
</div>
<div class="actions"><button type="button" onclick="window.print()">Cetak Kwitansi</button></div>
</body>
</html>
