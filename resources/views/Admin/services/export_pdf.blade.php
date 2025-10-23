<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Services</title>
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
    <h1>Daftar Layanan (Services)</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Name</th>
                <th style="width: 15%;">Slug</th>
                <th style="width: 40%;">Content Preview</th>
                <th style="width: 10%;">Author ID</th>
                <th style="width: 10%;">Thumbnail File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $index => $service)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->slug }}</td>
                    {{-- Batasi content dan hilangkan tag HTML/Markdown --}}
                    <td>{{ Str::limit(strip_tags($service->content), 120) }}</td>
                    <td style="text-align: center;">{{ $service->author_id ?? '-' }}</td>
                    {{-- Tampilkan nama file thumbnail saja --}}
                    <td style="text-align: center;">{{ $service->thumbnail ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data layanan yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>