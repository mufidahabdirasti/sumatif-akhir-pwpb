<?php $damages = $damageModel->getAll(); $consoles = $consoleModel->getAll(); ?>
<div class="p-8">
    <div class="mb-8">
        <h2 class="font-orbitron text-2xl font-bold">Catat Kerusakan</h2>
        <p class="text-gray-500 text-sm">Laporkan kerusakan perangkat</p>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-card border border-border rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-border"><h3 class="font-semibold"><i class="fas fa-tools text-orange mr-2"></i>Laporkan Kerusakan</h3></div>
            <div class="p-6">
                <form method="POST" action="index.php">
                    <input type="hidden" name="action" value="add_damage">
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-semibold mb-1">Pilih Konsol</label>
                        <select name="console_id" required class="w-full bg-primary border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                            <option value="">-- Pilih --</option>
                            <?php foreach ($consoles as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= $c['nomor'] ?> (<?= $c['jenis_ps'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-semibold mb-1">Tingkat</label>
                        <select name="level" required class="w-full bg-primary border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                            <option value="ringan">Ringan</option>
                            <option value="sedang">Sedang</option>
                            <option value="berat">Berat</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-semibold mb-1">Deskripsi</label>
                        <input type="text" name="description" required class="w-full bg-primary border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                    </div>
                    <button type="submit" class="w-full bg-accent text-black font-bold py-3 rounded-lg">Simpan Laporan</button>
                </form>
            </div>
        </div>

        <div class="bg-card border border-border rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-border"><h3 class="font-semibold"><i class="fas fa-list text-danger mr-2"></i>Riwayat Kerusakan</h3></div>
            <div class="p-6 space-y-3">
                <?php foreach ($damages as $d): 
                    $lvlColor = $d['level'] == 'ringan' ? 'orange' : ($d['level'] == 'sedang' ? 'yellow-500' : 'danger');
                ?>
                <div class="bg-primary p-4 border border-border rounded-xl">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-bold text-sm"><?= $d['console_nomor'] ?></span>
                        <span class="bg-<?= $lvlColor ?>/20 text-<?= $lvlColor ?> px-2 py-1 rounded text-xs font-semibold"><?= ucfirst($d['level']) ?></span>
                    </div>
                    <p class="text-xs text-gray-400 mb-2"><?= $d['description'] ?></p>
                    <p class="text-[10px] text-gray-600"><i class="fas fa-clock mr-1"></i><?= date('d M Y H:i', strtotime($d['tanggal'])) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>