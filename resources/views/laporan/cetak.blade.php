<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php $sekolah = \App\Models\ProfilSekolah::current(); @endphp
    <title>Laporan Rekapitulasi Penerimaan Pembayaran SPP - {{ $sekolah->nama_sekolah }}</title>
    @include('partials.app-icon')
    @vite(['resources/css/app.css'])
    <style>
        /* Tipografi & garis laporan (layar) */
        .report-page {
            display: flex;
            flex-direction: column;
        }

        .report-table {
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 11px;
        }

        .report-table th {
            vertical-align: bottom;
            border-bottom: 1.5px solid #a1a1aa;
            background: #f4f4f5;
            font-size: 9px;
            line-height: 1.3;
            letter-spacing: .03em;
            text-transform: uppercase;
            padding: 5px 4px;
            overflow-wrap: anywhere;
        }

        .report-table td {
            border-top: 1px solid #ededf0;
            padding: 4px 5px;
            line-height: 1.35;
            vertical-align: top;
        }

        .report-table td + td,
        .report-table th + th {
            border-left: 1px solid #f1f1f3;
        }

        .report-table .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .report-table .center {
            text-align: center;
        }

        .report-table .code {
            font-family: var(--font-mono);
            font-size: 9.5px;
            letter-spacing: -.01em;
            white-space: nowrap;
        }

        .report-table .nowrap {
            white-space: nowrap;
        }

        .report-table .wrap {
            overflow-wrap: anywhere;
        }

        .terbilang-row td {
            height: 38px;
            vertical-align: middle;
            border-top: 1px solid #e4e4e7;
        }

        .signature-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .report-footer {
            margin-top: 3mm;
        }

        @media print {
            .no-print { display: none !important; }

            html, body {
                background: #fff !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            body { font-size: 10px; }

            @page { margin: 12mm 10mm; size: A4 landscape; }

            .report-page {
                min-height: 18.4cm;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                break-after: page;
                page-break-after: always;
            }

            .report-page:last-child {
                break-after: auto;
                page-break-after: auto;
            }

            .report-table { font-size: 9.5px; }
            .report-table th { font-size: 8.5px; }
            .report-table .code { font-size: 8.5px; }
            .report-table th { padding: 4px 4px !important; }
            .report-table td { padding: 2.5px 4px !important; }

            thead { display: table-header-group; }
            tfoot { display: table-row-group; }
            tr { break-inside: avoid; }

            .terbilang-row td { height: 26px; }
        }
    </style>
</head>
<body class="bg-zinc-100 p-4 sm:p-8 text-zinc-900 antialiased font-print">
    @php
        $perHalaman = 16;
        // Halaman terakhir menyisakan ruang untuk total, terbilang, dan tanda tangan.
        $maksHalamanAkhir = 12;

        if ($pembayarans->isEmpty()) {
            $halamanData = collect([collect()]);
        } else {
            $halamanData = $pembayarans->chunk($perHalaman)->values();
            $terakhir = $halamanData->pop();

            if ($terakhir->count() > $maksHalamanAkhir) {
                $halamanData->push($terakhir->take($maksHalamanAkhir));
                $halamanData->push($terakhir->slice($maksHalamanAkhir)->values());
            } else {
                $halamanData->push($terakhir);
            }
        }

        $totalHalaman = $halamanData->count();
        $jumlahTransaksi = $pembayarans->count();
        $dicetakPada = \Carbon\Carbon::now()->translatedFormat('d M Y H:i');
    @endphp

    <div class="no-print max-w-6xl mx-auto mb-4 flex items-center justify-between">
        <a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-zinc-600 hover:text-zinc-900">
            &larr; Kembali ke Laporan
        </a>
        <x-print-button onclick="window.print()">
            Cetak Dokumen Sekarang
        </x-print-button>
    </div>

    @foreach ($halamanData as $halamanIndex => $barisHalaman)
        @php
            $halamanTerakhir = $halamanIndex === $halamanData->count() - 1;
            $nomorAwal = $halamanData->take($halamanIndex)->sum(fn ($h) => $h->count());
        @endphp
        <section class="report-page max-w-6xl mx-auto mb-6 bg-white p-6 sm:p-8 rounded-xl shadow-sm border border-zinc-200">
            <!-- Kop Surat -->
            <header class="mb-3 border-b border-zinc-400 pb-2.5">
                <div class="flex items-center gap-3">
                    @if ($sekolah->logoUrl())
                        <img src="{{ $sekolah->logoUrl() }}" alt="Logo {{ $sekolah->nama_sekolah }}"
                            class="h-9 w-9 shrink-0 object-contain">
                    @endif
                    <div class="min-w-0 flex-1">
                        <h1 class="text-[13px] font-bold uppercase leading-tight tracking-[.02em]">
                            {{ $sekolah->nama_sekolah }}{{ $sekolah->kota ? ' — ' . strtoupper($sekolah->kota) : '' }}
                        </h1>
                        <p class="mt-0.5 text-[9px] leading-snug text-zinc-600">
                            {{ $sekolah->alamatLengkap() }} &bull; Telp. {{ $sekolah->no_telp }}
                            @if($sekolah->email) &bull; {{ $sekolah->email }} @endif
                        </p>
                        <p class="text-[8.5px] leading-snug text-zinc-500">
                            @if($sekolah->website) Website: {{ $sekolah->website }} &bull; @endif
                            NPSN: {{ $sekolah->npsn ?? '-' }}
                        </p>
                    </div>
                    <div class="shrink-0 text-right text-[8.5px] leading-snug text-zinc-500">
                        <div class="font-semibold uppercase tracking-wide text-zinc-600">Dicetak</div>
                        <div>{{ $dicetakPada }} WIB</div>
                    </div>
                </div>
            </header>

            <!-- Judul Laporan -->
            <div class="mb-3 text-center">
                <h2 class="text-[12.5px] font-bold uppercase leading-tight tracking-[.04em] underline decoration-1 underline-offset-2">
                    Laporan Rekapitulasi Penerimaan Pembayaran
                </h2>
                <div class="mt-1 flex flex-wrap items-center justify-center gap-x-2 gap-y-0.5 text-[9.5px] text-zinc-700">
                    <span>Periode:
                        <strong class="font-semibold text-zinc-900">{{ \Carbon\Carbon::parse($tglAwal)->translatedFormat('d F Y') }} – {{ \Carbon\Carbon::parse($tglAkhir)->translatedFormat('d F Y') }}</strong>
                    </span>
                    @if($kategori ?? false)
                        <span class="text-zinc-300">&bull;</span>
                        <span>Pos Tarif: <strong class="font-semibold text-zinc-900">{{ $kategori }}</strong></span>
                    @endif
                    @if($selectedKelas)
                        <span class="text-zinc-300">&bull;</span>
                        <span>Kelas: <strong class="font-semibold text-zinc-900">{{ $selectedKelas->nama_kelas }}</strong></span>
                    @endif
                    @if($metode)
                        <span class="text-zinc-300">&bull;</span>
                        <span>Metode: <strong class="font-semibold text-zinc-900">{{ $metode }}</strong></span>
                    @endif
                    <span class="text-zinc-300">&bull;</span>
                    <span>Jumlah transaksi: <strong class="font-semibold text-zinc-900">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong></span>
                </div>
            </div>

            <!-- Tabel Transaksi -->
            <table class="report-table w-full text-left border border-zinc-300">
                <colgroup>
                    <col style="width: 3.5%">
                    <col style="width: 11%">
                    <col style="width: 6.5%">
                    <col style="width: 14%">
                    <col style="width: 8.5%">
                    <col style="width: 8%">
                    <col style="width: 12%">
                    <col style="width: 6.5%">
                    <col style="width: 9%">
                    <col style="width: 7%">
                    <col style="width: 14%">
                </colgroup>
                <thead>
                    <tr class="font-bold text-zinc-800">
                        <th class="center">No</th>
                        <th>No. Transaksi</th>
                        <th>Tgl. Bayar</th>
                        <th>Nama Siswa</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Pos Pembayaran</th>
                        <th>Sumber</th>
                        <th class="num">Nominal</th>
                        <th>Metode</th>
                        <th>Petugas Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barisHalaman as $item)
                        <tr>
                            <td class="center nowrap">{{ $nomorAwal + $loop->iteration }}</td>
                            <td class="code">{{ $item->kode_transaksi }}</td>
                            <td class="nowrap">{{ $item->tgl_bayar->format('d/m/Y') }}</td>
                            <td class="wrap font-semibold">{{ $item->siswa?->nama ?? '-' }}</td>
                            <td class="code">{{ $item->siswa?->nisn ?? '-' }}</td>
                            <td class="nowrap">{{ $item->siswa?->kelas?->nama_kelas ?? '-' }}</td>
                            <td class="wrap">
                                <div>{{ $item->namaPos() }}</div>
                                @if($sub = $item->subsidi())
                                    <div class="text-[8.5px] font-normal italic text-zinc-500">* Diskon {{ $sub->persentase }}%</div>
                                @endif
                            </td>
                            <td class="nowrap">
                                @if($item->gabungan_id)
                                    Gabungan {{ $item->gabungan?->kode }}
                                @else
                                    Loket
                                @endif
                            </td>
                            <td class="num font-semibold">{{ $item->formattedJumlahBayar() }}</td>
                            <td class="wrap">{{ $item->metode_pembayaran }}</td>
                            <td class="wrap">{{ $item->user?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-8 text-center text-zinc-400">
                                Tidak ada transaksi pembayaran pada filter periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($halamanTerakhir)
                    <tfoot>
                        <tr class="border-t-2 border-zinc-900 bg-zinc-50 text-[10px] font-bold">
                            <td colspan="8" class="py-2 pr-3 text-right uppercase tracking-wide">
                                Total Penerimaan:
                            </td>
                            <td colspan="3" class="num py-2 pr-3 text-[11px]">Rp {{ number_format($totalPenerimaan, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="terbilang-row text-[9.5px]">
                            <td colspan="11" class="px-3 text-left">
                                <span class="font-bold uppercase tracking-wide text-zinc-600">Terbilang:</span>
                                <em class="ml-1 font-semibold">{{ \App\Support\Terbilang::rupiah((int) $totalPenerimaan) }}</em>
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>

            <!-- Pendorong agar tanda tangan & footer berada di bawah halaman -->
            <div class="flex-1"></div>

            @if ($halamanTerakhir)
                <!-- Tanda Tangan -->
                <div class="signature-block mx-auto mt-6 grid max-w-[15cm] grid-cols-2 gap-14 text-center text-[10px]">
                    <div>
                        <p class="leading-snug text-zinc-600">
                            Mengetahui,<br>
                            <strong>Kepala Sekolah {{ $sekolah->nama_sekolah }}</strong>
                        </p>
                        <div class="h-12"></div>
                        <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ $sekolah->nama_kepala_sekolah }}</p>
                        <p class="mt-0.5 text-[8.5px] text-zinc-500">NIP. {{ $sekolah->nip_kepala_sekolah ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="leading-snug text-zinc-600">
                            {{ $sekolah->kota ?? 'Bandung' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                            <strong>Bendahara / Petugas Keuangan</strong>
                        </p>
                        <div class="h-12"></div>
                        <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 text-[8.5px] text-zinc-500">NIP / ID: {{ auth()->user()->username }}</p>
                    </div>
                </div>
            @endif

            <!-- Footer Halaman -->
            <footer class="report-footer flex items-center justify-between gap-3 border-t border-zinc-200 pt-1.5 text-[8.5px] text-zinc-500">
                <span class="truncate">{{ $sekolah->nama_sekolah }} — Laporan Rekapitulasi Pembayaran</span>
                <span class="shrink-0">Halaman {{ $halamanIndex + 1 }} dari {{ $totalHalaman }}</span>
            </footer>
        </section>
    @endforeach
</body>
</html>
