<?php $consoles = $consoleModel->getAll(); ?>
<div class="p-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="font-orbitron text-2xl font-bold">Daftar Konsol</h2>
            <p class="text-gray-500 text-sm">Lihat ketersediaan semua konsol</p>
        </div>
        <?php if ($isAdmin): ?>
        <!-- Tombol Buka Modal -->
        <button onclick="document.getElementById('addConsoleModal').classList.remove('hidden')" class="bg-accent text-black px-5 py-2.5 rounded-lg font-bold text-sm hover:shadow-lg hover:shadow-accent/30 transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Konsol
        </button>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-4 gap-6">
        <?php foreach ($consoles as $c): 
            $statusColor = $c['status'] == 'available' ? 'accent' : ($c['status'] == 'in-use' ? 'orange' : 'danger');
            $statusText = $c['status'] == 'available' ? 'Tersedia' : ($c['status'] == 'in-use' ? 'Terpakai' : 'Maintenance');
            
            // Logika penampilan gambar
            $imagePath = 'uploads/consoles/' . $c['image'];
            $imageUrl = (isset($c['image']) && $c['image'] != 'default.jpg' && file_exists($imagePath)) ? $imagePath : 'https://picsum.photos/seed/'.$c['nomor'].'/400/250';
        ?>
        <div class="bg-card border border-<?= $statusColor ?>/30 rounded-2xl p-5 hover:border-<?= $statusColor ?> transition hover:-translate-y-1 relative group">
            <?php if (!$isLoggedIn && $c['status'] == 'available'): ?>
                <div class="absolute inset-0 bg-primary/80 backdrop-blur-sm rounded-2xl flex flex-col items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition z-10">
                    <i class="fas fa-lock text-accent text-2xl"></i>
                    <p class="text-sm text-gray-400">Login diperlukan</p>
                    <a href="index.php?page=login" class="bg-accent text-black px-4 py-2 rounded-lg text-sm font-bold">Masuk</a>
                </div>
            <?php endif; ?>

            <img src="<?= $imageUrl ?>" alt="<?= $c['jenis_ps'] ?>" class="w-full h-40 bg-secondary rounded-xl mb-4 object-cover">
            
            <h3 class="font-orbitron text-lg font-bold"><?= $c['jenis_ps'] ?></h3>
            <p class="text-xs text-gray-500 mb-3"><?= $c['nomor'] ?></p>
            <div class="flex items-center gap-2 mb-4">
                <span class="bg-<?= $statusColor ?>/20 text-<?= $statusColor ?> px-2 py-1 rounded text-xs font-semibold flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span> <?= $statusText ?>
                </span>
                <span class="bg-accent/20 text-accent px-2 py-1 rounded text-xs font-semibold"><?= $c['kondisi'] ?></span>
            </div>
            <div class="flex justify-between items-end pt-4 border-t border-border">
                <div>
                    <p class="font-orbitron text-accent text-sm font-bold">Rp <?= number_format($c['harga']) ?></p>
                    <p class="text-[10px] text-gray-500">Per Jam</p>
                </div>
                <?php if ($c['status'] == 'available' && $isLoggedIn): ?>
                    <a href="index.php?page=booking&console_id=<?= $c['id'] ?>" class="bg-accent text-black px-3 py-2 rounded-lg text-xs font-bold hover:shadow-lg hover:shadow-accent/20 transition">Booking</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- MODAL TAMBAH KONSOL -->
<div id="addConsoleModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
    <div class="bg-secondary border border-border rounded-2xl w-full max-w-md shadow-2xl">
        <div class="flex justify-between items-center p-5 border-b border-border">
            <h3 class="font-orbitron text-lg font-bold text-accent">Tambah Konsol Baru</h3>
            <button onclick="document.getElementById('addConsoleModal').classList.add('hidden')" class="text-gray-500 hover:text-white text-xl">&times;</button>
        </div>
        <!-- PERHATIKAN ENCTYPE="MULTIPART/FORM-DATA" -->
        <form method="POST" action="index.php" enctype="multipart/form-data" class="p-6">
            <input type="hidden" name="action" value="add_console">
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Jenis PlayStation</label>
                <select name="jenis_ps" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                    <option value="PS3">PS3</option>
                    <option value="PS4">PS4</option>
                    <option value="PS4 Pro">PS4 Pro</option>
                    <option value="PS5" selected>PS5</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Nomor Seri / Unit</label>
                <input type="text" name="nomor" required placeholder="Contoh: PS5-05" class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Harga Per Jam (Rp)</label>
                <input type="number" name="harga" required placeholder="10000" class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Kondisi Awal</label>
                <select name="kondisi" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                </select>
            </div>
            <!-- INPUT UPLOAD GAMBAR -->
            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Upload Gambar Konsol</label>
                <input type="file" name="image" accept="image/*" class="w-full bg-card border border-border rounded-lg px-4 py-2 text-gray-400 file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/20 file:text-accent hover:file:bg-accent/30">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-accent to-green-500 text-black font-bold py-3 rounded-lg shadow-lg shadow-accent/20 hover:shadow-accent/40 transition">
                Simpan Konsol
            </button>
        </form>
    </div>
</div>