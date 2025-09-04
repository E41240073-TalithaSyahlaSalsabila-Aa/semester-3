<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Konfirmasi Pendaftaran Anggota</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="card">
        <h2>Pendaftaran Anda Berhasil!</h2>
        <p>Selamat bergabung di PB Tata Youth. Data Anda sudah kami terima.</p>
        
        <table>
            <tbody>
                <tr><td>Nama Lengkap Atlet</td><td>: <?php echo htmlspecialchars($_POST['nama_lengkap'] ?? '-'); ?></td></tr>
                <tr><td>Kata Sandi Akun</td><td>: <?php echo htmlspecialchars($_POST['kata_sandi'] ?? '-'); ?></td></tr>
                <tr><td>Email</td><td>: <?php echo htmlspecialchars($_POST['email'] ?? '-'); ?></td></tr>
                <tr><td>Nomor Telepon</td><td>: <?php echo htmlspecialchars($_POST['telepon'] ?? '-'); ?></td></tr>
                <tr><td>URL Profil Prestasi</td><td>: <?php echo htmlspecialchars($_POST['url_sosmed'] ?? '-'); ?></td></tr>
                <tr><td>Cari Program Pelatihan</td><td>: <?php echo htmlspecialchars($_POST['cari_program'] ?? '-'); ?></td></tr>
                <tr><td>Tanggal Pendaftaran</td><td>: <?php echo htmlspecialchars($_POST['tgl_daftar'] ?? '-'); ?></td></tr>
                <tr><td>Jadwal Konsultasi Pelatih</td><td>: <?php echo htmlspecialchars($_POST['jadwal_konsultasi'] ?? '-'); ?></td></tr>
                <tr><td>Jam Latihan Preferensi</td><td>: <?php echo htmlspecialchars($_POST['jam_latihan'] ?? '-'); ?></td></tr>
                <tr><td>Bulan Mulai Program</td><td>: <?php echo htmlspecialchars($_POST['bulan_mulai'] ?? '-'); ?></td></tr>
                <tr><td>Minggu Pertama Latihan</td><td>: <?php echo htmlspecialchars($_POST['minggu_pertama'] ?? '-'); ?></td></tr>
                <tr><td>Warna Jersey Preferensi</td><td>: <?php echo htmlspecialchars($_POST['warna_jersey'] ?? '-'); ?></td></tr>
                <tr><td>Level Latihan (1-100)</td><td>: <?php echo htmlspecialchars($_POST['level_latihan'] ?? '-'); ?></td></tr>
                <tr><td>Pilihan Kelas Latihan</td><td>: <?php echo htmlspecialchars($_POST['kelas_latihan'] ?? '-'); ?></td></tr>
                <tr><td>Keahlian Tambahan</td><td>: <?php echo htmlspecialchars(implode(', ', $_POST['keahlian'] ?? [])); ?></td></tr>
                <tr><td>Foto Profil Atlet</td><td>: <?php echo htmlspecialchars($_FILES['foto_profil']['name'] ?? '-'); ?></td></tr>
                <tr><td>ID Anggota</td><td>: <?php echo htmlspecialchars($_POST['id_anggota'] ?? '-'); ?></td></tr>
            </tbody>
        </table>
        <a href="form.php" class="back-link">Kembali ke Halaman Utama</a>
    </div>
    </body>
    </html>

    <?php
} else {
    header("Location: form.php");
    exit();
}
?>