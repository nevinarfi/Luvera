<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

class EventOrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'hp' => ['required', 'string', 'max:30'],
            'dc' => ['nullable', 'string', 'max:100'],
            'jenis' => ['required', 'string', 'max:100'],
            'tanggal' => ['required', 'date'],
            'jam' => ['nullable', 'string', 'max:20'],
            'tamu' => ['required', 'integer', 'min:1'],
            'kota' => ['required', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:200'],
            'anggaran' => ['nullable', 'integer', 'min:0'],
            'paket' => ['required', 'string', 'max:100'],
            'addon' => ['nullable', 'array'],
            'addon.*' => ['string', 'max:100'],
            'pembayaran' => ['required', 'string', 'in:DP,Full Payment'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $webhookUrl = env('DISCORD_WEBHOOK_URL');

        if (!$webhookUrl) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook Discord belum dikonfigurasi.',
            ], 503);
        }

        $fields = [
            ['name' => 'Nama Karakter', 'value' => $validated['nama'], 'inline' => true],
            ['name' => 'Nomor HP', 'value' => $validated['hp'], 'inline' => true],
            ['name' => 'Discord', 'value' => $validated['dc'] ?: '-', 'inline' => true],
            ['name' => 'Jenis Acara', 'value' => $validated['jenis'], 'inline' => true],
            ['name' => 'Tanggal', 'value' => $validated['tanggal'] . ($validated['jam'] ? ' pukul ' . $validated['jam'] : ''), 'inline' => true],
            ['name' => 'Jumlah Tamu', 'value' => (string) $validated['tamu'], 'inline' => true],
            ['name' => 'Lokasi', 'value' => $validated['kota'] . ($validated['lokasi'] ? ' - ' . $validated['lokasi'] : ''), 'inline' => false],
            ['name' => 'Paket', 'value' => $validated['paket'], 'inline' => true],
            ['name' => 'Addon', 'value' => !empty($validated['addon']) ? implode(', ', $validated['addon']) : 'Tidak ada addon', 'inline' => false],
            ['name' => 'Pembayaran', 'value' => $validated['pembayaran'], 'inline' => true],
            ['name' => 'Anggaran', 'value' => isset($validated['anggaran']) ? '$' . number_format($validated['anggaran'], 0, ',', '.') : 'Belum ditentukan', 'inline' => true],
            ['name' => 'Catatan', 'value' => $validated['catatan'] ?: '-', 'inline' => false],
        ];

        $nomor = 'LV-' . now()->format('Ymd-His');
        $receiptUrl = route('kwitansi.show', [
            'nomor' => $nomor,
            'nama' => $validated['nama'],
            'paket' => $validated['paket'],
            'pembayaran' => $validated['pembayaran'],
            'tanggal' => $validated['tanggal'],
        ]);

        $fields[] = ['name' => 'Kwitansi', 'value' => '[Cetak Kwitansi](' . $receiptUrl . ')', 'inline' => false];

        $response = Http::withOptions(['verify' => false])->timeout(10)->post($webhookUrl, [
            'username' => 'Luvéra Event Management',
            'embeds' => [[
                'title' => 'Pesanan Event Baru',
                'description' => 'Pesanan baru diterima melalui website Luvéra.',
                'color' => 14165690,
                'fields' => $fields,
                'footer' => ['text' => 'Luvéra Event Management'],
                'timestamp' => now()->toIso8601String(),
            ]],
            'components' => [[
                'type' => 1,
                'components' => [[
                    'type' => 2,
                    'style' => 5,
                    'label' => 'Cetak Kwitansi',
                    'url' => $receiptUrl,
                ]],
            ]],
        ]);

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan gagal dikirim ke Discord.',
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikirim ke Discord.',
        ]);
    }
}
