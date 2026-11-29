@extends('layouts.app')

@section('title', 'Server Monitoring — Developer SAVRA')
@section('page_title', 'Server Monitoring & Environment')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Server & Runtime Environment</h5>
        <p class="text-muted small mb-0">Informasi lingkungan eksekusi host, konfigurasi PHP.ini, dan kapasitas penyimpanan.</p>
    </div>

    <!-- 4 Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Sistem Operasi</span>
                <h6 class="fw-bold mb-0 text-dark mt-1">{{ $os }}</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Software: {{ $serverSoftware }}</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">PHP Memory Limit</span>
                <h4 class="fw-bold mb-0 text-teal font-monospace mt-1">{{ $memoryLimit }}</h4>
                <small class="text-muted" style="font-size: 0.72rem;">Max Execution: {{ $maxExecutionTime }}</small>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Kapasitas Disk Digunakan</span>
                <h4 class="fw-bold mb-0 font-monospace mt-1">{{ $diskUsedGb }} GB <small class="fs-6 fw-normal text-muted">/ {{ $diskTotalGb }} GB</small></h4>
                <div class="progress progress-savra mt-2">
                    <div class="progress-bar bg-teal" style="width: {{ $diskUsedPercent }}%; background-color: var(--savra-teal);"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="savra-card p-3">
                <span class="text-muted small">Upload & Post Max Size</span>
                <h5 class="fw-bold mb-0 text-dark font-monospace mt-1">{{ $uploadMaxFilesize }}</h5>
                <small class="text-muted" style="font-size: 0.72rem;">Post Max Size: {{ $postMaxSize }}</small>
            </div>
        </div>
    </div>

    <!-- Loaded Extensions Table -->
    <div class="savra-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-puzzle text-teal me-2"></i>Ekstensi PHP Aktif ({{ count($loadedExtensions) }} Ekstensi)</h6>
            <span class="badge rounded-pill badge-glass">PHP {{ $phpVersion }}</span>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @foreach($loadedExtensions as $ext)
                <span class="badge rounded-pill badge-glass px-2 py-1 font-monospace" style="font-size: 0.785rem;">
                    {{ $ext }}
                </span>
            @endforeach
        </div>
    </div>

</div>
@endsection
