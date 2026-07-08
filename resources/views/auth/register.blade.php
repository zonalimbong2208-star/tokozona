<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Anggota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{

            background:#f4f4f4;

            display:flex;

            justify-content:center;

            align-items:center;

            min-height:100vh;

            padding:30px;

        }

        .register-box{

            width:100%;

            max-width:1000px;

            background:#fff;

            border-radius:25px;

            overflow:hidden;

            box-shadow:0 20px 60px rgba(0,0,0,.18);

        }

        .left-side{

            background:#000;

            color:white;

            padding:60px 45px;

            height:100%;

            display:flex;

            flex-direction:column;

            justify-content:center;

        }

        .left-side h1{

            font-size:42px;

            font-weight:800;

            margin-bottom:20px;

        }

        .left-side p{

            color:#d6d6d6;

            line-height:1.9;

        }

        .icon-circle{

            width:120px;

            height:120px;

            background:white;

            color:black;

            border-radius:50%;

            display:flex;

            justify-content:center;

            align-items:center;

            font-size:55px;

            margin-bottom:35px;

        }

        .feature{

            margin-top:35px;

        }

        .feature div{

            margin-bottom:18px;

            font-size:16px;

        }

        .right-side{

            padding:50px;

            background:white;

        }

        .right-side h2{

            font-weight:700;

            margin-bottom:8px;

        }

        .right-side p{

            color:#777;

            margin-bottom:35px;

        }

        .form-label{

            font-weight:600;

        }

        .form-control{

            height:52px;

            border-radius:12px;

            border:2px solid #ddd;

        }

        .form-control:focus{

            border-color:black;

            box-shadow:none;

        }

        .btn-register{

            height:55px;

            border-radius:12px;

            background:black;

            color:white;

            font-weight:600;

            transition:.3s;

        }

        .btn-register:hover{

            background:#333;

            color:white;

        }

        .login-link{

            text-align:center;

            margin-top:25px;

        }

        .login-link a{

            color:black;

            font-weight:700;

            text-decoration:none;

        }

        .login-link a:hover{

            text-decoration:underline;

        }

        @media(max-width:991px){

            .left-side{

                padding:40px;

            }

            .right-side{

                padding:35px;

            }

        }

    </style>

</head>

<body>

<div class="register-box">

<div class="row g-0">

<div class="col-lg-5">

<div class="left-side">

<h1>

Selamat Datang

</h1>

<p>

Bergabunglah dengan Sistem Informasi Perpustakaan untuk menikmati kemudahan dalam mencari buku, melakukan peminjaman, dan mengelola akun anggota.

</p>

<div class="feature">

<div>✔ Akses Katalog Buku</div>

<div>✔ Peminjaman Online</div>

<div>✔ Riwayat Peminjaman</div>

<div>✔ Cepat dan Aman</div>

</div>

</div>

</div>

<div class="col-lg-7">

<div class="right-side">

<h2>

Daftar Anggota

</h2>

<p>

Silakan lengkapi data berikut.

</p>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('register') }}" method="POST">

@csrf
<div class="mb-3">

    <label class="form-label">

        Nama Lengkap

    </label>

    <input
        type="text"
        name="name"
        value="{{ old('name') }}"
        class="form-control"
        placeholder="Masukkan nama lengkap">

</div>

<div class="mb-3">

    <label class="form-label">

        Email

    </label>

    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        class="form-control"
        placeholder="Masukkan email">

</div>

<div class="mb-3">

    <label class="form-label">

        Password

    </label>

    <input
        type="password"
        name="password"
        class="form-control"
        placeholder="Masukkan password">

</div>

<div class="mb-4">

    <label class="form-label">

        Konfirmasi Password

    </label>

    <input
        type="password"
        name="password_confirmation"
        class="form-control"
        placeholder="Ulangi password">

</div>

<button
    type="submit"
    class="btn btn-register w-100">

    Daftar Sekarang

</button>

</form>

<div class="login-link">

    Sudah memiliki akun?

    <a href="{{ route('login') }}">

        Login di sini

    </a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>