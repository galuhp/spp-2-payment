<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Gabungan {{ $gabungan->kode }}</title>
    @include('partials.app-icon')
    @vite(['resources/css/app.css'])
    @include('laporan.partials.print-style', ['orientation' => 'portrait', 'pageClass' => '.report-page', 'tableFontSize' => '10.5px'])
</head>
<body class="bg-zinc-100 p-4 sm:p-8 text-zinc-900 antialiased font-print">
    @php
        $perHalaman = 16;
        $maksHalamanAkhir = 12;

        if ($baris->isEmpty()) {
            $halamanData = collect([collect()]);
        } else {
            $halamanData = $baris->chunk($perHalaman)->values();
            $terakhir = $halamanData->pop();

            if ($terakhir->count() > $maksHalamanAkhir) {
                $halamanData->push($terakhir->take($maksHalamanAkhir));
                $halamanData->push($terakhir->slice($maksHalamanAkhir)->values());
            } else {
                $halamanData->push($terakhir);
            }
        }

        $totalHalaman = $halamanData->count();
        $dicetakPada = \Carbon\Carbon::now()->translatedFormat('d M Y H:i');
    @endphp

    <div class="no-print max-w-4xl mx-auto mb-4 flex items-center justify-between">
        <a href="{{ route('filament.admin.resources.pembayaran-gabungans.edit', $gabungan->getRouteKey()) }}" class="text-xs font-semibold text-zinc-600 hover:text-zinc-900">
            &larr; Kembali ke Gabungan
        </a>
        <x-print-button onclick="window.print()">
            Cetak Rekap
        </x-print-button>
    </div>

    @foreach ($halamanData as $halamanIndex => $barisHalaman)
        @php
            $halamanTerakhir = $halamanIndex === $totalHalaman - 1;
            $nomorAwal = $halamanData->take($halamanIndex)->sum(fn ($h) => $h->count());
        @endphp
        <section class="report-page max-w-4xl mx-auto mb-6 bg-white p-8 rounded-xl shadow-sm border border-zinc-200">
            <!-- Kop -->
            <div class="flex items-start justify-between gap-6 border-b-2 border-zinc-900 pb-4">
                <div class="flex min-w-0 items-start gap-3">
                    @if ($sekolah->logoUrl())
                        <img src="{{ $sekolah->logoUrl() }}" alt="Logo {{ $sekolah->nama_sekolah }}"
                            class="h-11 w-11 shrink-0 rounded-lg border border-zinc-200 bg-white object-contain p-1">
                    @else
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-zinc-900 text-xl font-black uppercase text-white">
                            {{ substr($sekolah->nama_sekolah, 0, 1) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h1 class="text-[15px] font-black uppercase leading-tight tracking-[.02em]">{{ $sekolah->nama_sekolah }}</h1>
                        <p class="mt-0.5 text-[11px] leading-snug text-zinc-600">{{ $sekolah->alamatLengkap() }}</p>
                        <p class="text-[10px] leading-snug text-zinc-500">Telp. {{ $sekolah->no_telp }} &bull; NPSN: {{ $sekolah->npsn ?? '-' }}</p>
                    </div>
                </div>
                <div class="shrink-0 text-right">
                    <div class="text-[9px] font-bold uppercase tracking-[.1em] text-zinc-500">Rekap Pembayaran Gabungan</div>
                    <div class="mt-1 font-mono text-sm font-bold tabular-nums">{{ $gabungan->kode }}</div>
                    <div class="mt-1 text-[9px] text-zinc-500">Dicetak {{ $dicetakPada }} WIB</div>
                </div>
            </div>

            <!-- Info -->
            <div class="grid grid-cols-2 gap-x-8 gap-y-1 border-b border-zinc-200 py-4 text-[11px]">
                <div class="space-y-1">
                    <div class="flex gap-2">
                        <span class="w-24 shrink-0 text-zinc-500">Tanggal</span>
                        <span class="font-semibold tabular-nums text-zinc-900">{{ $gabungan->tanggal?->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-24 shrink-0 text-zinc-500">Sumber</span>
                        <span class="text-zinc-800">{{ \App\Models\PembayaranGabungan::sumberOptions()[$gabungan->sumber] ?? $gabungan->sumber }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-24 shrink-0 text-zinc-500">Metode</span>
                        <span class="text-zinc-800">{{ \App\Models\PembayaranGabungan::metodeOptions()[$gabungan->metode] ?? $gabungan->metode }}</span>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between gap-3">
                        <span class="text-zinc-500">Petugas</span>
                        <span class="font-semibold text-zinc-800">{{ $gabungan->pembuat?->name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-zinc-500">Diposting</span>
                        <span class="tabular-nums text-zinc-800">{{ $gabungan->diposting_at?->translatedFormat('d F Y H:i') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-zinc-500">Status</span>
                        <span class="text-zinc-800">{{ \App\Models\PembayaranGabungan::statusOptions()[$gabungan->status] ?? $gabungan->status }}</span>
                    </div>
                </div>
            </div>

            <!-- Tabel -->
            <table class="mt-4 w-full table-fixed border-collapse text-[11px]">
                <colgroup>
                    <col style="width: 6%">
                    <col style="width: 28%">
                    <col style="width: 13%">
                    <col style="width: 13%">
                    <col style="width: 18%">
                    <col style="width: 22%">
                </colgroup>
                <thead>
                    <tr class="border-y border-zinc-300 bg-zinc-50 text-[9px] uppercase tracking-[.04em] text-zinc-700">
                        <th class="px-2 py-2 text-center font-bold">No</th>
                        <th class="px-2 py-2 text-left font-bold">Nama Siswa</th>
                        <th class="px-2 py-2 text-left font-bold">NISN</th>
                        <th class="px-2 py-2 text-left font-bold">Kelas</th>
                        <th class="px-2 py-2 text-left font-bold">Referensi</th>
                        <th class="px-2 py-2 text-right font-bold">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($barisHalaman as $item)
                        <tr>
                            <td class="px-2 py-2 text-center tabular-nums text-zinc-600">{{ $nomorAwal + $loop->iteration }}</td>
                            <td class="px-2 py-2 font-medium text-zinc-900">{{ $item->siswa?->nama }}</td>
                            <td class="whitespace-nowrap px-2 py-2 font-mono tabular-nums text-zinc-700">{{ $item->siswa?->nisn ?: '-' }}</td>
                            <td class="whitespace-nowrap px-2 py-2 text-zinc-800">{{ $item->siswa?->kelas?->nama_kelas ?: '-' }}</td>
                            <td class="px-2 py-2 text-zinc-700">{{ $item->referensi ?: '-' }}</td>
                            <td class="whitespace-nowrap px-2 py-2 text-right font-semibold tabular-nums">Rp {{ number_format((int) $item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-zinc-400">Tidak ada baris pembayaran pada gabungan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($halamanTerakhir)
                    <tfoot>
                        <tr class="border-t-2 border-zinc-900 bg-zinc-50 font-bold">
                            <td colspan="5" class="px-2 py-2 text-right text-[9px] uppercase tracking-[.04em] text-zinc-600">Total Diterima</td>
                            <td class="whitespace-nowrap px-2 py-2 text-right text-[12px] tabular-nums">Rp {{ number_format((int) $gabungan->total_diterima, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

            @if($halamanTerakhir)
                <div class="signature-block mt-8 grid grid-cols-2 items-end gap-12 border-t border-zinc-200 pt-6 text-[10px]">
                    <div class="text-center">
                        <p class="leading-snug text-zinc-600">Petugas / Bendahara,</p>
                        <div class="h-14"></div>
                        <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ $gabungan->pemosting?->name ?? $gabungan->pembuat?->name }}</p>
                    </div>
                    <div class="text-center">
                        <p class="leading-snug text-zinc-600">
                            {{ $sekolah->kota ?? 'Bandung' }}, {{ $gabungan->tanggal?->translatedFormat('d F Y') }}<br>
                            Kepala Sekolah,
                        </p>
                        <div class="h-14"></div>
                        <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ $sekolah->nama_kepala_sekolah ?? '-' }}</p>
                    </div>
                </div>
            @endif

            <footer class="mt-6 flex items-center justify-between border-t border-zinc-200 pt-1.5 text-[8.5px] text-zinc-500">
                <span class="truncate">{{ $sekolah->nama_sekolah }} — Rekap Pembayaran Gabungan</span>
                <span class="shrink-0">Halaman {{ $halamanIndex + 1 }} dari {{ $totalHalaman }}</span>
            </footer>
        </section>
    @endforeach
</body>
</html>
