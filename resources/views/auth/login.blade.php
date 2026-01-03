<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Aplikasi Keuangan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary-color: #4f46e5;
                --primary-hover: #4338ca;
            }
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f3f4f6;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                border: none;
                border-radius: 1rem;
                box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            }
            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                padding: 0.6rem 1.2rem;
            }
            .btn-primary:hover {
                background-color: var(--primary-hover);
                border-color: var(--primary-hover);
            }
            .form-control:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card p-4">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                    <i class="bi bi-bank2 fs-2"></i>
                                </div>
                                <h4 class="fw-bold">Selamat Datang</h4>
                                <p class="text-muted small">Silakan masuk untuk melanjutkan</p>
                            </div>

                            @if(session('status'))
                                <div class="alert alert-success small">{{ session('status') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger small">{{ $errors->first() }}</div>
                            @endif

                            <form id="loginForm" method="POST" action="{{ url('/login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label small text-muted fw-bold">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label for="password" class="form-label small text-muted fw-bold">Password</label>
                                        <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">Lupa Password?</a>
                                    </div>
                                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                                </div>
                                <div class="mb-4 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                                </div>
                                <div class="d-grid gap-2">
                                    <button id="submitBtn" type="submit" class="btn btn-primary fw-bold">Masuk</button>
                                    <a href="{{ route('register') }}" class="btn btn-light text-muted fw-bold">Daftar Akun</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="text-center mt-4 text-muted small">
                        &copy; {{ date('Y') }} CASHing. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
        <script>
            (function(){
                const form = document.getElementById('loginForm');
                const btn = document.getElementById('submitBtn');
                form.addEventListener('submit', function(){
                    btn.disabled = true;
                    btn.innerText = 'Sedang memproses...';
                });
            })();
        </script>
    </body>
</html>
