@props(['data' => null])

@if ($data && ! empty($data['baris']))
    <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-gray-700 dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-4 py-2.5 dark:border-gray-700 dark:bg-gray-800/60">
            <span class="text-xs font-semibold text-slate-700 dark:text-gray-200">
                Pratinjau Data ({{ $data['total'] }} baris)
            </span>
            @if ($data['total'] > count($data['baris']))
                <span class="text-xs text-slate-500 dark:text-gray-400">
                    Menampilkan {{ count($data['baris']) }} baris pertama
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs dark:divide-gray-700">
                <thead class="bg-slate-50/70 dark:bg-gray-800/40">
                    <tr>
                        <th class="px-3 py-2 font-semibold text-slate-600 dark:text-gray-300">#</th>
                        @foreach ($data['kolom'] as $kolom)
                            <th class="px-3 py-2 font-semibold text-slate-600 dark:text-gray-300">{{ $kolom }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-gray-800">
                    @foreach ($data['baris'] as $idx => $row)
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-gray-800/30">
                            <td class="px-3 py-2 text-slate-400 dark:text-gray-500">{{ $idx + 1 }}</td>
                            @foreach ($data['kolom'] as $kolom)
                                <td class="whitespace-nowrap px-3 py-2 text-slate-700 dark:text-gray-200">
                                    {{ $row[$kolom] ?? '-' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
