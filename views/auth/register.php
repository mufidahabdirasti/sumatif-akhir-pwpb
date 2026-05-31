<div class="min-h-screen flex items-center justify-center relative overflow-hidden w-full">
    <!-- Background Glow -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-orange/20 rounded-full blur-3xl"></div>
    
    <div class="bg-secondary border border-border rounded-2xl p-8 w-full max-w-md relative z-10">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-accent rounded-xl mx-auto flex items-center justify-center text-black text-2xl mb-3 shadow-lg shadow-accent/30"><i class="fas fa-user-plus"></i></div>
            <h2 class="font-orbitron text-accent text-xl font-black tracking-wider">DAFTAR AKUN</h2>
            <p class="text-gray-500 text-sm mt-1">Buat akun untuk melakukan booking</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-900/30 border border-danger text-red-400 px-4 py-2 rounded-lg text-sm mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=register">
            <input type="hidden" name="action" value="register">
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent" placeholder="Masukkan nama anda">
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent" placeholder="Buat username unik">
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent" placeholder="Min. 6 karakter">
            </div>
            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Konfirmasi Password</label>
                <input type="password" name="confirm_password" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent" placeholder="Ulangi password">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-accent to-green-500 text-black font-bold py-3 rounded-lg shadow-lg shadow-accent/20 hover:shadow-accent/40 transition">
                Daftar Sekarang
            </button>
        </form>
        
        <div class="text-center mt-5">
            <p class="text-gray-500 text-sm">Sudah punya akun? 
                <a href="index.php?page=login" class="text-accent font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>