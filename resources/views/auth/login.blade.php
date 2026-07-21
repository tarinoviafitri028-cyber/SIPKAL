<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPKAL - Login VTS Dumai</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; min-height: 100vh; display: flex; background: #0a2a4a; }
        .login-container { display: flex; width: 100%; min-height: 100vh; }
        .login-left { flex: 1; background: linear-gradient(135deg, #0a2a4a 0%, #0d3b66 50%, #1a5276 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 2rem; color: white; position: relative; overflow: hidden; }
        .login-left::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('{{ asset("images/Kantor.jpeg") }}') center/cover no-repeat; opacity: 0.12; }
        .login-left-content { position: relative; z-index: 1; text-align: center; max-width: 420px; }
        .login-logo { display: flex; justify-content: center; align-items: center; gap: 16px; margin-bottom: 1.5rem; }
        .login-logo img { height: 64px; width: auto; object-fit: contain; }
        .login-left h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; letter-spacing: 2px; }
        .login-left p { font-size: 0.9rem; opacity: 0.7; line-height: 1.6; }
        .login-right { width: 420px; background: white; display: flex; flex-direction: column; justify-content: center; padding: 2.5rem; }
        .login-right h2 { font-size: 1.25rem; color: #1e293b; margin-bottom: 0.25rem; }
        .login-right .subtitle { font-size: 0.8rem; color: #64748b; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 0.3rem; }
        .form-control { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.875rem; outline: none; transition: border 0.15s; }
        .form-control:focus { border-color: #0d3b66; box-shadow: 0 0 0 3px rgba(13,59,102,0.1); }
        .btn-login { width: 100%; padding: 0.65rem; background: #0d3b66; color: white; border: none; border-radius: 6px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: background 0.15s; margin-top: 0.5rem; }
        .btn-login:hover { background: #0a2a4a; }
        .alert { padding: 0.65rem 0.75rem; border-radius: 6px; margin-bottom: 1rem; font-size: 0.8rem; background: #fce4ec; color: #b71c1c; border: 1px solid #f8bbd0; }
        .remember { display: flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #64748b; margin-top: 0.5rem; }
        .login-footer { margin-top: 2rem; text-align: center; font-size: 0.75rem; color: #94a3b8; }
        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="login-left-content">
                <div class="login-logo">
                    <img src="{{ asset('images/Kala NAVIGASI.png') }}" alt="Kala Navigasi">
                    <img src="{{ asset('images/Logo Perhubungan.png') }}" alt="Logo Perhubungan">
                </div>
                <h1>SIPKAL</h1>
                <p>Sistem Informasi Pencatatan Kapal<br>Vessel Traffic Service (VTS) Dumai</p>
            </div>
        </div>
        <div class="login-right">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Silakan login untuk melanjutkan</p>

            @if($errors->any())
                <div class="alert">{{ $errors->first('username') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
            <div class="login-footer">
                &copy; {{ date('Y') }} SIPKAL VTS Dumai
            </div>
        </div>
    </div>
</body>
</html>

