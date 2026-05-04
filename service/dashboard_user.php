<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] != 'user') { header("Location: login.php"); }

if (isset($_POST['submit_service'])) {
    $uid = $_SESSION['user_id'];
    $nama = $_POST['nama_pelanggan'];
    $plat = $_POST['plat_nomor'];
    $mobil = $_POST['jenis_mobil'];
    $tipe = $_POST['tipe_service'];
    $keluhan = $_POST['keluhan'];

    mysqli_query($conn, "INSERT INTO services (user_id, nama_pelanggan, plat_nomor, jenis_mobil, tipe_service, keluhan) VALUES ('$uid', '$nama', '$plat', '$mobil', '$tipe', '$keluhan')");
    $msg = "Pendaftaran service berhasil dikirim!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User | BengkelPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
    <nav class="bg-slate-900 p-4 shadow-xl">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-white text-xl font-bold">BENGKEL<span class="text-blue-500">PRO</span></h1>
            <a href="logout.php" class="text-white bg-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-700 transition">Logout</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto mt-10 p-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-6 italic border-l-4 border-blue-600 pl-4 uppercase">Booking Service Mobil</h2>
        
        <?php if(isset($msg)) { ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 font-medium shadow-sm"><?= $msg ?></div>
        <?php } ?>

        <form method="POST" class="bg-white p-8 rounded-2xl shadow-lg border border-slate-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pemilik</label>
                    <input type="text" name="nama_pelanggan" required class="w-full p-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Plat Nomor</label>
                    <input type="text" name="plat_nomor" placeholder="Contoh: B 1234 ABC" required class="w-full p-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none uppercase">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jenis/Merk Mobil</label>
                    <input type="text" name="jenis_mobil" required class="w-full p-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Jenis Service</label>
                    <select name="tipe_service" class="w-full p-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none">
                        <option>Ganti Oli & Filter</option>
                        <option>Service Rutin (10.000 KM)</option>
                        <option>Perbaikan Rem</option>
                        <option>Turun Mesin (Overhaul)</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Keluhan Kendaraan</label>
                    <textarea name="keluhan" rows="3" class="w-full p-3 border rounded-xl bg-slate-50 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Tuliskan masalah pada mobil Anda..."></textarea>
                </div>
            </div>
            <button type="submit" name="submit_service" class="mt-8 w-full bg-blue-600 text-white font-black py-4 rounded-xl shadow-xl hover:bg-blue-700 transition transform hover:-translate-y-1">DAFTARKAN SEKARANG</button>
        </form>
    </div>
</body>
</html>