<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Informasi</title>
    <!-- Memuat CSS & JS menggunakan Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('{{ asset("images/unpam.jpeg") }}') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h3 {
            font-weight: 800;
            color: #333;
            margin-top: 10px;
            font-size: 1.5rem;
        }

        .login-header span {
            font-size: 0.85rem;
            font-weight: 600;
            color: #e6b800;
            letter-spacing: 1px;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }

        .btn-custom {
            background-color: #ffc107;
            border: none;
            color: #000;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #e0a800;
            color: #000;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <span>UNIVERSITAS PAMULANG</span>
            <h3>Admin Panel Login</h3>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 mb-3 text-center" style="font-size: 0.9rem; border-radius: 8px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label text-muted fw-bold" style="font-size: 0.85rem;">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@example.com">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-muted fw-bold" style="font-size: 0.85rem;">Password</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-custom w-100 shadow-sm">Masuk ke Dashboard</button>
        </form>
    </div>

</body>
</html>