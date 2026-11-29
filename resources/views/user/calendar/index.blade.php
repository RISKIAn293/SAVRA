@extends('layouts.app')

@section('title', 'Kalender Keuangan — SAVRA')
@section('page_title', 'Kalender Keuangan')

@section('content')
<div class="container-fluid px-0">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-white mb-1">Kalender Transaksi Finansial</h5>
            <p class="text-white-50 small mb-0">Visualisasi arus kas harian dan jadwal target tabungan bulan {{ $date->translatedFormat('F Y') }}.</p>
        </div>
        <form action="{{ route('user.calendar.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                @for($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- Calendar Card -->
    <div class="savra-card p-4">
        
        <!-- Day Names -->
        <div class="row g-2 text-center text-white-50 fw-bold small pb-2 border-bottom border-white border-opacity-10 mb-2">
            <div class="col">Senin</div>
            <div class="col">Selasa</div>
            <div class="col">Rabu</div>
            <div class="col">Kamis</div>
            <div class="col">Jumat</div>
            <div class="col">Sabtu</div>
            <div class="col">Minggu</div>
        </div>

        <!-- Days Grid -->
        <div class="row g-2">
            
            <!-- Empty offset columns before day 1 -->
            @for($offset = 1; $offset < $startDayOfWeek; $offset++)
                <div class="col p-2 text-muted opacity-25" style="min-height: 95px; background: rgba(0,0,0,0.01); border-radius: 12px;"></div>
            @endfor

            <!-- Days 1 to daysInMonth -->
            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $ev = $eventsByDay[$day] ?? ['income' => 0, 'expense' => 0, 'items' => []];
                    $isToday = ($day == date('j') && $month == date('n') && $year == date('Y'));
                @endphp
                <div class="col p-2 rounded-4 d-flex flex-column justify-content-between" style="min-height: 95px; font-size: 0.8rem; background: {{ $isToday ? 'rgba(32,184,168,0.18)' : 'rgba(13, 23, 38, 0.72)' }}; backdrop-filter: blur(14px); border: 1px solid {{ $isToday ? 'rgba(32,184,168,0.5)' : 'rgba(255,255,255,0.1)' }}; box-shadow: 0 4px 14px rgba(0,0,0,0.4);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold {{ $isToday ? 'text-teal fs-6' : 'text-white' }}">{{ $day }}</span>
                        @if($isToday)
                            <span class="badge bg-teal text-white rounded-pill" style="font-size: 0.6rem;">Hari Ini</span>
                        @endif
                    </div>

                    <div class="mt-1">
                        @if($ev['income'] > 0)
                            <div class="text-teal font-monospace" style="font-size: 0.72rem; line-height: 1.2;">
                                +{{ number_format($ev['income'] / 1000, 0) }}k
                            </div>
                        @endif
                        @if($ev['expense'] > 0)
                            <div class="text-danger font-monospace" style="font-size: 0.72rem; line-height: 1.2;">
                                -{{ number_format($ev['expense'] / 1000, 0) }}k
                            </div>
                        @endif
                        @if(count($ev['items']) > 0)
                            <span class="badge rounded-pill mt-1" style="font-size: 0.65rem; background: rgba(255, 255, 255, 0.08); color: #CBD5E1; border: 1px solid rgba(255, 255, 255, 0.15);">
                                {{ count($ev['items']) }} tx
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Break row after Sunday (day 7 of week) -->
                @if(($offset + $day - 1) % 7 == 0 && $day < $daysInMonth)
                    </div><div class="row g-2 mt-2">
                @endif
            @endfor

        </div>

    </div>

</div>
@endsection
