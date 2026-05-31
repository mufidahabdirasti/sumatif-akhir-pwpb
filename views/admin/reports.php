<?php 
 $stats = $rentalModel->getStats(); 
 $usageByType = $rentalModel->getUsageByType();
 $allHistory = $rentalModel->getHistory();
 $totalDamages = count($damageModel->getAll());

// Cari nilai tertinggi untuk skala progress bar
 $maxRentals = 1;
foreach ($usageByType as $ut) {
    if ($ut['total_rentals'] > $maxRentals) $maxRentals = $ut['total_rentals'];
}
?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Laporan</h2>
        <p class="text-gray-500 text-sm">Ringkasan dan analisis penyewaan PlayStation</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-accent transition">
            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center text-accent mb-3"><i class="fas fa-calendar-check"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= $stats['total_transactions'] ?></h3>
            <p class="text-gray-500 text-sm">Total Transaksi</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-orange transition">
            <div class="w-10 h-10 bg-orange/20 rounded-lg flex items-center justify-center text-orange mb-3"><i class="fas fa-coins"></i></div>
            <h3 class="font-orbitron text-2xl font-bold">Rp <?= number_format($stats['total_revenue']) ?></h3>
            <p class="text-gray-500 text-sm">Total Pendapatan</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-blue-500 transition">
            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-500 mb-3"><i class="fas fa-chart-line"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= $stats['avg_duration'] ?> Jam</h3>
            <p class="text-gray-500 text-sm">Rata-rata Durasi</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-danger transition">
            <div class="w-10 h-10 bg-danger/20 rounded-lg flex items-center justify-center text-danger mb-3"><i class="fas fa-tools"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= $totalDamages ?></h3>
            <p class="text-gray-500 text-sm">Kerusakan</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8">
        <!-- Penggunaan per Jenis Konsol -->
        <div class="bg-card border border-border rounded-2xl p-6">
            <h3 class="font-semibold mb-6"><i class="fas fa-chart-pie text-accent mr-2"></i>Penggunaan per Konsol</h3>
            <?php if(empty($usageByType)): ?>
                <p class="text-gray-500 text-sm text-center py-8">Belum ada data transaksi</p>
            <?php else: ?>
                <?php foreach ($usageByType as $ut): 
                    $pct = round(($ut['total_rentals'] / $maxRentals) * 100);
                    $colorClass = $ut['jenis_ps'] == 'PS5' ? 'bg-purple-500' : ($ut['jenis_ps'] == 'PS4' ? 'bg-accent' : 'bg-blue-500');
                ?>
                <div class="mb-5">
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-semibold"><?= $ut['jenis_ps'] ?></span>
                        <span class="text-xs text-gray-500"><?= $ut['total_rentals'] ?> transaksi - Rp <?= number_format($ut['total_revenue']) ?></span>
                    </div>
                    <div class="w-full bg-primary rounded-full h-2">
                        <div class="<?= $colorClass ?> h-2 rounded-full" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Konsol Terpopuler (Berdasarkan transaksi terbanyak) -->
        <div class="bg-card border border-border rounded-2xl p-6">
            <h3 class="font-semibold mb-6"><i class="fas fa-trophy text-orange mr-2"></i>Konsol Terpopuler</h3>
            <?php 
            // Query langsung untuk top 5 konsol
            $topConsoles = $pdo->query("
                SELECT c.nomor, c.jenis_ps, COUNT(r.id) as total_rentals 
                FROM rentals r JOIN consoles c ON r.console_id = c.id 
                WHERE r.status = 'selesai' 
                GROUP BY r.console_id 
                ORDER BY total_rentals DESC LIMIT 5
            ")->fetchAll();

            if(empty($topConsoles)): ?>
                <p class="text-gray-500 text-sm text-center py-8">Belum ada data</p>
            <?php else: 
                $medalColors = ['text-accent', 'text-orange', 'text-purple-500', 'text-gray-500', 'text-gray-600'];
                foreach ($topConsoles as $i => $tc): ?>
                <div class="flex items-center gap-4 py-3 <?= $i < count($topConsoles)-1 ? 'border-b border-border' : '' ?>">
                    <div class="w-8 h-8 rounded-lg <?= $i < 3 ? 'bg-accent/20' : 'bg-primary' ?> flex items-center justify-center font-bold text-sm <?= $medalColors[$i] ?>"><?= $i+1 ?></div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold"><?= $tc['nomor'] ?></p>
                        <p class="text-xs text-gray-500"><?= $tc['jenis_ps'] ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-accent"><?= $tc['total_rentals'] ?></p>
                        <p class="text-[10px] text-gray-500">kali sewa</p>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- Detail Penyewaan Table -->
    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-border flex justify-between items-center">
            <h3 class="font-semibold"><i class="fas fa-table text-blue-500 mr-2"></i>Detail Penyewaan Selesai</h3>
        </div>
        <table class="w-full text-left">
            <thead class="bg-primary/50">
                <tr>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Konsol</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Durasi</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Total</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Kondisi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($allHistory)): ?>
                    <tr><td colspan="7" class="px-5 py-8 text-center text-gray-500">Belum ada riwayat penyewaan</td></tr>
                <?php else: ?>
                    <?php foreach ($allHistory as $r): 
                        $condClass = $r['kondisi'] == 'Baik' ? 'accent' : ($r['kondisi'] == 'Rusak Ringan' ? 'orange' : 'danger');
                    ?>
                    <tr class="border-b border-border hover:bg-accent/5">
                        <td class="px-5 py-4 font-orbitron text-xs text-accent">SW-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-5 py-4"><?= $r['user_nama'] ?></td>
                        <td class="px-5 py-4"><?= $r['console_nomor'] ?></td>
                        <td class="px-5 py-4 text-sm"><?= date('d M Y', strtotime($r['waktu_mulai'])) ?></td>
                        <td class="px-5 py-4"><?= $r['durasi'] ?> Jam</td>
                        <td class="px-5 py-4 font-semibold">Rp <?= number_format($r['total_bayar']) ?></td>
                        <td class="px-5 py-4"><span class="bg-<?= $condClass ?>/20 text-<?= $condClass ?> px-2 py-1 rounded text-xs font-semibold"><?= $r['kondisi'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>