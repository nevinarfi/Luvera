<?php

use App\Http\Controllers\EventOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('luvera');
});

Route::post('/pesanan', [EventOrderController::class, 'store'])->name('pesanan.store');

Route::get('/kwitansi/{nomor}', function (Request $request, string $nomor) {
    $totals = [
        'Luvéra Intimate ($200.000)' => 200000,
        'Luvéra Signature ($250.000)' => 250000,
        'Luvéra Grande ($350.000)' => 350000,
    ];

    $paket = (string) $request->query('paket', 'Luvéra Intimate ($200.000)');
    $paket = preg_replace('/\(([\d.]+) \$\)$/', '($\1)', $paket);
    $pembayaran = (string) $request->query('pembayaran', 'DP');
    $total = $totals[$paket] ?? 0;
    $dibayar = $pembayaran === 'Full Payment' ? $total : (int) ceil($total / 2);

    return view('kwitansi', [
        'nomor' => $nomor,
        'nama' => (string) $request->query('nama', '-'),
        'paket' => $paket,
        'pembayaran' => $pembayaran,
        'tanggal' => (string) $request->query('tanggal', now()->toDateString()),
        'total' => $total,
        'dibayar' => $dibayar,
        'sisa' => max($total - $dibayar, 0),
    ]);
})->name('kwitansi.show');
