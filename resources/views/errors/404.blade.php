{{-- resources/views/errors/404.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Nunito',sans-serif; min-height:100vh; display:flex;
               align-items:center; justify-content:center;
               background:linear-gradient(135deg,#fdf6f0 0%,#fff 100%); }
        .code { font-family:'Playfair Display',serif; font-size:8rem;
                color:#c0392b; line-height:1; }
    </style>
</head>
<body>
<div class="text-center px-4">
    <div class="code">404</div>
    <h2 class="fw-700 mt-2">Halaman Tidak Ditemukan</h2>
    <p class="text-muted mb-4">Halaman yang kamu cari tidak ada atau sudah dipindah.</p>
    <a href="{{ url('/') }}" class="btn rounded-pill px-4" style="background:#c0392b;color:#fff;font-weight:700">
        ← Kembali ke Beranda
    </a>
</div>
</body>
</html>
