@extends('layouts.app')

@section('title', 'System Configuration — Developer SAVRA')
@section('page_title', 'Konfigurasi Sistem Global')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Pengaturan Parameter Sistem Global (system_settings)</h5>
        <p class="text-muted small mb-0">Ubah variabel operasional dan parameter teknis yang tersimpan terpusat di tabel sistem.</p>
    </div>

    <div class="savra-card p-4">
        <form action="{{ route('developer.config.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="table-responsive mb-4">
                <table class="table savra-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 260px;">Key Konfigurasi</th>
                            <th>Nilai (Value)</th>
                            <th>Keterangan / Fungsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($settings as $st)
                            <tr>
                                <td class="font-monospace fw-bold text-dark">{{ $st->key }}</td>
                                <td>
                                    <input type="text" name="settings[{{ $st->key }}]" class="form-control form-control-sm font-monospace" value="{{ $st->value }}">
                                </td>
                                <td class="text-muted small">{{ $st->description ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-savra-teal">
                    <i class="bi bi-save me-1"></i> Simpan Seluruh Konfigurasi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
