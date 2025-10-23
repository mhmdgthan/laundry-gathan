<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Process Steps</title>
    {{-- Styling untuk DomPDF --}}
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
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
    <h1>Daftar Langkah Proses (Process Steps)</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 10%;">Order</th>
                <th style="width: 25%;">Title</th>
                <th style="width: 45%;">Description</th>
                <th style="width: 15%;">Icon File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($steps as $index => $step)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="text-align: center;">{{ $step->order_number ?? '-' }}</td>
                    <td>{{ $step->title }}</td>
                    {{-- Batasi deskripsi agar tabel tetap rapi --}}
                    <td>{{ Str::limit($step->description, 150) }}</td>
                    {{-- Tampilkan nama file icon saja --}}
                    <td style="text-align: center;">{{ $step->icon_image ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data langkah proses yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>