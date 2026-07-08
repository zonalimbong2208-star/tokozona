<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Sistem Informasi Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

            font-family: 'Poppins', sans-serif;

        }

        body {

            background: #f3f4f6;

            min-height: 100vh;

        }

        /* ================= SIDEBAR ================= */

        .sidebar {

            position: fixed;

            top: 0;

            left: 0;

            width: 270px;

            height: 100vh;

            background: #111111;

            color: white;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

            box-shadow: 8px 0 25px rgba(0, 0, 0, .15);

            z-index: 999;

        }

        .logo {

            padding: 35px 30px;

            border-bottom: 1px solid rgba(255, 255, 255, .08);

        }

        .logo h3 {

            font-weight: 700;

            margin: 0;

            font-size: 25px;

        }

        .logo small {

            color: #cfcfcf;

        }

        .menu {

            padding: 30px 15px;

            flex: 1;

        }

        .menu a {

            display: flex;

            align-items: center;

            gap: 14px;

            text-decoration: none;

            color: #d1d5db;

            padding: 15px 18px;

            border-radius: 14px;

            margin-bottom: 12px;

            transition: .3s;

            font-weight: 500;

        }

        .menu a i {

            font-size: 20px;

        }

        .menu a:hover {

            background: #ffffff18;

            color: white;

            transform: translateX(5px);

        }

        .menu a.active {

            background: white;

            color: black;

            font-weight: 600;

        }

        /* ================= CONTENT ================= */

        .content {

            margin-left: 270px;

            min-height: 100vh;

        }

        .topbar {

            background: white;

            height: 80px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 0 35px;

            box-shadow: 0 5px 18px rgba(0, 0, 0, .05);

        }

        .page-title {

            font-size: 28px;

            font-weight: 700;

            color: #111;

        }

        .content-body {

            padding: 35px;

        }

        /* ================= CARD ================= */

        .card {

            border: none;

            border-radius: 20px;

            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);

        }

        /* ================= TABLE ================= */

        .table {

            border-radius: 15px;

            overflow: hidden;

        }

        .table thead {

            background: #111;

            color: white;

        }

        .table td,
        .table th {

            vertical-align: middle;

        }

        /* ================= BUTTON ================= */

        .btn {

            border-radius: 12px;

            font-weight: 600;

        }

        .btn-primary {

            background: #111;

            border: none;

        }

        .btn-primary:hover {

            background: #2e2e2e;

        }

        .btn-success {

            background: #111;

            border: none;

        }

        .btn-success:hover {

            background: #2e2e2e;

        }

        .btn-danger {

            border: none;

        }

        .btn-warning {

            border: none;

        }

        /* ================= PROFILE ================= */

        .profile {

            padding: 25px;

            border-top: 1px solid rgba(255,255,255,.08);

        }

        .profile-box {

            display: flex;

            align-items: center;

            gap: 15px;

            margin-bottom: 20px;

        }

        .avatar {

            width: 55px;

            height: 55px;

            border-radius: 50%;

            background: white;

            color: black;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 22px;

            font-weight: bold;

        }

        .profile-name {

            font-weight: 600;

        }

        .profile-role {

            font-size: 13px;

            color: #cfcfcf;

        }

        .logout-btn {

            width: 100%;

            border-radius: 12px;

        }

        footer {

            text-align: center;

            color: #888;

            padding: 25px;

            font-size: 14px;

        }

        @media(max-width:992px){

            .sidebar{

                width:100%;

                height:auto;

                position:relative;

            }

            .content{

                margin-left:0;

            }

            .topbar{

                padding:20px;

            }

            .content-body{

                padding:20px;

            }

        }

    </style>

</head>
<body>

<div class="sidebar">

    <div>

        <!-- Logo -->

        <div class="logo">

            <h3>Perpustakaan</h3>

            <small>Digital Library System</small>

        </div>

        <!-- Menu -->

        @auth

        <div class="menu">

            <a href="{{ url('/dashboard') }}"
               class="{{ request()->is('dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-fill"></i>

                <span>Dashboard</span>

            </a>

            <a href="{{ url('/buku') }}"
               class="{{ request()->is('buku*') ? 'active' : '' }}">

                <i class="bi bi-book-fill"></i>

                <span>Data Buku</span>

            </a>


            <a href="{{ url('/peminjaman') }}"
               class="{{ request()->is('peminjaman*') ? 'active' : '' }}">

                <i class="bi bi-arrow-repeat"></i>

                <span>Peminjaman</span>

            </a>

        </div>

        @endauth

    </div>

    <!-- Profil -->

    @auth

    <div class="profile">

        <div class="profile-box">

            <div class="avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <div class="profile-name">

                    {{ Auth::user()->name }}

                </div>

                <div class="profile-role">

                    {{ ucfirst(Auth::user()->role) }}

                </div>

            </div>

        </div>

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button class="btn btn-danger logout-btn">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

    @else

    <div class="profile text-center">

        <a href="{{ route('login') }}"
           class="btn btn-light w-100">

            <i class="bi bi-box-arrow-in-right"></i>

            Login

        </a>

    </div>

    @endauth

</div>

<!-- ================= CONTENT ================= -->

<div class="content">

    <div class="topbar">

        <div>

            <div class="page-title">

                @yield('title','Dashboard')

            </div>

            <small class="text-muted">

                Sistem Informasi Perpustakaan Laravel 12

            </small>

        </div>

        @auth

        <div class="d-flex align-items-center gap-3">

            <span class="text-secondary">

                <i class="bi bi-person-circle"></i>

                {{ Auth::user()->name }}

            </span>

        </div>

        @endauth

    </div>

    <div class="content-body">

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        @yield('content')
            </div>

    <footer>

        <div class="container-fluid">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

                <div>

                    © {{ date('Y') }}

                    <strong>Sistem Informasi Perpustakaan Digital</strong>

                </div>

                <div class="mt-2 mt-md-0">

                    Laravel 12 • Universitas Methodist Indonesia

                </div>

            </div>

        </div>

    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>