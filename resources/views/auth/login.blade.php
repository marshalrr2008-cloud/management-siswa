<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Management Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo"><i class="fas fa-graduation-cap"></i></div>
            <h2>EduManage</h2>
            <p class="login-subtitle">Sistem Management Siswa</p>

            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>
                    @foreach($errors->all() as $e) {{ $e }} @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-envelope" style="margin-right:6px"></i>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@sekolah.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-lock" style="margin-right:6px"></i>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="form-group" style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" id="remember" style="accent-color:var(--accent-purple)">
                    <label for="remember" style="font-size:0.85rem;color:var(--text-secondary);cursor:pointer">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Masuk</button>
            </form>

            <div style="text-align:center;margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.06)">
                <p style="font-size:0.75rem;color:var(--text-secondary)">Demo: admin@test.com / admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
