<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Golongan</title>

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
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .header-warm {
            background: linear-gradient(135deg, #c05621, #f4a261);
            color: #fff;
            border-radius: 18px 18px 0 0;
        }
        .btn-save {
            background: linear-gradient(135deg, #c05621, #f4a261);
            color: #fff;
            border-radius: 30px;
            padding: 8px 22px;
            border: none;
        }
        .btn-back {
            background: #fff;
            border: 1px solid #f4a261;
            color: #c05621;
            border-radius: 30px;
            padding: 8px 22px;
            text-decoration: none;
        }
        label {
            font-weight: 500;
            color: #7a3e00;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card">
                <div class="header-warm p-4">
                    <h5 class="mb-0">➕ Tambah Data Golongan</h5>
                </div>

                <div class="p-4">
                    <a href="/golongan" class="btn-back mb-3 d-inline-block">
                        ← Kembali
                    </a>

                    <form action="/golongan/storetambah" method="GET">
                        {{ csrf_field() }}

                        <div class="mb-3">
                            <label>Nama Golongan</label>
                            <input type="text" name="golongan_nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Gaji Pokok</label>
                            <input type="number" name="gaji_pokok" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Tunjangan Keluarga</label>
                            <input type="number" name="tunjangan_keluarga" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Tunjangan Transport</label>
                            <input type="number" name="tunjangan_transport" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Tunjangan Makan</label>
                            <input type="number" name="tunjangan_makan" class="form-control" required>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-save">
                                💾 Simpan Data
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
