@php
    $orientation = $orientation ?? 'landscape';
    $pageClass = $pageClass ?? '.report-page';
    $tableFontSize = $tableFontSize ?? '9px';
@endphp
<style>
    @media print {
        .no-print { display: none !important; }

        html, body {
            background: #fff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body { font-size: 10px; padding: 0 !important; }

        @page { margin: 12mm 10mm; size: A4 {{ $orientation }}; }

        {{ $pageClass }} {
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        {{ $pageClass }}:not(:last-of-type) {
            break-after: page;
            page-break-after: always;
        }

        table { font-size: {{ $tableFontSize }}; }

        th, td {
            padding: 3px 5px !important;
            line-height: 1.35;
        }

        thead { display: table-header-group; }
        .signature-block { break-inside: avoid; page-break-inside: avoid; }
        tr { break-inside: avoid; page-break-inside: avoid; }

        h1 { font-size: 13px !important; line-height: 1.25 !important; }
        h2 { font-size: 12px !important; line-height: 1.25 !important; }
    }
</style>
