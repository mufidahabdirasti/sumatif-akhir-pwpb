<?php $availConsoles = $consoleModel->getAvailable(); ?>
<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Booking Konsol</h2>
        <p class="text-gray-500 text-sm">Reservasi konsol PlayStation untuk bermain</p>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-card border border-border rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-border"><h3 class="font-semibold"><i class="fas fa-calendar-plus text-accent mr-2"></i>Form Booking</h3></div>
            <div class="p-6">
                <form method="POST" action="index.php">
                    <input type="hidden" name="action" value="book">
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-semibold mb-1">Pilih Konsol</label>
                        <select name="console_id" required class="w-full bg-primary border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                            <option value="">-- Pilih Konsol --</option>
                            <?php foreach ($availConsoles as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= isset($_GET['console_id']) && $_GET['console_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= $c['nomor'] ?> - <?= $c['jenis_ps'] ?> (Rp <?= number_format($c['harga']) ?>/jam)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-semibold mb-1">Durasi Sewa</label>
                        <select name="durasi" required class="w-full bg-primary border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                            <option value="1">1 Jam</option>
                            <option value="2" selected>2 Jam</option>
                            <option value="3">3 Jam</option>
                            <option value="4">4 Jam</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-accent to-green-500 text-black font-bold py-3 rounded-lg shadow-lg shadow-accent/20 hover:shadow-accent/40 transition mt-2">Konfirmasi Booking</button>
                </form>
            </div>
        </div>

        <div class="bg-card border border-border rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-border"><h3 class="font-semibold"><i class="fas fa-check-circle text-accent mr-2"></i>Konsol Tersedia</h3></div>
            <div class="p-6">
                <?php foreach ($availConsoles as $c): ?>
                <div class="flex items-center gap-4 py-3 border-b border-border">
                    <div class="w-10 h-10 bg-accent/20 rounded-lg flex items-center justify-center text-accent"><i class="fas fa-tv"></i></div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold"><?= $c['nomor'] ?></p>
                        <p class="text-xs text-gray-500"><?= $c['jenis_ps'] ?> - Rp <?= number_format($c['harga']) ?>/jam</p>
                    </div>
                    <span class="bg-accent/20 text-accent px-2 py-1 rounded text-xs font-semibold">Tersedia</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>