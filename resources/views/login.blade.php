<!DOCTYPE html> <!-- Created by CodingLab |www.youtube.com/c/CodingLabYT-->
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/css/style.css">
    <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

@php
    // Auto flip ke "Daftar" kalau ada error dari register
    $flip = $errors->has('name') || $errors->has('email') || $errors->has('password') ? 'checked' : '';
@endphp

<body>
    <div class="container">
        <input type="checkbox" id="flip" {{ $flip }}>
        <div class="cover">
            <div class="front">
                <img src="https://imigrasitanjungbalai.org/V1/assets/img/hero-bg.jpg" alt="">
                <div class="text">
                    <span class="text-1">
                        Layanan BPSDM Provinsi Sumatera Utara
                    </span>
                </div>
            </div>

            <div class="back">
                <img class="backImg" src="https://imigrasitanjungbalai.org/V1/assets/img/hero-bg.jpg" alt="">
                <div class="text">
                    <span class="text-1">
                        Melayani dengan Integritas<br>Transparansi dan Inovasi
                    </span>
                    <span class="text-2">
                        Bersama BPSDM Provinsi Sumatera Utara
                    </span>
                </div>
            </div>
        </div>

        <div class="forms">
            <div class="form-content">

                {{-- ========= LOGIN ========= --}}
                <div class="login-form">
                    <div class="title">Masuk</div>

                    <form method="POST" action="{{ route('login.proses') }}">
                        @csrf
                        <div class="input-boxes">

                            {{-- error login dari server (email/pw salah) --}}
                            @if ($errors->has('login'))
                                <div class="alert"
                                    style="background:#ffe5e5;color:#b91c1c;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <span style="margin-left:8px;">{{ $errors->first('login') }}</span>
                                </div>
                            @endif

                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="text" name="username" placeholder="Email" value="{{ old('username') }}"
                                    required>
                            </div>

                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Password" required>
                            </div>

                            <div class="button input-box">
                                <input type="submit" value="Masuk">
                            </div>

                            <div class="text sign-up-text">
                                Belum Punya Akun? <label for="flip">Daftar Sekarang</label>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- ========= REGISTER ========= --}}
                <div class="signup-form">
                    <div class="title">Daftar</div>

                    <form method="POST" action="{{ route('register.proses') }}">
                        @csrf
                        <div class="input-boxes">

                            <div class="input-box">
                                <i class="fas fa-user"></i>
                                <input type="text" name="name" placeholder="Nama lengkap"
                                    value="{{ old('name') }}" required>
                            </div>
                            @error('name')
                                <div class="alert" style="color:#b91c1c;margin:-6px 0 8px 28px;font-size:13px;">
                                    <i class="fas fa-info-circle"></i> {{ $message }}
                                </div>
                            @enderror

                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="Email aktif"
                                    value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                                <div class="alert" style="color:#b91c1c;margin:-6px 0 8px 28px;font-size:13px;">
                                    <i class="fas fa-info-circle"></i> {{ $message }}
                                </div>
                            @enderror

                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password"
                                    placeholder="Password (min. 6 karakter)" required>
                            </div>
                            @error('password')
                                <div class="alert" style="color:#b91c1c;margin:-6px 0 8px 28px;font-size:13px;">
                                    <i class="fas fa-info-circle"></i> {{ $message }}
                                </div>
                            @enderror

                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Ulangi password" required>
                            </div>

                            <div class="button input-box">
                                <input type="submit" value="Daftar" onclick="return validatePasswordMatch()">
                            </div>

                            <div class="text sign-up-text">
                                Sudah Punya Akun? <label for="flip">Masuk Sekarang!</label>
                            </div>
                        </div>
                    </form>
                </div>

                <script>
                    function validatePasswordMatch() {
                        const pw = document.getElementById('password').value;
                        const pw2 = document.getElementById('password_confirmation').value;
                        if (pw !== pw2) {
                            alert('Password dan Ulangi Password tidak sama!');
                            return false;
                        }
                        return true;
                    }
                </script>


            </div>
        </div>

    </div>
    {{-- ========= ALERT BERHASIL REGISTER ========= --}}
    @if (session('registered'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('✅ Akun berhasil dibuat!\n\nSilakan login menggunakan email dan password Anda.');
            });
        </script>
    @endif


</body>

</html>
