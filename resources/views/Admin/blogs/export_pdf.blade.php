<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Blog</title>
    {{-- Styling PDF harus menggunakan CSS inline atau tag <style> --}}
    <style>
        /* Gaya dasar untuk PDF */
        body { font-family: sans-serif; font-size: 10px; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18px; }

        /* Gaya Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            vertical-align: top; /* Penting untuk deskripsi */
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Laporan Data Postingan Blog</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Description</th>
                <th>Image</th>
                <th>Post Date</th>
                <th>Category ID</th>
                <th>Author</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $index => $blog)
                <tr>
                    {{-- No --}}
                    <td style="text-align: center;">{{ $index + 1 }}</td>

                    {{-- Title --}}
                    <td>{{ $blog->title }}</td>

                    {{-- Description: Batasi panjangnya (misalnya 150 karakter) dan hapus tag HTML (jika ada) --}}
                    <td>{{ Str::limit(strip_tags($blog->description), 150) }}</td>
                    <td>{{ $blog->image }}</td>
                    {{-- Post Date: Format tanggal agar mudah dibaca --}}
                    <td>{{ $blog->post_date ? \Carbon\Carbon::parse($blog->post_date)->format('d M Y') : '-' }}</td>

                    {{-- Category ID: Asumsi Category ID saja yang disimpan --}}
                    <td style="text-align: center;">{{ $blog->category_id ?? '_' }}</td>

                    {{-- Author --}}
                    <td>{{ $blog->author ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data blog yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>