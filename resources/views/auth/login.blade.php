<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ChemTrack Lab Inventory</title>
    <link rel="stylesheet" href="{{ asset('css/lab-theme.css') }}">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-left">
        <div>
            <span class="lab-badge">⚗️ CHEMICAL & REAGENT SYSTEM</span>
            <h1>ChemTrack<br>Lab Inventory</h1>
            <p>Sistem pemantauan reagen, bahan kimia, dan masa kedaluwarsa laboratorium secara terpadu dan akurat.</p>
        </div>
        <div style="font-size: 12px; color: #a7f3d0;">
            &copy; 2026 ChemTrack Laboratory System
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-box">
            <h2>Selamat Datang</h2>
            <p class="auth-subtitle">Silakan masuk menggunakan akun laboratorium Anda.</p>

            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@lab.id" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
                        <button type="button" class="toggle-eye-btn" onclick="togglePassword('loginPassword', this)" title="Lihat/Sembunyikan Password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px; margin-top: 8px;">Masuk ke Sistem &rarr;</button>
            </form>

            <p style="margin-top: 20px; font-size: 13px; text-align: center; color: #64748b;">
                Belum terdaftar? <a href="{{ route('register') }}" style="color: #0d9488; font-weight: bold; text-decoration: none;">Buat akun baru</a>
            </p>
        </div>
    </div>
</div>

<script>
    const ikonMataBuka = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>`;

    const ikonMataCoret = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
            <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>`;

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = ikonMataCoret;
        } else {
            input.type = 'password';
            btn.innerHTML = ikonMataBuka;
        }
    }
</script>
</body>
</html>
