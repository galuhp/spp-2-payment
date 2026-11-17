<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuitansi Gabungan {{ $gabungan->kode }}</title>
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
                break-after: page;
                page-break-after: always;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .kuitansi:last-of-type {
                break-after: auto;
                page-break-after: auto;
            }
            .kuitansi-table { font-size: 10px; }
        }
    </style>
</head>
<body class="bg-zinc-100 p-4 sm:p-8 text-zinc-900 antialiased font-print">
    <div class="no-print max-w-2xl mx-auto mb-4 flex items-center justify-between">
        <a href="{{ route('filament.admin.resources.pembayaran-gabungans.edit', $gabungan) }}" class="text-xs font-semibold text-zinc-600 hover:text-zinc-900">
            &larr; Kembali ke Gabungan
        </a>
        <x-print-button onclick="window.print()">
            Cetak Semua Kuitansi
        </x-print-button>
    </div>

    @if (session('massal_info'))
        <div class="no-print max-w-2xl mx-auto mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            {{ session('massal_info') }}
        </div>
    @endif

    @foreach($groups as $group)
        @php
            $pembayaran = $group['payments']->first();
            $relatedPayments = $group['payments'];
        @endphp
        @include('pembayaran.partials.kuitansi', [
            'pembayaran' => $pembayaran,
            'relatedPayments' => $relatedPayments,
            'sekolah' => $sekolah,
        ])
    @endforeach

    @if (request()->boolean('auto'))
        <script>
            window.addEventListener('load', function () {
                window.setTimeout(function () {
                    window.print();
                }, 400);
            });
        </script>
    @endif
</body>
</html>
