@extends('layouts.app')

@section('title', 'API Management — Developer SAVRA')
@section('page_title', 'API & Route Management')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Daftar Endpoint & Routing Aplikasi</h5>
        <p class="text-muted small mb-0">Total {{ count($routes) }} route internal terdaftar dengan proteksi middleware berbasis role.</p>
    </div>

    <div class="savra-card p-4">
        <div class="table-responsive">
            <table class="table savra-table align-middle">
                <thead>
                    <tr>
                        <th>Metode</th>
                        <th>URI Endpoint</th>
                        <th>Nama Route</th>
                        <th>Controller Action</th>
                        <th>Middleware</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $r)
                        <tr>
                            <td>
                                @if(str_contains($r['method'], 'POST'))
                                    <span class="badge bg-primary rounded-pill">POST</span>
                                @elseif(str_contains($r['method'], 'PUT'))
                                    <span class="badge bg-warning text-dark rounded-pill">PUT</span>
                                @elseif(str_contains($r['method'], 'DELETE'))
                                    <span class="badge bg-danger rounded-pill">DELETE</span>
                                @else
                                    <span class="badge bg-success rounded-pill">GET</span>
                                @endif
                            </td>
                            <td class="font-monospace fw-semibold">/{{ $r['uri'] }}</td>
                            <td class="text-muted small font-monospace">{{ $r['name'] ?: '-' }}</td>
                            <td class="small text-muted text-truncate" style="max-width: 250px;">{{ class_basename($r['action']) }}</td>
                            <td class="small text-muted">{{ Str::limit($r['middleware'], 40) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
