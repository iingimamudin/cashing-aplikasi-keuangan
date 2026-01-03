@extends('layout')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-dark">Buat Akun Baru</h4>
                    <p class="text-muted small">Mulai kelola keuangan Anda dengan mudah.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control bg-light border-0" id="name" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                        <label for="name">Nama Lengkap</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control bg-light border-0" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                        <label for="email">Email Address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control bg-light border-0" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control bg-light border-0" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
                        <label for="password_confirmation">Konfirmasi Password</label>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold">Daftar Akun</button>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-decoration-none text-muted small">Sudah punya akun? <span class="text-primary fw-bold">Masuk</span></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
