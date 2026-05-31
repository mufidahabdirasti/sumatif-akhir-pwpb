<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<aside class="w-64 h-screen bg-secondary border-r border-border fixed flex flex-col z-50">
    <div class="p-5 border-b border-border flex items-center gap-3">
        <div class="w-10 h-10 bg-accent rounded-lg flex items-center justify-center text-black font-bold text-xl shadow-lg shadow-accent/20">
            <i class="fas fa-gamepad"></i>
        </div>
        <div>
            <h1 class="font-orbitron text-accent text-lg font-black tracking-wider">PS RENTAL</h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest">Info System</p>
        </div>
    </div>
    <nav class="flex-1 p-4 overflow-y-auto">
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 px-3">Menu Utama</p>
        <a href="index.php?page=dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='dashboard'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-th-large w-5 text-center"></i> Dashboard
        </a>
        <a href="index.php?page=consoles" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='consoles'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-tv w-5 text-center"></i> Daftar Konsol
        </a>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user'): ?>
        <a href="index.php?page=booking" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='booking'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-calendar-plus w-5 text-center"></i> Booking
        </a>
        <?php endif; ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-4 mb-2 px-3">Manajemen Admin</p>
        <a href="index.php?page=booking" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='booking'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-calendar-plus w-5 text-center"></i> Booking
        </a>
        <a href="index.php?page=rentals" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='rentals'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-clock w-5 text-center"></i> Penyewaan Aktif
        </a>
        <a href="index.php?page=history" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='history'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-history w-5 text-center"></i> Riwayat
        </a>
        <a href="index.php?page=damages" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='damages'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-tools w-5 text-center"></i> Kerusakan
        </a>
        <a href="index.php?page=reports" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='reports'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-chart-bar w-5 text-center"></i> Laporan
        </a>
        <a href="index.php?page=users" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-400 hover:bg-accent/10 hover:text-white mb-1 <?= $_GET['page']=='users'?'bg-accent/10 text-accent font-semibold':''?>">
            <i class="fas fa-users-cog w-5 text-center"></i> Kelola User
        </a>
        <?php endif; ?>
    </nav>
    <div class="p-4 border-t border-border">
        <div class="flex items-center gap-3 bg-card p-2.5 rounded-lg">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-accent to-orange flex items-center justify-center text-black font-bold">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'G',0,1)) ?>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold"><?= $_SESSION['nama'] ?? 'Guest' ?></p>
                <p class="text-[11px] text-gray-500"><?= ucfirst($_SESSION['role'] ?? '-') ?></p>
            </div>
            <a href="index.php?action=logout" class="text-gray-500 hover:text-red-400"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</aside>