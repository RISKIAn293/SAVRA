@extends('layouts.app')

@section('title', 'Laporan Agregat Sistem — Admin SAVRA')
@section('page_title', 'Laporan Agregat Platform')

@section('content')
<div class="container-fluid px-0">
    
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Statistik & Laporan Agregat Sistem</h5>
        <p class="text-muted small mb-0">Rangkuman pertumbuhan transaksi dan perputaran volume finansial platform tanpa membocorkan data pribadi individu.</p>
    </div>

    <!-- Chart Row -->
    <div class="savra-card p-4 mb-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-line-fill text-teal me-2"></i>Tren Volume Arus Dana Agregat (6 Bulan Terakhir)</h6>
        <div style="height: 280px;">
            <canvas id="adminVolumeChart"></canvas>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- Monthly Volume Breakdown Table -->
        <div class="col-12 col-lg-7">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar3 text-teal me-2"></i>Rincian Volume Bulanan</h6>
                <div class="table-responsive">
                    <table class="table savra-table align-middle">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jumlah Tx</th>
                                <th class="text-end">Total Pemasukan</th>
                                <th class="text-end">Total Pengeluaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyVolume as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['period'] }}</td>
                                    <td><span class="badge rounded-pill badge-glass">{{ $row['transactions'] }} Tx</span></td>
                                    <td class="text-end font-monospace text-teal">Rp {{ number_format($row['income'], 0, ',', '.') }}</td>
                                    <td class="text-end font-monospace text-danger">Rp {{ number_format($row['expense'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Categories Across Platform -->
        <div class="col-12 col-lg-5">
            <div class="savra-card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-tags-fill text-teal me-2"></i>Kategori Paling Sering Digunakan</h6>
                <div class="table-responsive">
                    <table class="table table-sm savra-table align-middle">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Volume Tx</th>
                                <th class="text-end">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topCategories as $cat)
                                <tr>
                                    <td class="fw-semibold">{{ $cat->name }}</td>
                                    <td>
                                        <span class="badge-pill-savra {{ $cat->type === 'income' ? 'badge-income' : 'badge-expense' }}" style="font-size: 0.65rem;">
                                            {{ ucfirst($cat->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $cat->total_tx }}x</td>
                                    <td class="text-end font-monospace small">Rp {{ number_format($cat->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('adminVolumeChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [
                {
                    label: 'Total Pemasukan Agregat',
                    data: {!! json_encode(array_column($monthlyVolume, 'income')) !!},
                    backgroundColor: 'rgba(32, 184, 168, 0.8)',
                    borderRadius: 6
                },
                {
                    label: 'Total Pengeluaran Agregat',
                    data: {!! json_encode(array_column($monthlyVolume, 'expense')) !!},
                    backgroundColor: 'rgba(242, 120, 134, 0.8)',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    ticks: {
                        callback: function(v) {
                            return 'Rp ' + (v >= 1000000 ? (v / 1000000) + 'jt' : v);
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
