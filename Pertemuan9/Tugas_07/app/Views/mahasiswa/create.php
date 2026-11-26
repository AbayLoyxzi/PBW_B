<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <h2>Tambah Mahasiswa</h2>
        <form action="<?= base_url('mahasiswa/simpan'); ?>" method="post">
            <p>
                <label>NIM:</label><br>
                <input type="text" name="nim" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label>Nama:</label><br>
                <input type="text" name="nama" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label>Email:</label><br>
                <input type="email" name="email" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label>Prodi:</label><br>
                <input type="text" name="prodi" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label>Angkatan:</label><br>
                <input type="number" name="angkatan" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <label>IPK:</label><br>
                <input type="number" step="0.01" name="ipk" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </p>
            <p>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn">Kembali</a>
            </p>
        </form>
    </div>
</body>
</html>