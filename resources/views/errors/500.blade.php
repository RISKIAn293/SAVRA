<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Server Error | SAVRA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/savra.css') }}">
    <style>
        body { background: var(--savra-navy); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 3rem; text-align: center; max-width: 480px; width: 100%; }
        .error-code { font-size: 7rem; font-weight: 800; line-height: 1; color: #f39c12; }
    </style>
</head>
<body>
<div class="error-card">
    <div class="error-code">500</div>
    <h4 class="text-white fw-bold mt-2 mb-2">Terjadi Kesalahan Server</h4>
    <p class="text-white-50 small mb-4">Ada masalah internal pada server. Tim kami sedang menginvestigasi. Coba beberapa saat lagi.</p>
    <div class="d-flex gap-2 justify-content-center">
        <a href="{{ url('/') }}" class="btn btn-savra-teal px-4">
            <i class="bi bi-house-fill me-2"></i>Kembali ke Beranda
        </a>
        <button onclick="location.reload()" class="btn btn-outline-light px-4">
            <i class="bi bi-arrow-clockwise me-2"></i>Coba Lagi
        </button>
    </div>
    <div class="mt-4 pt-3 border-top border-white border-opacity-10">
        <small class="text-white-50">SAVRA — Smart Finance Management System</small>
    </div>
</div>
</body>
</html>
