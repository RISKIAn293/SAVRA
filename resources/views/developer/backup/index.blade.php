@extends('layouts.app')

@section('title', 'Backup & Recovery — Developer SAVRA')
@section('page_title', 'Cadangan & Pemulihan Database')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Cadangan & Ekspor Database MySQL</h5>
            <p class="text-muted small mb-0">Unduh dump lengkap skema dan data database <strong>{{ $dbName }}</strong> dalam format file <code>.sql</code> standar.</p>
        </div>
        <a href="{{ route('developer.backup.download_sql') }}" class="btn btn-savra-teal">
            <i class="bi bi-cloud-arrow-down-fill me-1"></i> Unduh Dump SQL Sekarang
        </a>
    </div>

    <div class="savra-card p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-database-check text-teal me-2"></i>Inventaris Tabel Siap Cadang ({{ count($tableList) }} Tabel)</h6>

        <div class="row g-3">
            @foreach($tableList as $tbl)
                <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                    <div class="p-3 rounded-4 border bg-glass d-flex justify-content-between align-items-center">
                        <div class="overflow-hidden">
                            <span class="fw-bold font-monospace small d-block text-truncate text-teal">{{ $tbl['name'] }}</span>
                            <small class="text-muted">{{ $tbl['rows'] }} baris data</small>
                        </div>
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 p-3 rounded-4 bg-glass border border-white border-opacity-10 small text-muted">
            <i class="bi bi-info-circle me-1"></i> <strong>Prosedur Pemulihan:</strong> File <code>.sql</code> yang diunduh dapat diimpor langsung melalui phpMyAdmin (XAMPP) atau CLI MySQL dengan perintah: <code>mysql -u root savra_db &lt; file.sql</code>.
        </div>
    </div>

</div>
@endsection
