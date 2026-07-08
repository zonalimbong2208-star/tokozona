<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Daftar Buku</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th {
            background: #eeeeee;
        }

        th,
        td {
            padding: 8px;
        }
    </style>

</head>

<body>

    <h2>

        DAFTAR BUKU

    </h2>

    <table>

        <thead>

            <tr>

                <th>No</th>

                <th>Judul</th>

                <th>Pengarang</th>

                <th>Tahun</th>

                <th>Sinopsis</th>

            </tr>

        </thead>

        <tbody>

            @foreach($data as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->judul }}</td>

                <td>{{ $item->pengarang }}</td>

                <td>{{ $item->tahun_terbit }}</td>

                <td>{{ $item->sinopsis }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>