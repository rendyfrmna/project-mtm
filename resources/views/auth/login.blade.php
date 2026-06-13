{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Masakan Tante Misna</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Nunito',sans-serif;
            min-height:100vh;
            background:linear-gradient(
                135deg,
                #1a0a0a 0%,
                #c0392b 60%,
                #e67e22 100%
            );
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .auth-card{
            background:#fff;
            width:100%;
            max-width:450px;
            padding:40px;
            border-radius:20px;
            box-shadow:0 20px 60px rgba(0,0,0,.25);
        }

        .logo-img{
            width:110px;
            height:110px;
            object-fit:contain;
            margin-bottom:10px;
        }

        .brand-title{
            font-family:'Playfair Display',serif;
            color:#c0392b;
            font-size:2rem;
            margin-bottom:8px;
        }

        .form-control{
            border-radius:10px;
            padding:.75rem 1rem;
        }

        .form-control:focus{
            border-color:#c0392b;
            box-shadow:0 0 0 .2rem rgba(192,57,43,.2);
        }

        .btn-primary{
            background:#c0392b;
            border-color:#c0392b;
            font-weight:700;
            padding:.75rem;
            transition:.3s;
        }

        .btn-primary:hover{
            background:#962d22;
            border-color:#962d22;
        }

        .divider{
            text-align:center;
            position:relative;
            margin:20px 0;
        }

        .divider::before{
            content:'';
            position:absolute;
            top:50%;
            left:0;
            right:0;
            border-top:1px solid #ddd;
        }

        .divider span{
            background:#fff;
            padding:0 12px;
            position:relative;
            color:#888;
            font-size:.9rem;
        }

        .input-group-text{
            background:#f8f9fa;
        }

        a{
            color:#c0392b;
            text-decoration:none;
        }

        a:hover{
            color:#962d22;
        }
    </style>
</head>

<body>

<div class="auth-card">

    {{-- Logo & Judul --}}
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Masakan Tante Misna"
             class="logo-img">

        <h1 class="brand-title">Masakan Tante Misna</h1>

        <p class="text-muted small">
            Masakan rumahan, cita rasa istimewa
        </p>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            @foreach ($errors->all() as $error)
                <div>
                    <i class="bi bi-x-circle me-1"></i>{{ $error }}
                </div>
            @endforeach
        </div>
    @endif

    {{-- Success --}}
    @if(session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Login --}}
    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">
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

        <div class="mb-3">
            <label class="form-label fw-bold">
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
                       placeholder="Masukkan password"
                       required>

                <button type="button"
                        class="input-group-text"
                        onclick="togglePass()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input"
                   type="checkbox"
                   name="remember"
                   id="remember">

            <label class="form-check-label" for="remember">
                Ingat Saya
            </label>
        </div>

        <button type="submit"
                class="btn btn-primary w-100 rounded-pill">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Masuk
        </button>
    </form>

    <div class="divider">
        <span>atau</span>
    </div>

    <div class="text-center">
        <p class="mb-0">
            Belum punya akun?

            <a href="{{ route('register') }}" class="fw-bold">
                Daftar Sekarang
            </a>
        </p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePass() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if(password.type === 'password'){
        password.type = 'text';
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    }else{
        password.type = 'password';
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>