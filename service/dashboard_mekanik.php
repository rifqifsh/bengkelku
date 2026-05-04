<?php
session_start();
include 'koneksi.php';
// Proteksi halaman: Hanya mekanik yang boleh masuk
if ($_SESSION['role'] != 'mekanik') { header("Location: login.php"); exit(); }

// Mekanik hanya melihat yang statusnya 'proses' atau 'pending'
$query = mysqli_query($conn, "SELECT * FROM services WHERE status != 'selesai' ORDER BY tanggal_booking ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mekanik Panel | BengkelPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen text-slate-100">
    <nav class="bg-slate-800 border-b border-slate-700 p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-black italic">MEKANIK<span class="text-blue-500">ZONE</span></h1>
            <a href="logout.php" class="bg-red-600 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-widest">Logout</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto mt-10 p-6">
        <h2 class="text-3xl font-bold mb-2">Tugas Hari Ini</h2>
        <p class="text-slate-400 mb-8 font-medium italic">Selesaikan servis tepat waktu untuk kepuasan pelanggan.</p>

        <div class="grid grid-cols-1 gap-4">
            <?php if(mysqli_num_rows($query) == 0) { echo "<p class='text-center py-10 text-slate-500'>Tidak ada tugas aktif.</p>"; } ?>
            
            <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl flex justify-between items-center shadow-lg transform transition hover:scale-[1.02]">
                <div class="space-y-1">
                    <span class="text-[10px] bg-blue-900 text-blue-300 px-2 py-1 rounded font-bold uppercase tracking-tighter">Job Ticket</span>
                    <h3 class="text-xl font-bold"><?= $row['jenis_mobil'] ?> - <span class="text-blue-400"><?= $row['plat_nomor'] ?></span></h3>
                    <p class="text-slate-400 text-sm italic font-medium">Service: <?= $row['tipe_service'] ?></p>
                    <p class="text-slate-500 text-xs mt-2">Keluhan: "<?= $row['keluhan'] ?>"</p>
                </div>
                <div class="text-right">
                    <span class="block text-xs text-slate-500 mb-3">Status: <b class="text-yellow-500 uppercase"><?= $row['status'] ?></b></span>
                    <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-xl text-sm transition shadow-lg">SELESAI</button>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>