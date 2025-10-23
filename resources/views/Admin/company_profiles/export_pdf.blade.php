<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Company Profiles</title>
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
    <h1>Daftar Company Profiles</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Slogan</th>
                <th>Description</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Footer_text</th>
                <th>Address</th>
                <th>Logo File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($profiles as $index => $profile)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $profile->name }}</td>
                    <td>{{ $profile->slogan ?? '-' }}</td>
                    {{-- Batasi deskripsi dan hilangkan tag HTML --}}
                    <td>{{ Str::limit(strip_tags($profile->description), 80) }}</td>
                    <td>{{ $profile->email ?? '-' }}</td>
                    <td>{{ $profile->phone ?? '-' }}</td>
                    <td>{{ $profile->footer_text ?? '-' }}</td>
                    <td>{{ Str::limit($profile->address, 50) ?? '-' }}</td>
                    {{-- Tampilkan nama file logo saja --}}
                    <td>{{ $profile->logo ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data profil perusahaan yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>