@extends('layouts.master')
@section('content')

<div class="dashboard-ecommerce py-4">
    <div class="container-fluid">
        <h3 class="mb-4">Dashboard Penjualan</h3>

        {{-- ====== CARD STATISTIK ====== --}}
        <div class="row">
            {{-- Total Penjualan --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Penjualan</h6>
                    <h2 class="fw-bold">Rp {{ number_format($totalPendapatan ?? 0) }}</h2>
                    <small class="text-success">↑ 5.8%</small>
                    <canvas id="chartPenjualan" height="60"></canvas>
                </div>
            </div>

            {{-- Total Barang Terjual --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Barang Terjual</h6>
                    <h2 class="fw-bold">{{ $totalBarang ?? 0 }}</h2>
                    <small class="text-success">↑ 3.4%</small>
                    <canvas id="chartBarang" height="60"></canvas>
                </div>
            </div>

            {{-- Total Member --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Member</h6>
                    <h2 class="fw-bold">{{ $totalMember ?? 0 }}</h2>
                    <small class="text-primary">N/A</small>
                    <canvas id="chartMember" height="60"></canvas>
                </div>
            </div>

            {{-- Total Kasir --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Kasir</h6>
                    <h2 class="fw-bold">{{ $totalKasir ?? 0 }}</h2>
                    <small class="text-danger">↓ 2.0%</small>
                    <canvas id="chartKasir" height="60"></canvas>
                </div>
            </div>
        </div>

        {{-- ====== BAGIAN LAIN (opsional) ====== --}}
        <div class="card mt-4 shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan Penjualan Terbaru</h5>
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No Bon</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Member</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualanTerbaru ?? [] as $p)
                            <tr>
                                <td>{{ $p->no_bon }}</td>
                                <td>{{ $p->tgl }}</td>
                                <td>{{ $p->kasir->nama_kasir ?? '-' }}</td>
                                <td>{{ $p->member->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($p->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ====== SCRIPT CHART.JS ====== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Warna lembut untuk background chart
    const bgColor = (color) => ({
        backgroundColor: color + '22',
        borderColor: color,
        borderWidth: 2,
        tension: 0.4,
        fill: true
    });

    const ctx1 = document.getElementById('chartPenjualan');
    new Chart(ctx1, {
        type: 'line',
        data: { 
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [10,20,15,25,20,30,40], ...bgColor('#6f42c1') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx2 = document.getElementById('chartBarang');
    new Chart(ctx2, {
        type: 'line',
        data: { 
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [5,15,10,20,15,25,30], ...bgColor('#dc3545') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx3 = document.getElementById('chartMember');
    new Chart(ctx3, {
        type: 'line',
        data: { 
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [1,2,3,2,3,4,5], ...bgColor('#0dcaf0') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });

    const ctx4 = document.getElementById('chartKasir');
    new Chart(ctx4, {
        type: 'line',
        data: { 
            labels: [1,2,3,4,5,6,7],
            datasets: [{ data: [2,4,3,5,4,6,7], ...bgColor('#ffc107') }]
        },
        options: { plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
    });
</script>
@endsection
