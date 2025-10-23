<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Testimonials</title>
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
    <h1>Daftar Testimonial</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Customer Name</th>
                <th style="width: 20%;">Customer Title</th>
                <th style="width: 45%;">Message</th>
                <th style="width: 10%;">Photo File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testimonials as $index => $testimonial)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $testimonial->customer_name }}</td>
                    <td>{{ $testimonial->customer_title ?? '-' }}</td>
                    {{-- Batasi pesan agar tabel tetap rapi --}}
                    <td>{{ Str::limit($testimonial->message, 150) }}</td>
                    {{-- Tampilkan nama file photo saja --}}
                    <td style="text-align: center;">{{ $testimonial->photo_url ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data testimonial yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>