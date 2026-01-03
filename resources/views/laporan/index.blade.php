@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-text me-2"></i>Laporan Keuangan</h4>
    <button onclick="window.print()" class="btn btn-outline-secondary rounded-3"><i class="bi bi-printer me-1"></i> Cetak</button>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <h5 class="text-muted text-uppercase fw-bold small ls-1">Ringkasan Keuangan</h5>
                    <h2 class="fw-bold text-primary">Saldo Saat Ini</h2>
                    <h1 class="display-4 fw-bold text-dark mb-0">Rp {{ number_format($saldo) }}</h1>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-4 rounded-3 bg-success bg-opacity-10 text-center">
                            <p class="text-success fw-bold mb-1">Total Pemasukan</p>
                            <h4 class="mb-0 fw-bold text-success">Rp {{ number_format($masuk) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-3 bg-danger bg-opacity-10 text-center">
                            <p class="text-danger fw-bold mb-1">Total Pengeluaran</p>
                            <h4 class="mb-0 fw-bold text-danger">Rp {{ number_format($keluar) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
