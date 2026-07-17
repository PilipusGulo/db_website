<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$pesan = "";

if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if (mysqli_query($koneksi, "DELETE FROM booking WHERE id = $id_hapus")) {
        $pesan = "Data booking berhasil dihapus dari sistem!";
    }
}

$total_booking_res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM booking");
$total_booking = mysqli_fetch_assoc($total_booking_res)['total'];

$total_pendapatan_res = mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM booking");
$total_pendapatan = mysqli_fetch_assoc($total_pendapatan_res)['total'] ?? 0;

$list_booking = mysqli_query($koneksi, "
    SELECT b.*, l.nama_lapangan 
    FROM booking b 
    JOIN lapangan l ON b.lapangan_id = l.id 
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Futsal Arena</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* CSS Bayangan Garis Lapangan Futsal */
        .futsal-pitch {
            position: relative;
            border: 4px solid rgba(30, 41, 59, 0.04);
            border-radius: 24px;
        }
        .futsal-pitch::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-right: 4px solid rgba(30, 41, 59, 0.04);
            left: 50%;
            transform: translateX(-50%);
            pointer-events: none;
        }
        .futsal-pitch::after {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            width: 160px; height: 160px;
            border: 4px solid rgba(30, 41, 59, 0.04);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen pb-16">

    <header class="bg-slate-900 text-white shadow-lg mb-8">
        <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-2">
                    🛠️ Control Center <span class="text-amber-400">Admin</span>
                </h1>
                <p class="text-slate-400 text-xs mt-0.5">Halo, <span class="text-white font-semibold"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span> • Kelola pemesanan lapangan</p>
            </div>
            <a href="logout.php" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md transition duration-200">
                🚪 Keluar Sesi
            </a>
        </div>
    </header>

    <!-- Main Container dengan Efek Lapangan Futsal -->
    <main class="max-w-6xl mx-auto px-4 futsal-pitch p-6 bg-white/40 backdrop-blur-[2px]">
        
        <?php if (!empty($pesan)): ?>
            <div class="mb-8 p-4 rounded-xl border flex items-center gap-3 bg-white text-emerald-900 shadow-sm border-emerald-200 bg-emerald-50">
                <span class="text-xl">✅</span>
                <p class="font-medium text-sm"><?php echo $pesan; ?></p>
            </div>
        <?php endif; ?>

        <!-- WIDGET STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 relative z-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Total Penyewaan</p>
                    <h3 class="text-3xl font-extrabold text-slate-900"><?php echo $total_booking; ?> <span class="text-sm font-medium text-slate-500">Tim</span></h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">⚽</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Total Pendapatan</p>
                    <h3 class="text-3xl font-extrabold text-emerald-600">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">💰</div>
            </div>
        </div>

        <!-- TABEL MANAGEMENT -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative z-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6 border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold text-slate-900">Seluruh Manajerial Booking</h2>
            </div>
            
            <div class="overflow-x-auto rounded-xl border border-slate-100">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-600 uppercase text-[10px] font-bold tracking-wider">
                            <th class="p-4">Nama Tim</th>
                            <th class="p-4">Pilihan Lapangan</th>
                            <th class="p-4">Tanggal Main</th>
                            <th class="p-4">Jam & Durasi</th>
                            <th class="p-4">Nominal</th>
                            <th class="p-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                        <?php if (mysqli_num_rows($list_booking) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($list_booking)): ?>
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="p-4 font-semibold text-slate-900"><?php echo htmlspecialchars($row['nama_penyewa']); ?></td>
                                    <td class="p-4"><span class="bg-indigo-50 text-indigo-700 text-xs px-2.5 py-1 rounded-lg font-medium border border-indigo-100"><?php echo htmlspecialchars($row['nama_lapangan']); ?></span></td>
                                    <td class="p-4 text-slate-500"><?php echo date("d M Y", strtotime($row['tanggal_main'])); ?></td>
                                    <td class="p-4"><?php echo date("H:i", strtotime($row['jam_mulai'])); ?></td>
                                    <td class="p-4 font-bold">Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                    <td class="p-4 text-center">
                                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda mutlak ingin menghapus order booking ini?');" class="bg-rose-50 text-rose-600 text-xs font-bold px-3 py-2 rounded-xl border border-rose-100 transition shadow-sm">🗑️ Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-12 text-center text-slate-400 italic">Database masih kosong.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>