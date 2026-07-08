<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login TokoKita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#ecfdf5,#d1fae5,#f0fdf4);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI',sans-serif;
        }

        .login-card{
            width:100%;
            max-width:450px;
            border:none;
            border-radius:24px;
            overflow:hidden;
            box-shadow:0 20px 45px rgba(0,0,0,.08);
        }

        .header{
            background:linear-gradient(135deg,#16a34a,#15803d);
            color:white;
            padding:30px;
            text-align:center;
        }

        .btn-login{
            background:#16a34a;
            color:white;
            font-weight:700;
        }
    </style>
</head>

<body>

<div class="card login-card">

    <div class="header">
        <h2>🛒 Login TokoKita</h2>
        <p class="mb-0">Sistem Produk Laravel 12</p>
    </div>

    <div class="card-body p-4">

        <form action="/login-produk" method="POST">

            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                    name="email"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                    name="password"
                    class="form-control">
            </div>

            <button class="btn btn-login w-100">
                Login Produk
            </button>

        </form>

    </div>

</div>

</body>
</html>