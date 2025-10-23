<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Fun Facts</title>
    {{-- Styling untuk DomPDF --}}
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18px; }

        table {
            width: 80%; 
            margin: 0 auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Daftar Fun Facts</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th style="width: 40%;">Title</th>
                <th style="width: 30%;">Number Value</th>
                <th style="width: 20%;">Icon File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($funfacts as $index => $funfact)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $funfact->title }}</td>
                    <td style="text-align: center;">{{ number_format($funfact->number_value, 0, ',', '.') }}</td>
                    {{-- Tampilkan nama file icon saja, karena gambar sulit di-render oleh DomPDF --}}
                    <td style="text-align: center;">{{ $funfact->icon_image ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada data fun fact yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>