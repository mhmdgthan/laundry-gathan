<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>
    /* Menggunakan font Poppins yang sama dengan layout admin */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    body {
        /* Gradien latar belakang yang lebih halus atau polos dari layout admin */
        /* Mengganti gradien cerah dengan latar belakang body admin yang lebih minimalis */
        background-color: #f4f7f6; /* Warna latar belakang body admin */
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }

    .login-card {
        background: #fff;
        border-radius: 16px;
        /* Menggunakan box-shadow yang lebih lembut */
        box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        padding: 2.5rem; /* Tambahkan sedikit padding */
        width: 100%;
        max-width: 420px;
    }

    .login-card h3 {
        text-align: center;
        margin-bottom: 2rem; /* Jarak bawah lebih besar */
        font-weight: 700; /* Lebih tebal */
        color: #1a3a6e; /* Warna biru tua dari sidebar admin */
        font-size: 1.75rem;
    }

    /* Gaya input yang lebih bersih (Optional: Bootstrap 5 sudah cukup bagus) */
    .form-control:focus {
        border-color: #1a3a6e; /* Fokus border mengikuti warna tema */
        box-shadow: 0 0 0 0.25rem rgba(26, 58, 110, 0.25);
    }
    
    /* Tombol primer menggunakan warna biru tua dari sidebar admin */
    .btn-primary {
        background-color: #1a3a6e; /* Warna biru tua dari sidebar admin */
        border-color: #1a3a6e;
        padding: 0.75rem 1rem;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2a5298; /* Warna hover dari link sidebar aktif */
        border-color: #2a5298;
    }
    
    /* Styling untuk label agar terlihat lebih menonjol */
    .mb-3 label {
        font-weight: 500;
        color: #343a40;
        margin-bottom: 0.5rem;
        display: block;
    }

    .alert {
        border-radius: 8px; /* Sudut membulat untuk notifikasi */
        font-size: 0.9rem;
    }

    .alert ul {
        margin: 0;
        padding-left: 1.25rem;
    }
</style>
</head>
<body>

<div class="login-card">
    <h3>Admin Login</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required autofocus>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
