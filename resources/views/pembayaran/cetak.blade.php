<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php $sekolah = \App\Models\ProfilSekolah::current(); @endphp
    <title>Kuitansi SPP - {{ $pembayaran->kode_transaksi }} - {{ $sekolah->nama_sekolah }}</title>
    @include('partials.app-icon')
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            html, body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            body { font-size: 11px; padding: 0 !important; }
            @page { margin: 12mm; size: auto; }
            .kuitansi {
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .kuitansi-table { font-size: 10px; }
        }
    </style>
</head>
<body class="bg-zinc-100 p-4 sm:p-8 text-zinc-900 antialiased font-print">
    <div class="no-print max-w-2xl mx-auto mb-4 flex items-center justify-between">
        <a href="{{ auth()->user()?->isSiswa() ? route('portal.riwayat') : \App\Filament\Resources\Pembayarans\PembayaranResource::getUrl('index') }}" class="text-xs font-semibold text-zinc-600 hover:text-zinc-900">
            &larr; Kembali ke Aplikasi
        </a>
        <div class="flex items-center gap-2">
            <x-print-button variant="secondary" href="{{ $pembayaran->buktiUrl() }}" target="_blank" icon="arrow-top-right-on-square">
                Cek Link Bukti Digital
            </x-print-button>
            <x-print-button onclick="window.print()">
                Cetak Kuitansi
            </x-print-button>
        </div>
    </div>

    @include('pembayaran.partials.kuitansi', [
        'pembayaran' => $pembayaran,
        'relatedPayments' => $relatedPayments,
        'sekolah' => $sekolah,
    ])

</body>
</html>
