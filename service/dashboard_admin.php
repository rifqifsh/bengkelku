<?php
session_start();
include 'koneksi.php';
// Proteksi halaman: Hanya admin yang boleh masuk
if ($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

$query = mysqli_query($conn, "SELECT * FROM services ORDER BY tanggal_booking DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | BengkelPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 flex">
    <div class="w-64 min-h-screen bg-slate-900 shadow-xl fixed">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-white italic">BENGKEL<span class="text-blue-500">PRO</span></h1>
            <p class="text-slate-400 text-xs">Administrator Mode</p>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="#" class="flex items-center space-x-3 p-3 bg-blue-600 text-white rounded-xl font-semibold">
                <i class="fa fa-gauge w-5"></i> <span>Dashboard</span>
            </a>
            <a href="logout.php" class="flex items-center space-x-3 p-3 text-red-400 hover:bg-slate-800 rounded-xl transition">
                <i class="fa fa-sign-out w-5"></i> <span>Logout</span>
            </a>
        </nav>
    </div>

    <div class="ml-64 w-full p-8">
        <header class="flex justify-between items-center mb-10 bg-white p-6 rounded-2xl shadow-sm">
            <h2 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Daftar Antrian Service</h2>
            <div class="flex items-center space-x-3">
                <span class="text-sm font-bold text-slate-600">Halo, <?php echo $_SESSION['username']; ?></span>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">A</div>
            </div>
        </header>

        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Mobil & Plat</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Jenis Service</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800"><?= $row['nama_pelanggan'] ?></div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            <?= $row['jenis_mobil'] ?> <br> <span class="text-blue-600 font-mono font-bold"><?= $row['plat_nomor'] ?></span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600"><?= $row['tipe_service'] ?></td>
                        <td class="px-6 py-4">
                            <?php 
                                $status_color = ($row['status'] == 'pending') ? 'bg-yellow-100 text-yellow-700' : 
                                               (($row['status'] == 'proses') ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700');
                            ?>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest <?= $status_color ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button class="bg-slate-800 text-white text-xs px-4 py-2 rounded-lg font-bold hover:bg-blue-600 transition">Update</button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>