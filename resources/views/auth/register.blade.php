<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Masakan Tante Misna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Nunito',sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#1a0a0a 0%,#c0392b 60%,#e67e22 100%);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:2rem 1rem;
        }

        .auth-card{
            background:#fff;
            border-radius:20px;
            padding:2.5rem;
            box-shadow:0 20px 60px rgba(0,0,0,.3);
            width:100%;
            max-width:500px;
        }

        .brand-title{
            font-family:'Playfair Display',serif;
            color:#c0392b;
            font-size:1.8rem;
        }

        .logo{
            width:120px;
            height:auto;
        }

        .btn-primary{
            background:#c0392b;
            border-color:#c0392b;
            font-weight:700;
            padding:.65rem;
        }

        .btn-primary:hover{
            background:#962d22;
            border-color:#962d22;
        }

        .form-control:focus{
            border-color:#c0392b;
            box-shadow:0 0 0 .2rem rgba(192,57,43,.2);
        }

        .form-control{
            border-radius:10px;
            padding:.65rem 1rem;
        }

        .input-group-text{
            background:#f8f9fa;
        }
    </style>
</head>
<body>

<div class="auth-card">

    {{-- Logo --}}
    <div class="text-center mb-4">
        <div class="mb-2">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Masakan Tante Misna"
                 class="logo">
        </div>

        <h1 class="brand-title">Masakan Tante Misna</h1>

        <p class="text-muted small mb-1">
            Masakan rumahan, cita rasa istimewa
        </p>

        <h6 class="text-secondary">
            Buat Akun Baru
        </h6>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            @foreach ($errors->all() as $error)
                <div>
                    <i class="bi bi-x-circle me-1"></i>{{ $error }}
                </div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label small fw-semibold">
                Nama Lengkap
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-person"></i>
                </span>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label small fw-semibold">
                Email
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control"
                       placeholder="email@example.com"
                       required>
            </div>
        </div>

        {{-- No HP --}}
        <div class="mb-3">
            <label class="form-label small fw-semibold">
                Nomor HP
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-phone"></i>
                </span>

                <input type="text"
                       name="phone"
                       value="{{ old('phone') }}"
                       class="form-control"
                       placeholder="08xxxxxxxxxx"
                       required>
            </div>
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label small fw-semibold">
                Alamat Lengkap
            </label>

            <textarea name="address"
                      rows="3"
                      class="form-control"
                      placeholder="Masukkan alamat lengkap"
                      required>{{ old('address') }}</textarea>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label small fw-semibold">
                Password
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Minimal 6 karakter"
                       required>

                <button type="button"
                        class="input-group-text"
                        onclick="togglePass('password','eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </button>
            </div>
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-4">
            <label class="form-label small fw-semibold">
                Konfirmasi Password
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock-fill"></i>
                </span>

                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password"
                       required>

                <button type="button"
                        class="input-group-text"
                        onclick="togglePass('password_confirmation','eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </button>
            </div>
        </div>

        <button type="submit"
                class="btn btn-primary w-100 rounded-pill">
            <i class="bi bi-person-plus me-2"></i>
            Daftar Sekarang
        </button>
    </form>

    <div class="text-center mt-3">
        <p class="small text-muted mb-0">
            Sudah punya akun?

            <a href="{{ route('login') }}"
               class="text-decoration-none fw-bold"
               style="color:#c0392b;">
                Login sekarang
            </a>
        </p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePass(id, iconId)
{
    const input = document.getElementById(id);
    const icon  = document.getElementById(iconId);

    if(input.type === 'password')
    {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    }
    else
    {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

</body>
</html>