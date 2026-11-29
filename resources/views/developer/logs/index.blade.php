@extends('layouts.app')

@section('title', 'Application Logs — Developer SAVRA')
@section('page_title', 'Log Aplikasi Laravel')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Laravel Log Viewer</h5>
            <p class="text-muted small mb-0">File: <code>storage/logs/laravel.log</code> | Ukuran: <strong>{{ $fileSize }} KB</strong></p>
        </div>
        <form action="{{ route('developer.logs.clear') }}" method="POST" onsubmit="return confirm('Bersihkan isi file log aplikasi?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i> Bersihkan Log
            </button>
        </form>
    </div>

    <div class="savra-card p-4">
        @if(count($logEntries) > 0)
            <div class="d-flex flex-column gap-3">
                @foreach($logEntries as $idx => $entry)
                    <div class="p-3 rounded-4 mb-3" style="background: rgba(13, 23, 38, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 14px rgba(0,0,0,0.3);">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <span class="badge {{ $entry['level'] === 'ERROR' ? 'bg-danger' : ($entry['level'] === 'WARNING' ? 'bg-warning text-dark' : 'bg-info text-dark') }} me-2">
                                    {{ $entry['level'] }}
                                </span>
                                <span class="text-muted small font-monospace">{{ $entry['timestamp'] }}</span>
                            </div>
                            <span class="badge rounded-pill badge-glass font-monospace" style="font-size: 0.65rem;">{{ $entry['env'] }}</span>
                        </div>
                        <div class="fw-semibold text-white font-monospace small mb-2 text-break">
                            {{ $entry['message'] }}
                        </div>
                        @if(!empty(trim($entry['stack'])))
                            <button class="btn btn-sm btn-outline-secondary rounded-3 text-white py-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#stack{{ $idx }}" style="font-size: 0.72rem;">
                                Stack Trace &darr;
                            </button>
                            <div class="collapse mt-2" id="stack{{ $idx }}">
                                <pre class="p-3 rounded-4 font-monospace overflow-auto" style="background: rgba(13,23,38,0.95); color: #8CE6C0; border: 1px solid rgba(255,255,255,0.1); max-height: 250px; font-size: 0.78rem;">{{ $entry['stack'] }}</pre>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-check-circle fs-2 text-success mb-2 d-block"></i>
                <h6 class="fw-bold text-white">Log Bersih</h6>
                <p class="small mb-0">Tidak ada catatan error atau pesan log yang terekam saat ini.</p>
            </div>
        @endif
    </div>

</div>
@endsection
