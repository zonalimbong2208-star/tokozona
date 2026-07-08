<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#000,#1d1d1d,#4b4b4b,#ffffff);
            background-size:400% 400%;
            animation:bg 12s ease infinite;
        }

        @keyframes bg{
            0%{background-position:0% 50%;}
            50%{background-position:100% 50%;}
            100%{background-position:0% 50%;}
        }

        .login-box{
            width:100%;
            max-width:430px;
            background:#fff;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 25px 50px rgba(0,0,0,.35);
        }

        .login-header{
            background:#000;
            color:#fff;
            text-align:center;
            padding:40px 30px;
        }

        .login-header .logo{
            width:75px;
            height:75px;
            border-radius:50%;
            background:#fff;
            color:#000;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            font-size:35px;
            margin-bottom:18px;
        }

        .login-header h2{
            font-weight:700;
            margin-bottom:8px;
        }

        .login-header p{
            color:#d6d6d6;
            margin:0;
            font-size:15px;
        }

        .login-body{
            padding:35px;
        }

        .form-label{
            font-weight:600;
            color:#111;
            margin-bottom:8px;
        }

        .form-control{
            height:52px;
            border-radius:14px;
            border:2px solid #d9d9d9;
            transition:.3s;
        }

        .form-control:focus{
            border-color:#000;
            box-shadow:none;
        }

        .btn-login{
            height:52px;
            border:none;
            border-radius:14px;
            background:#000;
            color:#fff;
            font-weight:600;
            transition:.3s;
        }

        .btn-login:hover{
            background:#2f2f2f;
            color:#fff;
            transform:translateY(-2px);
        }

        .divider{
            display:flex;
            align-items:center;
            margin:28px 0;
            color:#777;
            font-size:14px;
        }

        .divider::before,
        .divider::after{
            content:"";
            flex:1;
            height:1px;
            background:#d9d9d9;
        }

        .divider span{
            margin:0 15px;
        }

        .btn-register{
            height:50px;
            border-radius:14px;
            border:2px solid #000;
            color:#000;
            font-weight:600;
            transition:.3s;
        }

        .btn-register:hover{
            background:#000;
            color:#fff;
        }

        .alert{
            border-radius:12px;
        }

        @media(max-width:500px){

            .login-box{
                margin:20px;
            }

            .login-body{
                padding:25px;
            }

        }
    </style>

</head>

<body>

<div class="login-box">

    <div class="login-header">

        <div class="logo">
            📚
        </div>

        <h2>Login Perpustakaan</h2>

        <p>Sistem Informasi Perpustakaan Laravel 12</p>

    </div>

    <div class="login-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Masukkan Email">

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan Password">

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button class="btn btn-login w-100">
                Login
            </button>

        </form>

        <div class="divider">
            <span>ATAU</span>
        </div>

        <a href="{{ route('register') }}" class="btn btn-register w-100">
            Daftar Sebagai 
        </a>

    </div>

</div>

</body>

</html>