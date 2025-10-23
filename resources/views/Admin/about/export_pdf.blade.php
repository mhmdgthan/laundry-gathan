<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>About Section Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>About Sections Data</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Image URL</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($abouts as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->title }}</td>
                    <td>{{ Str::limit($a->content, 50) }}</td>
                    <td>{{ $a->image_url }}</td>
                    <td>{{ $a->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
