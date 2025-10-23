<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data User Management</title>
    {{-- Styling untuk DomPDF --}}
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18px; }

        table {
            width: 100%;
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
    <h1>Daftar Pengguna (User Management)</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">Name</th>
                <th style="width: 30%;">Email</th>
                <th style="width: 15%;">Role</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Photo File</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mens as $index => $men)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $men->name }}</td>
                    <td>{{ $men->email }}</td>
                    <td style="text-align: center;">{{ ucfirst($men->role) }}</td>
                    <td style="text-align: center;">{{ ucfirst($men->status) }}</td>
                    {{-- Tampilkan nama file photo saja --}}
                    <td style="text-align: center;">{{ $men->photo_url ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data pengguna yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>