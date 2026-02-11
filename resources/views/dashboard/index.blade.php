@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="fas fa-chart-line me-2"></i>Dashboard</h2>
    
    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Surat</h6>
                            <h2 class="mb-0">{{ $totalSurat }}</h2>
                        </div>
                        <i class="fas fa-envelope fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Surat Tahun Ini</h6>
                            <h2 class="mb-0">{{ $suratTahunIni }}</h2>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Surat Bulan Ini</h6>
                            <h2 class="mb-0">{{ $suratBulanIni }}</h2>
                        </div>
                        <i class="fas fa-chart-bar fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-chart-pie me-2"></i>Surat per Klasifikasi
                </div>
                <div class="card-body">
                    <canvas id="klasifikasiChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-chart-line me-2"></i>Surat per Bulan ({{ date('Y') }})
                </div>
                <div class="card-body">
                    <canvas id="bulananChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Table Surat Terbaru -->
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-history me-2"></i>Surat Terbaru
            </div>
            <a href="{{ route('surat.create') }}" class="btn btn-sm btn-light">
                <i class="fas fa-plus me-1"></i> Buat Surat Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Tanggal</th>
                            <th>Perihal</th>
                            <th>Kepada</th>
                            <th>Klasifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suratTerbaru as $s)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $s->nomor_surat }}</span>
                            </td>
                            <td>{{ $s->tanggal_surat->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->perihal, 30) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->kepada, 20) }}</td>
                            <td>
                                <span class="badge badge-counter" 
                                      data-klasifikasi-id="{{ $s->klasifikasi->id }}"
                                      style="background-color: #36A2EB">
                                    {{ $s->klasifikasi->nama }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('surat.show', $s) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data surat</h5>
                                <a href="{{ route('surat.create') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Buat Surat Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi untuk generate warna berdasarkan ID
    function getColor(id) {
        const colors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
            '#9966FF', '#FF9F40', '#8AC926', '#1982C4'
        ];
        return colors[(id - 1) % colors.length];
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Apply colors to badges
        document.querySelectorAll('.badge-counter').forEach(badge => {
            const klasifikasiId = badge.dataset.klasifikasiId;
            if (klasifikasiId) {
                badge.style.backgroundColor = getColor(parseInt(klasifikasiId));
            }
        });

        // Klasifikasi Chart
        const klasifikasiCtx = document.getElementById('klasifikasiChart').getContext('2d');
        new Chart(klasifikasiCtx, {
            type: 'pie',
            data: {
                labels: @json(array_column($chartKlasifikasiData, 'nama')),
                datasets: [{
                    data: @json(array_column($chartKlasifikasiData, 'jumlah')),
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                        '#9966FF', '#FF9F40', '#8AC926', '#1982C4'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
        
        // Bulanan Chart
        const bulananCtx = document.getElementById('bulananChart').getContext('2d');
        new Chart(bulananCtx, {
            type: 'line',
            data: {
                labels: @json(array_column($chartBulananData, 'bulan')),
                datasets: [{
                    label: 'Jumlah Surat',
                    data: @json(array_column($chartBulananData, 'jumlah')),
                    borderColor: '#36A2EB',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>
@endpush