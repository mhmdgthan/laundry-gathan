<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Kategori Blog</title>
    {{-- Styling untuk DomPDF harus menggunakan CSS inline atau tag <style> --}}
    <style>
        /* Gaya dasar untuk PDF */
        body { font-family: sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18px; }

        /* Gaya Tabel */
        table {
            width: 80%; /* Atur lebar tabel agar terlihat lebih rapi di tengah */
            margin: 0 auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Daftar Kategori Blog</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">No</th>
                <th style="width: 85%;">Nama Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $index => $category)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $category->category_name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align: center;">Tidak ada data kategori yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>