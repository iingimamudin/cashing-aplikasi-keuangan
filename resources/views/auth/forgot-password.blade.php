@extends('layout')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-key fs-4"></i>
                    </div>
                    <h5 class="fw-bold">Lupa Password?</h5>
                    <p class="text-muted small mb-0">Masukkan email Anda untuk menerima link reset password.</p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success small mb-3">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger small mb-3">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary fw-bold">Kirim Link Reset</button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="small text-decoration-none text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
