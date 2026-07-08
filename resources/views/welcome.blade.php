<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f5f5f5;
            overflow-x:hidden;
        }

        .left-panel{
            background:#111;
            color:white;
            min-height:100vh;
            display:flex;
            flex-direction:column;
            justify-content:center;
            padding:70px;
        }

        .left-panel h1{
            font-size:60px;
            font-weight:800;
            margin-bottom:25px;
            line-height:1.2;
        }

        .left-panel p{
            color:#d1d5db;
            font-size:18px;
            line-height:1.8;
        }

        .btn-start{

            margin-top:35px;

            background:white;

            color:#111;

            width:220px;

            text-align:center;

            padding:15px;

            border-radius:12px;

            font-weight:700;

            text-decoration:none;

            transition:.3s;

        }

        .btn-start:hover{

            background:#333;

            color:white;

        }

        .right-panel{

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            background:white;

            padding:60px;

        }

        .feature-box{

            width:100%;

            max-width:520px;

        }

        .feature-card{

            background:#fafafa;

            border-radius:18px;

            padding:25px;

            margin-bottom:20px;

            display:flex;

            align-items:center;

            gap:20px;

            transition:.3s;

            border:1px solid #e5e5e5;

        }

        .feature-card:hover{

            transform:translateX(8px);

            box-shadow:0 10px 25px rgba(0,0,0,.08);

        }

        .icon{

            width:70px;

            height:70px;

            background:#111;

            color:white;

            border-radius:15px;

            display:flex;

            align-items:center;

            justify-content:center;

            font-size:32px;

            flex-shrink:0;

        }

        .feature-card h4{

            margin-bottom:8px;

            font-weight:700;

        }

        .feature-card p{

            margin:0;

            color:#666;

        }

        .footer{

            position:fixed;

            bottom:15px;

            left:50%;

            transform:translateX(-50%);

            color:#777;

            font-size:14px;

        }

        @media(max-width:992px){

            .left-panel{

                min-height:auto;

                padding:50px 30px;

                text-align:center;

            }

            .left-panel h1{

                font-size:42px;

            }

            .btn-start{

                margin:auto;

                margin-top:30px;

            }

            .right-panel{

                min-height:auto;

                padding:40px 20px;

            }

            .footer{

                position:relative;

                left:auto;

                transform:none;

                text-align:center;

                margin:20px 0;

            }

        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-6 left-panel">

            <h1>

                Sistem Informasi

                <br>

                Perpustakaan

            </h1>

            <p>

                Kelola data buku, anggota, peminjaman,
                dan pengembalian secara cepat,
                aman, dan efisien dalam satu sistem.

            </p>

            <a
                href="{{ url('/login') }}"
                class="btn-start">

                Masuk ke Sistem →

            </a>

        </div>

        <div class="col-lg-6 right-panel">

            <div class="feature-box">

                <div class="feature-card">

                    <div class="icon">

                        📚

                    </div>

                    <div>

                        <h4>

                            Manajemen Buku

                        </h4>

                        <p>

                            Tambah, edit, hapus, dan kelola seluruh koleksi buku.

                        </p>

                    </div>

                </div>

                <div class="feature-card">

                    <div class="icon">

                        👨‍🎓

                    </div>

                    <div>

                        <h4>

                            Data Anggota

                        </h4>

                        <p>

                            Kelola data anggota perpustakaan dengan mudah.

                        </p>

                    </div>

                </div>

                <div class="feature-card">

                    <div class="icon">

                        🔄

                    </div>

                    <div>

                        <h4>

                            Peminjaman

                        </h4>

                        <p>

                            Proses peminjaman dan pengembalian buku lebih cepat.

                        </p>

                    </div>

                </div>

                <div class="feature-card">

                    <div class="icon">

                        📊

                    </div>

                    <div>

                        <h4>

                            Dashboard

                        </h4>

                        <p>

                            Pantau seluruh aktivitas perpustakaan secara real-time.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="footer">

    © {{ date('Y') }} Sistem Informasi Perpustakaan • Universitas Methodist Indonesia • Laravel 12

</div>

</body>

</html>