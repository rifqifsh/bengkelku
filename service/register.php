<?php
include 'koneksi.php';
if (isset($_POST['register'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']); // Tanpa hash
    
    $q = "INSERT INTO users (username, email, password, role) VALUES ('$user', '$email', '$pass', 'user')";
    if (mysqli_query($conn, $q)) {
        header("Location: login.php?msg=sukses");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | BengkelPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md border-t-8 border-blue-600">
        <h2 class="text-2xl font-black text-slate-800 mb-2 uppercase italic">Daftar Pelanggan</h2>
        <p class="text-slate-500 mb-6 text-sm">Buat akun untuk booking service mobil anda.</p>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Username</label>
                <input type="text" name="username" required class="w-full px-4 py-3 border border-slate-300 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 border border-slate-300 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-slate-300 rounded-xl outline-none">
            </div>
            <button type="submit" name="register" class="w-full bg-slate-800 hover:bg-black text-white font-black py-4 rounded-xl shadow-lg transition-all uppercase tracking-wider">
                Register Akun
            </button>
        </form>
        <div class="mt-6 text-center text-sm">
            <a href="login.php" class="text-slate-500 hover:text-blue-600 underline font-medium">Sudah punya akun? Kembali ke Login</a>
        </div>
    </div>
</body>
</html>