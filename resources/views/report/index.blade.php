@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Laporan & Statistik</h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-9 text-end">
                    <a href="{{ route('export.excel') }}?tahun={{ $tahun }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                    <a href="{{ route('export.pdf') }}?tahun={{ $tahun }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-1"></i> Export PDF
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-line me-2"></i>Surat per Bulan ({{ $tahun }})
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-2"></i>Surat per Klasifikasi ({{ $tahun }})
                </div>
                <div class="card-body">
                    <canvas id="klasifikasiChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-2"></i>Data per Bulan
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Jumlah Surat</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalMonthly = array_sum(array_column($monthlyReport, 'jumlah')) @endphp
                            @foreach($monthlyReport as $report)
                            <tr>
                                <td>{{ $report['bulan'] }}</td>
                                <td>{{ $report['jumlah'] }}</td>
                                <td>
                                    @if($totalMonthly > 0)
                                    {{ round(($report['jumlah'] / $totalMonthly) * 100, 1) }}%
                                    @else
                                    0%
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <th>TOTAL</th>
                                <th>{{ $totalMonthly }}</th>
                                <th>100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-2"></i>Data per Klasifikasi
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Klasifikasi</th>
                                <th>Kode</th>
                                <th>Jumlah Surat</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalKlasifikasi = array_sum(array_column($klasifikasiReport, 'jumlah')) @endphp
                            @foreach($klasifikasiReport as $report)
                            <tr>
                                <td>{{ $report['nama'] }}</td>
                                <td>{{ $report['kode'] }}</td>
                                <td>{{ $report['jumlah'] }}</td>
                                <td>
                                    @if($totalKlasifikasi > 0)
                                    {{ round(($report['jumlah'] / $totalKlasifikasi) * 100, 1) }}%
                                    @else
                                    0%
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <th colspan="2">TOTAL</th>
                                <th>{{ $totalKlasifikasi }}</th>
                                <th>100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: @json(array_column($monthlyReport, 'bulan_singkat')),
                datasets: [{
                    label: 'Jumlah Surat',
                    data: @json(array_column($monthlyReport, 'jumlah')),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
        
        // Klasifikasi Chart
        const klasifikasiCtx = document.getElementById('klasifikasiChart').getContext('2d');
        new Chart(klasifikasiCtx, {
            type: 'doughnut',
            data: {
                labels: @json(array_column($klasifikasiReport, 'nama')),
                datasets: [{
                    data: @json(array_column($klasifikasiReport, 'jumlah')),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    });
</script>
@endpush
@endsection