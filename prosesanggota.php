<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    <table>
        <tr>
            <th>Nama Lengkap</th>
            <th>NIM/NIP</th>
            <th>Jurusan/Prodi</th>
            <th>No Telepon</th>
        </tr>
        <tr>
            <td><?php echo $_POST["nama_lengkap"]; ?></td>
            <td><?php echo $_POST["nim"]; ?></td>
            <td><?php echo $_POST["jurusan"]; ?></td>
            <td><?php echo $_POST["telepon"]; ?></td>
        </tr>
    </table>
}