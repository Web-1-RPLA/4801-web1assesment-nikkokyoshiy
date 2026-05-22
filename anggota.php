<title>
<body>
    <h2>Tambah Anggota</h2>
    <form action="prosesanggota.php" method="post">
        <label for="nama_lengkap">Nama Lengkap:</label><br>
        <input type="text" id="nama_lengkap" name="nama_lengkap" required><br><br>

        <label for="nim">NIM/NIP:</label><br>
        <input type="text" id="nim" name="nim" required><br><br>

        <label for="jurusan">Jurusan/Prodi:</label><br>
        <input type="text" id="jurusan" name="jurusan" required><br><br>

        <label for="telepon">No Telepon:</label><br>
        <input type="text" id="telepon" name="telepon" required><br><br>

        <input type="submit" value="Tambah Anggota">
    </form>
</body>