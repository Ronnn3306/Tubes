<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Si Kamba</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px; /* Sudut lebih bulat */
            box-shadow: 0 15px 35px rgba(0,0,0,0.08); /* Bayangan halus */
            width: 100%;
            max-width: 420px;
            border: none;
        }
        .brand-title {
            font-weight: 600;
            color: #2c3e50;
            margin-top: 10px;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            background-color: #fcfcfc;
            font-size: 14px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #b01a2b; /* Warna merah saat diklik */
            background-color: #fff;
        }
        /* Custom Input Group untuk Password menyatu */
        .input-group-text {
            background: #fcfcfc;
            border-left: none;
            border-radius: 0 10px 10px 0;
            border: 1px solid #e0e0e0;
            border-left: none;
            cursor: pointer;
            color: #871a1aff;
        }
        .password-field {
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .password-field:focus + .input-group-text {
            border-color: #b01a2b;
        }
        .btn-primary {
            background: #b01a2b;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #8f1220;
            transform: translateY(-2px); /* Efek tombol naik dikit */
            box-shadow: 0 5px 15px rgba(176, 26, 43, 0.3);
        }
        .logo-img {
            height: 60px;
            width: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Si Kamba" class="logo-img" onerror="this.style.display='none'; document.getElementById('fallback-icon').style.display='inline-block';">
            
            <div id="fallback-icon" style="display:none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="#b01a2b" class="bi bi-heart-fill" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
                </svg>
            </div>

            <h4 class="brand-title">Si Kamba</h4>
            <p class="text-muted small">Sistem Kampus Berbagi</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger p-2 small rounded-3 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label small text-muted fw-bold ms-1">Email Kampus</label>
                <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label small text-muted fw-bold ms-1">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control password-field" id="passwordInput" placeholder="••••••••" required>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i id="eyeIcon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829z"/><path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12-.708.708z"/></svg>
                        </i>
                    </span>
                </div>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-primary">Masuk Sekarang</button>
            </div>

            <div class="text-center">
                <p class="small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #b01a2b;">Daftar di sini</a></p>
            </div>
        </form>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById("passwordInput");
            var icon = document.getElementById("eyeIcon");
            if (input.type === "password") {
                input.type = "text";
                // Ganti icon mata terbuka (SVG)
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#b01a2b" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>';
            } else {
                input.type = "password";
                // Ganti icon mata tertutup
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829z"/><path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12-.708.708z"/></svg>';
            }
        }
    </script>
</body>
</html>