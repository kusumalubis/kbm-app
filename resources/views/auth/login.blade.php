<!DOCTYPE html>
<html lang="id" class="light-style customizer-hide" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Login - KBM Sarsel</title>

    <!-- Favicon & Touch Icon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico?v=2') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon/favicon-32x32.png?v=2') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicon/favicon-16x16.png?v=2') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicon/apple-touch-icon.png?v=2') }}" />

    <!-- Fonts & Boxicons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS Sneat -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme-teal.css?v=2.3') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    <style>
        body {
            min-height: 100vh;
            background-color: #f4f7f6;
            background-image:
                radial-gradient(at 15% 15%, rgba(13, 148, 136, 0.13) 0px, transparent 50%),
                radial-gradient(at 85% 20%, rgba(217, 119, 6, 0.09) 0px, transparent 45%),
                radial-gradient(at 75% 85%, rgba(13, 148, 136, 0.10) 0px, transparent 50%),
                linear-gradient(135deg, #f0fdfa 0%, #f8fafc 55%, #fffbeb 100%);
            background-attachment: fixed;
        }

        .authentication-inner .card {
            border: 1px solid rgba(13, 148, 136, 0.14);
            border-radius: 1rem;
            box-shadow: 0 14px 36px rgba(13, 148, 136, 0.09), 0 4px 12px rgba(15, 23, 42, 0.04);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <!-- Logo & Judul Brand -->
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center p-2 mb-2 rounded-3" style="background: rgba(13, 148, 136, 0.05); border: 1px solid rgba(13, 148, 136, 0.15);">
                                <img src="{{ asset('assets/img/logo-kbm.png?v=2') }}" alt="Logo KBM Sarakan Selatan" style="width: 82px; height: 82px; object-fit: contain;">
                            </div>
                            <h4 class="fw-bolder mb-1" style="letter-spacing: -0.3px;">
                                <span style="color: #d97706;">KBM</span> <span style="color: #0d9488;">Sarakan Selatan</span>
                            </h4>
                            <p class="text-muted small mb-0">Sistem Presensi & Manajemen Belajar Generus</p>
                        </div>

                        <div class="text-center mb-3">
                            <h5 class="fw-bold mb-1 text-dark">Selamat Datang! 👋</h5>
                            <p class="text-muted small">Silakan masuk menggunakan akun Anda</p>
                        </div>

                        <!-- Notifikasi Flash -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Form Login -->
                        <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Username</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan username Anda" autofocus required />
                            </div>

                            <div class="mb-3 form-password-toggle">
                                <label class="form-label" for="password">Kata Sandi</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" placeholder="············" required />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" />
                                    <label class="form-check-label" for="remember"> Ingat Saya </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
