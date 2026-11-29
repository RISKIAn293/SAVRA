<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | SAVRA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/savra.css') }}">
    <style>
        body { background: var(--savra-navy); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 3rem; text-align: center; max-width: 480px; width: 100%; }
        .error-code { font-size: 7rem; font-weight: 800; line-height: 1; color: #e74c3c; }
    </style>
</head>
<body>
<div class="error-card">
    <div class="error-code">403</div>
    <h4 class="text-white fw-bold mt-2 mb-2">Akses Ditolak</h4>
    <p class="text-white-50 small mb-4">Kamu tidak memiliki izin untuk mengakses halaman ini. Pastikan kamu login dengan akun yang sesuai.</p>
    <div class="d-flex gap-2 justify-content-center">
        @auth
            <a href="{{ url('/') }}" class="btn btn-savra-teal px-4">
                <i class="bi bi-house-fill me-2"></i>Kembali ke Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-savra-teal px-4">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </a>
        @endauth
        <button onclick="history.back()" class="btn btn-outline-light px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </button>
    </div>
    <div class="mt-4 pt-3 border-top border-white border-opacity-10">
        <small class="text-white-50">SAVRA — Smart Finance Management System</small>
    </div>
</div>
</body>
</html>
