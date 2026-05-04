<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role_pilihan = $_POST['role'];

    // Langsung cek email, password, dan role secara bersamaan
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role_pilihan'";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        // Jika data cocok, buat session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['username'] = $row['username'];
        
        header("Location: dashboard_" . $row['role'] . ".php");
        exit();
    } else {
        $error = "Login Gagal! Pastikan Email, Password, dan Role sudah benar.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | BengkelPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md border-t-8 border-blue-600">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-slate-800 uppercase italic">Bengkel<span class="text-blue-600">Pro</span></h1>
            <p class="text-slate-500 text-sm font-medium">Sistem Management Service Mobil</p>
        </div>

        <?php if(isset($error)) { ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-xl mb-4 text-xs text-center font-bold border border-red-200"><?= $error ?></div>
        <?php } ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Masuk Sebagai</label>
                <select name="role" class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-50 font-semibold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="user">Pelanggan (User)</option>
                    <option value="mekanik">Mekanik Bengkel</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg transition-all transform active:scale-95 uppercase tracking-wider mt-2">
                Sign In
            </button>
        </form>

        <p class="text-center mt-8 text-sm text-slate-500">
            Belum punya akun pelanggan? <a href="register.php" class="text-blue-600 font-bold hover:underline">Daftar</a>
        </p>
    </div>
</body>
</html>