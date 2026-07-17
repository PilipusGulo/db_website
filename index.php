<?php
include 'koneksi.php';

$pesan = "";
$status = "";

// Logika Pendaftaran Booking
if (isset($_POST['book_now'])) {
    $lapangan_id   = (int)$_POST['lapangan_id'];
    $nama_penyewa  = mysqli_real_escape_string($koneksi, $_POST['nama_penyewa']);
    $tanggal_main  = mysqli_real_escape_string($koneksi, $_POST['tanggal_main']);
    $jam_mulai     = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $durasi_jam    = (int)$_POST['durasi_jam'];

    $query_lapangan = mysqli_query($koneksi, "SELECT * FROM lapangan WHERE id = $lapangan_id");
    $data_lapangan  = mysqli_fetch_assoc($query_lapangan);
    $harga_per_jam  = $data_lapangan['harga_per_jam'];
    $total_bayar    = $harga_per_jam * $durasi_jam;

    $jam_selesai = date("H:i:s", strtotime("+$durasi_jam hours", strtotime($jam_mulai)));

    $cek_bentrok = mysqli_query($koneksi, "
        SELECT * FROM booking 
        WHERE lapangan_id = $lapangan_id 
        AND tanggal_main = '$tanggal_main'
        AND (
            ('$jam_mulai' >= jam_mulai AND '$jam_mulai' < ADDTIME(jam_mulai, SEC_TO_TIME(durasi_jam * 3600)))
            OR ('$jam_selesai' > jam_mulai AND '$jam_selesai' <= ADDTIME(jam_mulai, SEC_TO_TIME(durasi_jam * 3600)))
            OR (jam_mulai >= '$jam_mulai' AND jam_mulai < '$jam_selesai')
        )
    ");

    if (mysqli_num_rows($cek_bentrok) > 0) {
        $pesan = "Maaf, lapangan ini sudah dipesan pada jam tersebut. Silakan pilih jam atau lapangan lain.";
        $status = "error";
    } else {
        $simpan_booking = "INSERT INTO booking (lapangan_id, nama_penyewa, tanggal_main, jam_mulai, durasi_jam, total_bayar) 
                           VALUES ($lapangan_id, '$nama_penyewa', '$tanggal_main', '$jam_mulai', $durasi_jam, $total_bayar)";
        
        if (mysqli_query($koneksi, $simpan_booking)) {
            $pesan = "Booking berhasil disimpan! Silakan lakukan pembayaran di lapangan.";
            $status = "success";
        } else {
            $pesan = "Gagal memproses booking: " . mysqli_error($koneksi);
            $status = "error";
        }
    }
}

$list_lapangan = mysqli_query($koneksi, "SELECT * FROM lapangan");
$list_booking = mysqli_query($koneksi, "
    SELECT b.*, l.nama_lapangan 
    FROM booking b 
    JOIN lapangan l ON b.lapangan_id = l.id 
    ORDER BY b.tanggal_main ASC, b.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Futsal Arena - Booking Online System</title>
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
<body class="bg-[#f8fafc] text-slate-800 min-h-screen pb-16 relative overflow-x-hidden">

    <!-- Header Banner -->
    <header class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white shadow-lg mb-10 relative z-10">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight flex items-center gap-2">
                    ⚽ Futsal<span class="text-amber-400">Arena</span>
                </h1>
                <p class="text-blue-100 text-sm mt-1">Sistem Pemesanan Lapangan Praktis & Real-Time</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="login.php" class="bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-4 py-2 rounded-full border border-white/20 transition backdrop-blur-sm">
                    🔒 Area Admin
                </a>
            </div>
        </div>
    </header>

    <!-- Kontainer Utama dengan Efek Bayangan Lapangan Futsal -->
    <main class="max-w-6xl mx-auto px-4 relative z-10 futsal-pitch p-6 bg-white/40 backdrop-blur-[2px]">
        
        <?php if (!empty($pesan)): ?>
            <div class="max-w-4xl mx-auto mb-8 p-4 rounded-xl border flex items-center gap-3 bg-white shadow-sm <?php echo $status == 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-rose-50 border-rose-200 text-rose-900'; ?>">
                <span class="text-xl"><?php echo $status == 'success' ? '✅' : '⚠️'; ?></span>
                <p class="font-medium text-sm"><?php echo $pesan; ?></p>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- FORM BOOKING -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-100 lg:col-span-1">
                <div class="flex items-center gap-2 mb-5 border-b border-slate-100 pb-3">
                    <span class="text-xl text-blue-600">📝</span>
                    <h2 class="text-lg font-bold text-slate-900">Form Pemesanan</h2>
                </div>
                <form action="index.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Nama Pemesan</label>
                        <input type="text" name="nama_penyewa" placeholder="Masukkan nama Anda/Tim" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Pilih Lapangan</label>
                        <select name="lapangan_id" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm bg-white">
                            <?php while($lap = mysqli_fetch_assoc($list_lapangan)): ?>
                                <option value="<?php echo $lap['id']; ?>"><?php echo $lap['nama_lapangan']; ?> (Rp <?php echo number_format($lap['harga_per_jam'], 0, ',', '.'); ?>/jam)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Tanggal Main</label>
                        <input type="date" name="tanggal_main" min="<?php echo date('Y-m-d'); ?>" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Jam Mulai</label>
                            <input type="time" name="jam_mulai" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-1.5">Durasi</label>
                            <select name="durasi_jam" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm bg-white">
                                <option value="1">1 Jam</option>
                                <option value="2">2 Jam</option>
                                <option value="3">3 Jam</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="book_now" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 mt-4 shadow-sm text-sm flex justify-center items-center gap-2">
                        <span>⚡</span> Amankan Jadwal Sekarang
                    </button>
                </form>
            </div>

            <!-- JADWAL PENGGUNAAN -->
            <div class="lg:col-span-2">
                <div class="bg-white p-6 rounded-2xl shadow-md border border-slate-100 min-h-[440px]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xl text-blue-600">📅</span>
                            <h2 class="text-lg font-bold text-slate-900">Jadwal Penggunaan Lapangan</h2>
                        </div>
                    </div>
                    <div class="overflow-x-auto rounded-xl border border-slate-100">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-slate-600 uppercase text-[10px] font-bold tracking-wider">
                                    <th class="p-4">Penyewa / Tim</th>
                                    <th class="p-4">Info Lapangan</th>
                                    <th class="p-4">Tanggal Main</th>
                                    <th class="p-4">Waktu & Durasi</th>
                                    <th class="p-4 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                                <?php if (mysqli_num_rows($list_booking) > 0): ?>
                                    <?php while($b_row = mysqli_fetch_assoc($list_booking)): ?>
                                        <tr class="hover:bg-slate-50/70 transition-colors">
                                            <td class="p-4 font-semibold text-slate-900">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-7 h-7 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-xs uppercase">
                                                        <?php echo substr($b_row['nama_penyewa'], 0, 2); ?>
                                                    </div>
                                                    <?php echo htmlspecialchars($b_row['nama_penyewa']); ?>
                                                </div>
                                            </td>
                                            <td class="p-4">
                                                <span class="bg-indigo-50 text-indigo-700 text-xs px-2.5 py-1 rounded-lg font-medium border border-indigo-100">
                                                    <?php echo htmlspecialchars($b_row['nama_lapangan']); ?>
                                                </span>
                                            </td>
                                            <td class="p-4 text-slate-500"><?php echo date("d M Y", strtotime($b_row['tanggal_main'])); ?></td>
                                            <td class="p-4">
                                                <div class="font-medium">
                                                    <?php 
                                                        $mulai = date("H:i", strtotime($b_row['jam_mulai']));
                                                        $selesai = date("H:i", strtotime("+".$b_row['durasi_jam']." hours", strtotime($b_row['jam_mulai'])));
                                                        echo "$mulai - $selesai WIB";
                                                    ?>
                                                </div>
                                            </td>
                                            <td class="p-4 text-right font-bold text-emerald-600">Rp <?php echo number_format($b_row['total_bayar'], 0, ',', '.'); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="p-12 text-center text-slate-400 italic">Belum ada pemesanan terdaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>