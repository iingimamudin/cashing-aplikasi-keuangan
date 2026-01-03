@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-danger mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Kas Keluar</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('kas-keluar.update', $data->id) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-lg bg-light border-0" value="{{ $data->tanggal }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase fw-bold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control form-control-lg bg-light border-0" placeholder="Keterangan" value="{{ $data->keterangan }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase fw-bold">Jumlah (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light fw-bold text-muted">Rp</span>
                            <input type="number" name="jumlah" class="form-control form-control-lg bg-light border-0" placeholder="Jumlah" value="{{ $data->jumlah }}" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-danger btn-lg rounded-3">Update Data</button>
                        <a href="{{ route('kas-keluar.index') }}" class="btn btn-light btn-lg rounded-3 text-muted">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
