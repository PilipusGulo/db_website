<?php
session_start();
include 'koneksi.php';

// Jika admin sudah login sebelumnya, langsung alihkan ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        // Validasi password bawaan PHP yang aman
        if (password_verify($password, $row['password'])) {
            // Set session login sukses
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Futsal Arena</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md border border-slate-200">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">🔒 Login Admin</h1>
            <p class="text-slate-500 text-sm mt-1">Gunakan akun admin Anda untuk mengelola jadwal</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 p-3 rounded-xl text-sm mb-4 font-medium text-center">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Username</label>
                <input type="text" name="username" required required placeholder="Masukkan username"
                       class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm">
            </div>
            <div>
                <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm">
            </div>
            <button type="submit" name="login" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition duration-200 shadow-sm text-sm">
                Masuk ke Dashboard
            </button>
        </form>
        
        <div class="text-center mt-6">
            <a href="index.php" class="text-xs text-blue-600 hover:underline">← Kembali ke Halaman Utama</a>
        </div>
    </div>

</body>
</html>