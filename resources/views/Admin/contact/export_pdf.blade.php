<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pesan Kontak</title>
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
    <h1>Daftar Pesan Kontak</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Name</th>
                <th style="width: 20%;">Email</th>
                <th style="width: 20%;">Subject</th>
                <th style="width: 40%;">Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $index => $contact)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->subject }}</td>
                    {{-- Batasi pesan agar tabel tetap rapi --}}
                    <td>{{ Str::limit($contact->message, 150) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data pesan kontak yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>