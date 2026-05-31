<?php 
 $consoles = $consoleModel->getAll(); 
 $activeRentals = $rentalModel->getActive();
 $availCount = count(array_filter($consoles, fn($c) => $c['status'] == 'available'));
 $inUseCount = count(array_filter($consoles, fn($c) => $c['status'] == 'in-use'));
?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Dashboard</h2>
        <p class="text-gray-500 text-sm">Sistem Informasi Penyewaan PlayStation</p>
    </div>

    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-accent transition">
            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center text-accent mb-3"><i class="fas fa-tv"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= count($consoles) ?></h3>
            <p class="text-gray-500 text-sm">Total Konsol</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-orange transition">
            <div class="w-10 h-10 bg-orange/20 rounded-lg flex items-center justify-center text-orange mb-3"><i class="fas fa-play-circle"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= $inUseCount ?></h3>
            <p class="text-gray-500 text-sm">Sedang Terpakai</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-accent transition">
            <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center text-accent mb-3"><i class="fas fa-check-circle"></i></div>
            <h3 class="font-orbitron text-2xl font-bold"><?= $availCount ?></h3>
            <p class="text-gray-500 text-sm">Tersedia</p>
        </div>
        <div class="bg-card border border-border rounded-2xl p-5 hover:border-blue-500 transition">
            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-500 mb-3"><i class="fas fa-money-bill-wave"></i></div>
            <h3 class="font-orbitron text-2xl font-bold">Rp <?= number_format($rentalModel->getTotalRevenue()/1000) ?>K</h3>
            <p class="text-gray-500 text-sm">Pendapatan</p>
        </div>
    </div>

    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-border flex justify-between items-center">
            <h3 class="font-semibold"><i class="fas fa-clock text-accent mr-2"></i>Penyewaan Berlangsung</h3>
        </div>
        <table class="w-full text-left">
            <thead class="bg-primary/50">
                <tr>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">Konsol</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">Durasi</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">Status</th>
                    <?php if ($isAdmin): ?><th class="px-5 py-3 text-xs text-gray-500 uppercase tracking-wider">Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($activeRentals)): ?>
                    <tr><td colspan="5" class="px-5 py-4 text-center text-gray-500">Tidak ada penyewaan aktif</td></tr>
                <?php else: ?>
                    <?php foreach ($activeRentals as $r): ?>
                    <tr class="border-b border-border hover:bg-accent/5">
                        <td class="px-5 py-4 font-orbitron text-xs text-accent">SW-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-5 py-4"><?= $r['user_nama'] ?></td>
                        <td class="px-5 py-4"><?= $r['console_nomor'] ?> (<?= $r['jenis_ps'] ?>)</td>
                        <td class="px-5 py-4"><?= $r['durasi'] ?> Jam</td>
                        <td class="px-5 py-4"><span class="bg-orange/20 text-orange px-2 py-1 rounded text-xs font-semibold">Aktif</span></td>
                        <?php if ($isAdmin): ?>
                        <td class="px-5 py-4">
                            <a href="index.php?page=rentals&action=end&id=<?= $r['id'] ?>" class="bg-danger/20 text-danger border border-danger/30 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-danger hover:text-white transition" onclick="return confirm('Akhiri sewa ini?')">Akhiri</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>