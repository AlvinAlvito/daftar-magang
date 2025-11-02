<!DOCTYPE html> <!-- Created by CodingLab |www.youtube.com/c/CodingLabYT-->
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8"> <!--<title> Login and Registration Form in HTML & CSS | CodingLab </title>-->
    <link rel="stylesheet" href="/css/style.css"> <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="container"> <input type="checkbox" id="flip">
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

                <!-- ========= LOGIN ========= -->
                <div class="login-form">
                    <div class="title">Masuk</div>

                    <form method="POST" action="/">
                        @csrf
                        <div class="input-boxes">

                            <!-- error login dari server -->
                            @if ($errors->has('login'))
                                <div class="alert"
                                    style="background:#ffe5e5;color:#b91c1c;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <span style="margin-left:8px;">{{ $errors->first('login') }}</span>
                                </div>
                            @endif

                            <div class="input-box">
                                 <i class="fas fa-envelope"></i>
                                <input type="text" name="username" placeholder="Email" required>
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

                <!-- ========= “SIGNUP” DIGANTI PANDUAN ========= -->
                <div class="signup-form">
                    <div class="title">Daftar</div>
                    <form action="#">
                        <div class="input-boxes">
                            <div class="input-box">
                                <i class="fas fa-user"></i>
                                <input type="text" placeholder="Enter your name" required>
                            </div>
                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="text" placeholder="Enter your email" required>
                            </div>
                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" placeholder="Enter your password" required>
                            </div>
                            <div class="button input-box">
                                <input type="submit" value="Sumbit">
                            </div>
                            <div class="text sign-up-text">Sudah Punya Akun? <label for="flip">Masuk Sekarang!</label></div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</body>

</html>
