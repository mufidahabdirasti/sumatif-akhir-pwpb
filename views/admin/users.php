<?php $users = $userModel->getAll(); ?>
<div class="p-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="font-orbitron text-2xl font-bold">Kelola User</h2>
            <p class="text-gray-500 text-sm">Manajemen akun pengguna</p>
        </div>
    </div>

    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-primary/50">
                <tr>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Nama</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Username</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Role</th>
                    <th class="px-5 py-3 text-xs text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): 
                    $roleColor = $u['role'] == 'admin' ? 'accent' : 'orange';
                ?>
                <tr class="border-b border-border">
                    <td class="px-5 py-4 font-semibold"><?= $u['id'] ?></td>
                    <td class="px-5 py-4"><?= $u['nama'] ?></td>
                    <td class="px-5 py-4 text-gray-400"><?= $u['username'] ?></td>
                    <td class="px-5 py-4"><span class="bg-<?= $roleColor ?>/20 text-<?= $roleColor ?> px-2 py-1 rounded text-xs font-semibold"><?= ucfirst($u['role']) ?></span></td>
                    <td class="px-5 py-4">
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="index.php?page=users&action=delete&id=<?= $u['id'] ?>" class="bg-danger/20 text-danger px-3 py-1.5 rounded text-xs font-bold hover:bg-danger hover:text-white transition" onclick="return confirm('Hapus user ini?')">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>