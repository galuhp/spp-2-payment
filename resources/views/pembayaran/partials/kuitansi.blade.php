<div class="kuitansi max-w-2xl mx-auto mb-6 rounded-xl border border-zinc-200 bg-white p-8 text-zinc-900 shadow-sm">
    <!-- Kop Sekolah -->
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
                <p class="mt-0.5 text-[11px] leading-snug text-zinc-600">
                    {{ $sekolah->alamatLengkap() }} &bull; Telp. {{ $sekolah->no_telp }}
                </p>
                <p class="text-[10px] leading-snug text-zinc-500">
                    Website: {{ $sekolah->website ?? '-' }} &bull; NPSN: {{ $sekolah->npsn ?? '-' }}
                </p>
            </div>
        </div>
        <div class="shrink-0 text-right">
            <div class="text-[9px] font-bold uppercase tracking-[.1em] text-zinc-500">Kuitansi Pembayaran SPP</div>
            <div class="mt-1 font-mono text-sm font-bold tabular-nums text-zinc-900">{{ $pembayaran->kode_transaksi }}</div>
            <div class="mt-1 text-[9px] text-zinc-500">{{ $pembayaran->tgl_bayar->translatedFormat('d F Y') }}</div>
        </div>
    </div>

    @if($pembayaran->isVoid())
        <div class="mt-4 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-[11px] leading-relaxed text-rose-800">
            <strong class="uppercase tracking-wide">Transaksi Dibatalkan</strong>
            @if($pembayaran->void_at)
                &bull; {{ $pembayaran->void_at->translatedFormat('d F Y H:i') }}
            @endif
            @if($pembayaran->void_alasan)
                <div class="mt-1">Alasan: {{ $pembayaran->void_alasan }}</div>
            @endif
        </div>
    @endif

    <!-- Identitas Siswa & Detail Transaksi -->
    <div class="grid grid-cols-2 gap-x-8 gap-y-1 border-b border-zinc-200 py-4 text-[11px]">
        <div class="space-y-1">
            <div class="flex gap-2">
                <span class="w-24 shrink-0 text-zinc-500">Nama Siswa</span>
                <span class="font-semibold text-zinc-900">{{ $pembayaran->siswa?->nama }}</span>
            </div>
            <div class="flex gap-2">
                <span class="w-24 shrink-0 text-zinc-500">NISN / NIS</span>
                <span class="font-mono tabular-nums text-zinc-800">{{ $pembayaran->siswa?->nisn }} / {{ $pembayaran->siswa?->nis }}</span>
            </div>
            <div class="flex gap-2">
                <span class="w-24 shrink-0 text-zinc-500">Kelas / Jurusan</span>
                <span class="text-zinc-800">{{ $pembayaran->siswa?->kelas?->nama_kelas }} ({{ $pembayaran->siswa?->kelas?->jurusan?->nama }})</span>
            </div>
        </div>
        <div class="space-y-1">
            <div class="flex justify-between gap-3">
                <span class="text-zinc-500">Tanggal Bayar</span>
                <span class="font-semibold tabular-nums text-zinc-800">{{ $pembayaran->tgl_bayar->translatedFormat('d F Y') }}</span>
            </div>
            @if($pembayaran->created_at)
                <div class="flex justify-between gap-3">
                    <span class="text-zinc-500">Waktu Transaksi</span>
                    <span class="font-mono tabular-nums text-zinc-800">{{ $pembayaran->created_at->format('H:i:s') }} WIB</span>
                </div>
            @endif
            <div class="flex justify-between gap-3">
                <span class="text-zinc-500">Metode</span>
                <span class="text-zinc-800">{{ $pembayaran->metode_pembayaran }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-zinc-500">Petugas Kasir</span>
                <span class="text-zinc-800">{{ $pembayaran->user?->name }}</span>
            </div>
        </div>
    </div>

    <!-- Rincian Pembayaran -->
    <table class="kuitansi-table mt-4 w-full table-fixed border-collapse text-[11px]">
        <colgroup>
            <col style="width: 6%">
            <col style="width: 56%">
            <col style="width: 18%">
            <col style="width: 20%">
        </colgroup>
        <thead>
            <tr class="border-y border-zinc-300 bg-zinc-50 text-[9px] uppercase tracking-[.04em] text-zinc-700">
                <th class="px-2 py-2 text-center font-bold">No</th>
                <th class="px-2 py-2 text-left font-bold">Keterangan / Pos Pembayaran</th>
                <th class="px-2 py-2 text-center font-bold">Tahun Ajaran</th>
                <th class="px-2 py-2 text-right font-bold">Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-100">
            @php $total = 0; @endphp
            @foreach($relatedPayments as $index => $trx)
                @php $total += $trx->jumlah_bayar; @endphp
                <tr>
                    <td class="px-2 py-2 text-center tabular-nums text-zinc-600">{{ $index + 1 }}</td>
                    <td class="px-2 py-2">
                        <span class="font-medium text-zinc-900">{{ $trx->namaPos() }}</span>
                        @if($sub = $trx->subsidi())
                            <span class="block text-[9px] font-normal italic text-zinc-500">* Potongan subsidi/diskon {{ $sub->persentase }}%</span>
                        @endif
                    </td>
                    <td class="px-2 py-2 text-center tabular-nums text-zinc-700">{{ $trx->spp?->tahun_ajaran }}</td>
                    <td class="whitespace-nowrap px-2 py-2 text-right font-semibold tabular-nums">{{ $trx->formattedJumlahBayar() }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="border-t-2 border-zinc-900 font-bold">
                <td colspan="3" class="px-2 py-2 text-right text-[9px] uppercase tracking-[.04em] text-zinc-600">Total Penerimaan</td>
                <td class="whitespace-nowrap px-2 py-2 text-right text-[12px] tabular-nums">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @php
        $hasSubsidi = collect($relatedPayments)->contains(fn ($t) => $t->subsidi() !== null);
    @endphp
    @if($hasSubsidi)
        <p class="mt-1 text-[9px] italic leading-snug text-zinc-500">
            * Catatan: Nominal pembayaran telah memperhitungkan potongan subsidi/diskon siswa.
        </p>
    @endif

    <!-- QR Verifikasi & Tanda Tangan -->
    <div class="kuitansi-signature mt-6 grid grid-cols-3 items-end gap-6 border-t border-zinc-200 pt-5 text-[10px]">
        <div class="text-center">
            <p class="leading-snug text-zinc-600">Siswa / Orang Tua,</p>
            <div class="h-14"></div>
            <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ $pembayaran->siswa?->nama }}</p>
        </div>
        <div class="flex flex-col items-center justify-center text-center">
            <div class="inline-block rounded-lg border border-zinc-300 bg-white p-1.5 shadow-2xs">
                {!! $pembayaran->qrCodeSvg(92) !!}
            </div>
            <p class="mt-1.5 text-[9px] font-bold uppercase tracking-[.08em] text-zinc-700">Scan Cek Bukti Asli</p>
            <p class="mt-0.5 text-[8px] leading-tight text-zinc-500">Verifikasi online orang tua/wali</p>
        </div>
        <div class="text-center">
            <p class="leading-snug text-zinc-600">
                {{ $sekolah->kota ?? 'Bandung' }}, {{ $pembayaran->tgl_bayar->translatedFormat('d F Y') }}<br>
                Petugas Kasir,
            </p>
            <div class="h-14"></div>
            <p class="text-[11px] font-bold underline decoration-1 underline-offset-2">{{ $pembayaran->user?->name }}</p>
        </div>
    </div>

    <p class="mt-5 border-t border-dashed border-zinc-200 pt-3 text-center text-[9px] leading-relaxed text-zinc-500">
        * Kuitansi ini sah diterbitkan oleh sistem sekolah{{ $pembayaran->created_at ? ' pada ' . $pembayaran->created_at->translatedFormat('d F Y H:i:s') . ' WIB' : '' }}.
        Orang tua dapat memindai (scan) QR Code di atas menggunakan kamera HP untuk melihat bukti pembayaran digital resmi.
    </p>
</div>
