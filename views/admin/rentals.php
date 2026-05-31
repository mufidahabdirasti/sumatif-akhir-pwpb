<?php $activeRentals = $rentalModel->getActive(); ?>
<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Penyewaan Aktif</h2>
        <p class="text-gray-500 text-sm">Kelola konsol yang sedang disewa</p>
    </div>

    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-primary/50">
                <tr>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Konsol</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Waktu Mulai</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Total</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activeRentals as $r): ?>
                <tr class="border-b border-border hover:bg-accent/5">
                    <td class="px-5 py-4 font-orbitron text-xs text-accent">SW-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td class="px-5 py-4"><?= $r['user_nama'] ?></td>
                    <td class="px-5 py-4"><?= $r['console_nomor'] ?></td>
                    <td class="px-5 py-4 text-sm"><?= date('d M Y H:i', strtotime($r['waktu_mulai'])) ?></td>
                    <td class="px-5 py-4 font-semibold">Rp <?= number_format($r['total_bayar']) ?></td>
                    <td class="px-5 py-4">
                        <a href="index.php?page=rentals&action=end&id=<?= $r['id'] ?>" class="bg-danger/20 text-danger px-3 py-1.5 rounded text-xs font-bold hover:bg-danger hover:text-white transition" onclick="return confirm('Yakin akhiri sewa ini?')">Akhiri Sewa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>