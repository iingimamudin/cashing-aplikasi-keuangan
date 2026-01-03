@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Dashboard</h4>
        <p class="text-muted mb-0">Ringkasan keuangan Anda hari ini.</p>
    </div>
    <div class="text-end">
        <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm">{{ now()->timezone('Asia/Jakarta')->format('d M Y') }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success me-3">
                        <i class="bi bi-arrow-down-circle fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Pemasukan</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($masuk) }}</h4>
                    </div>
                </div>
                <a href="{{ route('kas-masuk.index') }}" class="btn btn-sm btn-outline-success w-100 rounded-3">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger me-3">
                        <i class="bi bi-arrow-up-circle fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Pengeluaran</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($keluar) }}</h4>
                    </div>
                </div>
                <a href="{{ route('kas-keluar.index') }}" class="btn btn-sm btn-outline-danger w-100 rounded-3">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden bg-primary text-white rounded-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-white bg-opacity-25 p-3 rounded-3 text-white me-3">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-white-50 mb-1">Saldo Akhir</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($saldo) }}</h4>
                    </div>
                </div>
                <div class="mt-4 pt-2 border-top border-white border-opacity-25">
                    <small class="text-white-50">Update terakhir: {{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4">Statistik Pemasukan vs Pengeluaran</h5>
                <div style="height: 350px;">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('financeChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    label: 'Total (Rp)',
                    data: [{{ $masuk }}, {{ $keluar }}],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.7)', // Success color
                        'rgba(220, 53, 69, 0.7)'  // Danger color
                    ],
                    borderColor: [
                        '#198754',
                        '#dc3545'
                    ],
                    borderWidth: 0,
                    borderRadius: 8,
                    barPercentage: 0.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6',
                            borderDash: [5, 5]
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
 