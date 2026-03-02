<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Pegawai</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdf2e9, #fae1c8);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .header-warm {
            background: linear-gradient(135deg, #c05621, #f4a261);
            color: #fff;
            border-radius: 18px 18px 0 0;
        }

        .btn-add {
            background: #fff;
            color: #c05621;
            border-radius: 30px;
            padding: 6px 18px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: #f4a261;
            color: #fff;
            transform: translateY(-2px);
        }

        .table thead {
            background-color: #fff3e0;
            color: #7a3e00;
        }

        .table tbody tr {
            transition: 0.25s;
        }

        .table tbody tr:hover {
            background-color: #fff0dc;
            transform: scale(1.01);
        }

        .btn-edit {
            background: #f4a261;
            color: #fff;
            border-radius: 20px;
            padding: 4px 14px;
        }

        .btn-delete {
            background: #e76f51;
            color: #fff;
            border-radius: 20px;
            padding: 4px 14px;
        }

        .badge-id {
            background: #fff;
            color: #c05621;
            border: 1px solid #f4a261;
            border-radius: 20px;
            padding: 6px 14px;
            font-weight: 500;
        }
    </style>
</head>

<nav class="navbar navbar-expand-lg navbar-glass shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">💼 Sistem Penggajian</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/pegawai">Pegawai</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/golongan">Golongan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/lembur">Lembur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/gaji">Gaji</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<body>

    <div class="container py-5">
        <div class="glass-card">
            <div class="header-warm p-4 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">👨‍💼 Data Pegawai</h4>
                <a href="/pegawai/tambah" class="btn btn-add">+ Tambah Pegawai Baru</a>
            </div>

            <div class="p-4">
                <table class="table align-middle text-center mb-0">
                    <thead>
                        <tr>
                            <th>ID Pegawai</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Umur</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pegawai as $p)
                            <tr>
                                <td>
                                    <span class="badge-id">
                                        #{{ $p->pegawai_id }}
                                    </span>
                                </td>
                                <td>{{ $p->pegawai_nama }}</td>
                                <td>{{ $p->pegawai_jabatan }}</td>
                                <td>{{ $p->pegawai_umur }} th</td>
                                <td>{{ $p->pegawai_alamat }}</td>
                                <td>
                                    <a href="/pegawai/edit/{{ $p->pegawai_id }}" class="btn btn-edit btn-sm">
                                        Edit
                                    </a>


                                    <a href="/pegawai/delete/{{ $p->pegawai_id }}" class="btn btn-delete btn-sm"
                                        onclick="return confirm('Yakin mau dihapus?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (count($pegawai) == 0)
                    <div class="text-center text-muted py-4">
                        🌿 Data pegawai masih kosong
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>

</html>
