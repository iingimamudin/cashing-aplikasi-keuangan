@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0 text-primary"><i class="bi bi-arrow-down-circle me-2"></i>Kas Masuk</h4>
    <a href="{{ route('kas-masuk.create') }}" class="btn btn-primary rounded-3 px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Data
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">Tanggal</th>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">Keterangan</th>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">Jumlah</th>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="px-4 py-3 text-muted">{{ date('d M Y', strtotime($d->tanggal)) }}</td>
                        <td class="px-4 py-3 fw-medium text-dark">{{ $d->keterangan }}</td>
                        <td class="px-4 py-3 text-success fw-bold">Rp {{ number_format($d->jumlah) }}</td>
                        <td class="px-4 py-3 text-end">
                            <a href="{{ route('kas-masuk.edit', $d->id) }}" class="btn btn-sm btn-light text-primary me-1 rounded-2" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST" action="{{ route('kas-masuk.destroy',$d->id) }}" onsubmit="return confirm('Hapus data ini?');" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger rounded-2" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada data kas masuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
