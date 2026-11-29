@extends('layouts.app')

@section('title', 'Database Monitoring — Developer SAVRA')
@section('page_title', 'MySQL Database Monitoring')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Status Skema & Tabel Database MySQL</h5>
            <p class="text-muted small mb-0">Database: <strong>{{ $dbName }}</strong> | Total Ukuran: <strong>{{ number_format($totalSizeKb / 1024, 2) }} MB</strong> | Total Baris: <strong>{{ $totalRows }}</strong></p>
        </div>
        <a href="{{ route('developer.backup.download_sql') }}" class="btn btn-savra-teal btn-sm">
            <i class="bi bi-download me-1"></i> Dump Database SQL
        </a>
    </div>

    <div class="savra-card p-4">
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Nama Tabel</th>
                        <th>Engine</th>
                        <th>Jumlah Baris</th>
                        <th>Ukuran Data (KB)</th>
                        <th>Ukuran Index (KB)</th>
                        <th class="text-end">Total Ukuran (KB)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tables as $t)
                        <tr>
                            <td class="fw-bold font-monospace text-teal">
                                <i class="bi bi-table me-2 text-muted"></i>{{ $t->name }}
                            </td>
                            <td><span class="badge rounded-pill badge-glass">{{ $t->engine }}</span></td>
                            <td class="font-monospace">{{ number_format($t->rows_count, 0, ',', '.') }}</td>
                            <td class="font-monospace text-muted small">{{ number_format($t->data_kb, 2) }}</td>
                            <td class="font-monospace text-muted small">{{ number_format($t->index_kb, 2) }}</td>
                            <td class="text-end font-monospace fw-bold">{{ number_format($t->size_kb, 2) }} KB</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
