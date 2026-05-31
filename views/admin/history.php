<?php $history = $rentalModel->getHistory(); ?>
<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Riwayat Penyewaan</h2>
        <p class="text-gray-500 text-sm">Catatan transaksi yang sudah selesai</p>
    </div>

    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-primary/50">
                <tr>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Pelanggan</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Konsol</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Waktu Selesai</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Total</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $r): ?>
                <tr class="border-b border-border">
                    <td class="px-5 py-4 font-orbitron text-xs text-accent">SW-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td class="px-5 py-4"><?= $r['user_nama'] ?></td>
                    <td class="px-5 py-4"><?= $r['console_nomor'] ?></td>
                    <td class="px-5 py-4 text-sm"><?= date('d M Y H:i', strtotime($r['waktu_selesai'])) ?></td>
                    <td class="px-5 py-4 font-semibold">Rp <?= number_format($r['total_bayar']) ?></td>
                    <td class="px-5 py-4"><span class="bg-accent/20 text-accent px-2 py-1 rounded text-xs font-semibold">Selesai</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>