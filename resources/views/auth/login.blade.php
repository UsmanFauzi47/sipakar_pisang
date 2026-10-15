<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiPakar Pisang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f5f5f3; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-wrap { width: 100%; max-width: 400px; padding: 24px; }
        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 32px; justify-content: center; }
        .logo-icon { width: 40px; height: 40px; background: #3B6D11; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .logo-text { font-size: 18px; font-weight: 600; color: #1a1a1a; }
        .logo-sub { font-size: 12px; color: #888; }
        .card { background: #fff; border: 1px solid #e8e8e5; border-radius: 12px; padding: 28px; }
        .card-title { font-size: 16px; font-weight: 600; color: #1a1a1a; margin-bottom: 4px; }
        .card-sub { font-size: 13px; color: #888; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { font-size: 13px; font-weight: 500; color: #444; display: block; margin-bottom: 6px; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #e0e0dd;
            border-radius: 8px; font-size: 13px; color: #1a1a1a;
            outline: none; transition: border 0.15s; font-family: 'Inter', sans-serif;
            background: #fff;
        }
        input:focus { border-color: #3B6D11; }
        .btn { width: 100%; padding: 10px; background: #3B6D11; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; font-family: 'Inter', sans-serif; transition: background 0.15s; margin-top: 4px; }
        .btn:hover { background: #27500A; }
        .error { font-size: 12px; color: #A32D2D; margin-top: 4px; }
        .alert { padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; background: #FCEBEB; color: #A32D2D; border: 1px solid #F7C1C1; }
        .remember { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; margin-bottom: 16px; }
        .remember input[type="checkbox"] { width: auto; accent-color: #3B6D11; }
        .footer-text { text-align: center; font-size: 12px; color: #aaa; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="logo">
            <div class="logo-icon">
                <svg width="22" height="22" viewBox="0 0 18 18" fill="none">
                    <path d="M9 2C6 2 4 5 4 9C4 13 7 16 9 16C11 16 14 13 14 9C14 5 12 2 9 2Z" fill="white" opacity="0.9"/>
                    <line x1="9" y1="2" x2="9" y2="16" stroke="#3B6D11" stroke-width="1.4"/>
                    <line x1="9" y1="8" x2="12" y2="6" stroke="#3B6D11" stroke-width="0.9"/>
                    <line x1="9" y1="10" x2="6" y2="9" stroke="#3B6D11" stroke-width="0.9"/>
                </svg>
            </div>
            <div>
                <div class="logo-text">SiPakar Pisang</div>
                <div class="logo-sub">Sistem Pakar Penyakit Tanaman Pisang</div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Masuk ke sistem</div>
            <div class="card-sub">Gunakan akun yang sudah terdaftar</div>

            @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember" style="margin:0; font-weight:400; cursor:pointer;">Ingat saya</label>
                </div>
                <button type="submit" class="btn">Masuk</button>
            </form>
        </div>

        <div class="footer-text">SiPakar Pisang v1.0 - Sistem Pakar Penyakit Tanaman Pisang</div>
    </div>
</body>
</html>