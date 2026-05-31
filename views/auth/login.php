<div class="min-h-screen flex items-center justify-center relative overflow-hidden w-full">
    <div class="absolute top-0 right-0 w-96 h-96 bg-accent/20 rounded-full blur-3xl"></div>
    <div class="bg-secondary border border-border rounded-2xl p-8 w-full max-w-md relative z-10">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-accent rounded-xl mx-auto flex items-center justify-center text-black text-2xl mb-3 shadow-lg shadow-accent/30"><i class="fas fa-gamepad"></i></div>
            <h2 class="font-orbitron text-accent text-xl font-black tracking-wider">PS RENTAL</h2>
            <p class="text-gray-500 text-sm mt-1">Masuk untuk melakukan booking</p>
        </div>

        <!-- Notifikasi Berhasil Registrasi -->
        <?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
            <div class="bg-green-900/30 border border-accent text-accent px-4 py-2 rounded-lg text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle"></i> Registrasi berhasil! Silakan login.
            </div>
        <?php endif; ?>

        <!-- Notifikasi Error Login -->
        <?php if (isset($error)): ?>
            <div class="bg-red-900/30 border border-danger text-red-400 px-4 py-2 rounded-lg text-sm mb-4"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
            </div>
            <div class="mb-6">
                <label class="block text-gray-400 text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-card border border-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-accent">
            </div>
            <button type="submit" name="login" class="w-full bg-gradient-to-r from-accent to-green-500 text-black font-bold py-3 rounded-lg shadow-lg shadow-accent/20 hover:shadow-accent/40 transition">Masuk</button>
        </form>
        
        <!-- LINK MENUJU REGISTRASI -->
        <div class="text-center mt-5">
            <p class="text-gray-500 text-sm">Belum punya akun? 
                <a href="index.php?page=register" class="text-orange font-semibold hover:underline">Daftar Akun Baru</a>
            </p>
        </div>
        <p class="text-center text-gray-600 text-xs mt-2">Demo Admin: admin / password</p>
    </div>
</div>