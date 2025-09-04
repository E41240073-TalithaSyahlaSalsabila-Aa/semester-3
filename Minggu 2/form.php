<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Keanggotaan PB Tata Youth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Daftar Anggota PB Tata Youth!</h2>
    <p>Raih prestasi bulutangkis Anda. Isi formulir di bawah ini untuk memulai.</p>
    
    <form action="proses.php" method="post" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap Atlet</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Anda">
        </div>
        <div class="form-group">
            <label for="kata_sandi">Kata Sandi Akun</label>
            <input type="password" id="kata_sandi" name="kata_sandi" placeholder="Buat kata sandi" autocomplete="new-password">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email">
        </div>
        <div class="form-group">
            <label for="telepon">Nomor Telepon</label>
            <input type="tel" id="telepon" name="telepon" placeholder="08xxxxxxxxxx">
        </div>

        <div class="form-group">
            <label for="url_sosmed">URL Profil Prestasi</label>
            <input type="url" id="url_sosmed" name="url_sosmed" placeholder="opsional">
        </div>

        <div class="form-group">
            <label for="tgl_daftar">Tanggal Pendaftaran</label>
            <input type="date" id="tgl_daftar" name="tgl_daftar">
        </div>
        <div class="form-group">
            <label for="jadwal_konsultasi">Jadwal Konsultasi Pelatih</label>
            <input type="datetime-local" id="jadwal_konsultasi" name="jadwal_konsultasi">
        </div>
        <div class="form-group">
            <label for="jam_latihan">Jam Latihan Preferensi</label>
            <input type="time" id="jam_latihan" name="jam_latihan">
        </div>
        <div class="form-group">
            <label for="bulan_mulai">Bulan Mulai Program</label>
            <input type="month" id="bulan_mulai" name="bulan_mulai">
        </div>
        <div class="form-group">
            <label for="minggu_pertama">Minggu Pertama Latihan</label>
            <input type="week" id="minggu_pertama" name="minggu_pertama">
        </div>

        <div class="form-group">
            <label for="warna_jersey">Warna Jersey Preferensi</label>
            <input type="color" id="warna_jersey" name="warna_jersey" value="#0000FF">
        </div>
        <div class="form-group">
            <label for="level_latihan">Level Latihan (1-100)</label>
            <input type="range" id="level_latihan" name="level_latihan" min="1" max="100" value="50">
        </div>

        <div class="form-group">
            <label>Pilihan Kelas Latihan</label>
            <div class="radio-group">
                <input type="radio" id="kelas_basic" name="kelas_latihan" value="Basic">
                <label for="kelas_basic">Basic</label>
                <input type="radio" id="kelas_premium" name="kelas_latihan" value="Premium">
                <label for="kelas_premium">Premium</label>
            </div>
        </div>

        <div class="form-group">
            <label>Keahlian Tambahan</label>
            <div class="checkbox-group">
                <input type="checkbox" id="smash" name="keahlian[]" value="Smash">
                <label for="smash">Smash</label>
                <input type="checkbox" id="dropshot" name="keahlian[]" value="Dropshot">
                <label for="dropshot">Dropshot</label>
                <input type="checkbox" id="netting" name="keahlian[]" value="Netting">
                <label for="netting">Netting</label>
            </div>
        </div>

        <div class="form-group">
            <label for="foto_profil">Unggah Foto Profil Atlet</label>
            <input type="file" id="foto_profil" name="foto_profil">
        </div>

        <input type="hidden" name="id_anggota" value="PBTY-<?= time() ?>">
        
        <div class="button-group">
            <input type="submit" value="Daftar Sekarang">
            <input type="reset" value="Reset Formulir">
        </div>
    </form>
</div>
</body>
</html>