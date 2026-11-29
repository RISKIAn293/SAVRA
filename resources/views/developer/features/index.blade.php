@extends('layouts.app')

@section('title', 'Feature Flags — Developer SAVRA')
@section('page_title', 'Manajemen Feature Flags')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Feature Flag Control Panel</h4>
            <p class="text-muted small mb-0">Aktifkan atau nonaktifkan fitur aplikasi secara real-time tanpa perlu deployment ulang.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:var(--savra-gradient); color:#fff; font-size:0.75rem;">
            <i class="bi bi-toggles me-1"></i> {{ count(array_filter($states, fn($v) => $v === '1')) }}/{{ count($features) }} Aktif
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Feature Cards Grid -->
    <div class="row g-3 mb-4">
        @foreach($features as $key => $info)
            @php $isOn = $states[$key] === '1'; @endphp
            <div class="col-12 col-md-6">
                <div class="savra-card p-4 h-100 d-flex flex-column justify-content-between" 
                     style="{{ $isOn ? 'border-left: 4px solid var(--savra-teal);' : 'border-left: 4px solid #dee2e6;' }}">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 42px; height: 42px; background: {{ $isOn ? 'rgba(32,184,168,0.12)' : 'rgba(0,0,0,0.05)' }};">
                            @php
                                $icons = [
                                    'ai_enabled' => 'bi-stars',
                                    'allow_user_registration' => 'bi-person-plus',
                                    'export_enabled' => 'bi-file-earmark-spreadsheet',
                                    'simulator_enabled' => 'bi-calculator',
                                    'forecast_enabled' => 'bi-graph-up-arrow',
                                ];
                            @endphp
                            <i class="bi {{ $icons[$key] ?? 'bi-gear' }} {{ $isOn ? 'text-teal' : 'text-muted' }}" style="font-size: 1.2rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $info['name'] }}</h6>
                            <p class="text-muted small mb-0">{{ $info['desc'] }}</p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="badge rounded-pill px-2 py-1 {{ $isOn ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.7rem;">
                                {{ $isOn ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between border-top pt-3">
                        <div class="font-monospace text-muted" style="font-size: 0.72rem;">
                            Key: <strong>{{ $key }}</strong>
                        </div>
                        <form action="{{ route('developer.features.toggle', $key) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-sm {{ $isOn ? 'btn-danger' : 'btn-savra-teal' }}"
                                    onclick="return confirm('{{ $isOn ? 'Nonaktifkan' : 'Aktifkan' }} fitur \'{{ $info['name'] }}\'?')">
                                <i class="bi {{ $isOn ? 'bi-toggle-on' : 'bi-toggle-off' }} me-1"></i>
                                {{ $isOn ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Current State Summary Table -->
    <div class="savra-card p-4">
        <h6 class="fw-bold mb-3">
            <i class="bi bi-table me-2 text-teal"></i>Ringkasan Status Feature Flags
        </h6>
        <div class="table-responsive">
            <table class="table savra-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Feature Key</th>
                        <th>Nama Fitur</th>
                        <th>Status Tersimpan</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($features as $key => $info)
                        @php $isOn = $states[$key] === '1'; @endphp
                        <tr>
                            <td class="font-monospace fw-bold text-muted small">{{ $key }}</td>
                            <td class="fw-semibold">{{ $info['name'] }}</td>
                            <td>
                                @if($isOn)
                                    <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 rounded-pill px-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>ENABLED
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                        <i class="bi bi-x-circle-fill me-1"></i>DISABLED
                                    </span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ Str::limit($info['desc'], 60) }}</td>
                            <td class="text-center">
                                <form action="{{ route('developer.features.toggle', $key) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $isOn ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                            onclick="return confirm('Ubah status fitur \'{{ $key }}\'?')">
                                        <i class="bi {{ $isOn ? 'bi-pause-circle' : 'bi-play-circle' }} me-1"></i>
                                        {{ $isOn ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="alert alert-warning border-0 rounded-3 mt-4 mb-0" style="background: rgba(255,193,7,0.1);">
            <i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>
            <strong>Perhatian:</strong> Menonaktifkan fitur ini berdampak langsung pada pengalaman pengguna. 
            Pastikan untuk menginformasikan pengguna terlebih dahulu sebelum menonaktifkan fitur produksi.
        </div>
    </div>

</div>
@endsection
