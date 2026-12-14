<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - ChemTrack Lab Inventory</title>
    <link rel="stylesheet" href="{{ asset('css/lab-theme.css') }}">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-left">
        <div>
            <span class="lab-badge">🧪 SMART LAB MANAGEMENT</span>
            <h1>Registrasi<br>Personel Lab</h1>
            <p>Daftarkan akun Anda untuk memantau stok bahan kimia dan status kedaluwarsa reagen.</p>
        </div>
        <div style="font-size: 12px; color: #a7f3d0;">
            &copy; 2026 ChemTrack Laboratory System
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-box">
            <h2>Buat Akun Baru</h2>
            <p class="auth-subtitle">Pilih peran akun dan lengkapi data pendaftaran.</p>

            @if ($errors->any())
                <div class="alert-error">
                    <ul style="padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Daftar Sebagai</label>
                    <select name="role" class="form-control" required>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Staf / Analis Lab - Lihat Detail)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Kelola Data - Khusus Email Terdaftar)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label>Password (Minimal 6 karakter)</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="regPassword" class="form-control" required>
                        <button type="button" class="toggle-eye-btn" onclick="togglePassword('regPassword', this)" title="Lihat/Sembunyikan Password">                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" required>
                        <button type="button" class="toggle-eye-btn" onclick="togglePassword('regPasswordConfirm', this)" title="Lihat/Sembunyikan Password">                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px; margin-top: 8px;">Daftar Sekarang &rarr;</button>
            </form>

            <p style="margin-top: 20px; font-size: 13px; text-align: center; color: #64748b;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #0d9488; font-weight: bold; text-decoration: none;">Masuk di sini</a>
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
