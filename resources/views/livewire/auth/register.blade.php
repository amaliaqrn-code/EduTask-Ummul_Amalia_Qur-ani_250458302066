<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTask — Register</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @livewireStyles

</head>

<body class="register-page">

<section class="register-container">
    <h2 class="text-center">Daftar Akun Baru</h2>
    <p class="text-center text-light">Buat akun untuk mulai mengelola tugas kamu.</p>

    <form wire:submit.prevent="register">
        <div class="row">
            <div class="col-6">
                <div class="mb-3">
                    <label class="form-label text-light">Nama Lengkap</label>
                    <input type="text"
                           wire:model.defer="name"
                           class="form-control register-input"
                           placeholder="Masukkan Nama">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-light">Email</label>
                    <input type="email"
                           wire:model.defer="email"
                           class="form-control register-input"
                           placeholder="Masukkan Email">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="col-6">
                <div class="mb-3">
                    <label class="form-label text-light">Password</label>
                    <input type="password"
                           wire:model.defer="password"
                           class="form-control register-input"
                           placeholder="Masukkan Password">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-light">Konfirmasi Password</label>
                    <input type="password"
                           wire:model.defer="password_confirmation"
                           class="form-control register-input"
                           placeholder="Ulangi Password">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-register-submit w-100 mt-3">
            Daftar <i class="bi bi-person-plus-fill ms-1"></i>
        </button>

        <p class="text-center mt-4 text-light">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-light"><b>Login</b></a>
        </p>
    </form>
</section>

@livewireScripts
</body>
</html>
