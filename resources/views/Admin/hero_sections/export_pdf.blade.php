<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Hero Sections</title>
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
    <h1>Daftar Hero Sections</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Title</th>
                <th style="width: 30%;">Subtitle</th>
                <th style="width: 20%;">Button Text & Link</th>
                <th style="width: 20%;">Image File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($heroes as $index => $hero)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $hero->title }}</td>
                    {{-- Batasi Subtitle --}}
                    <td>{{ Str::limit($hero->subtitle, 100) ?? '-' }}</td>
                    <td>
                        Text: {{ $hero->button_text ?? '-' }} <br>
                        Link: {{ $hero->button_link ?? '-' }}
                    </td>
                    {{-- Tampilkan nama file gambar saja --}}
                    <td style="text-align: center;">{{ $hero->image_url ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data hero section yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>