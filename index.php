<?php
session_start();
require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/Console.php';
require_once 'models/Rental.php';

// Inisiasi Model
 $userModel = new User($pdo);
 $consoleModel = new Console($pdo);
 $rentalModel = new Rental($pdo);
 $damageModel = new Damage($pdo);

 $isLoggedIn = isset($_SESSION['user_id']);
 $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
 $error = '';

// ==========================================
// PROSES AKSI (POST / GET REQUESTS)
// ==========================================

// Aksi Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Aksi Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $user = $userModel->login($_POST['username'], $_POST['password']);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}

// Aksi Registrasi Pengguna Baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'register') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nama) || empty($username) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        if ($userModel->register($nama, $username, $password)) {
            // Jika berhasil, arahkan ke login dengan parameter sukses
            header("Location: index.php?page=login&status=registered");
            exit;
        } else {
            $error = "Username sudah digunakan! Silakan pilih yang lain.";
        }
    }
}

// Aksi Booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book') {
    $consoleId = $_POST['console_id'];
    $durasi = $_POST['durasi'];
    $console = $consoleModel->getById($consoleId);
    
    if ($console && $console['status'] == 'available') {
        $totalBayar = $console['harga'] * $durasi;
        $rentalModel->createBooking($_SESSION['user_id'], $consoleId, $durasi, $totalBayar);
        $consoleModel->updateStatus($consoleId, 'in-use');
        header("Location: index.php?page=dashboard");
        exit;
    }
}

// Aksi Akhiri Sewa (Admin)
if (isset($_GET['action']) && $_GET['action'] == 'end' && $isAdmin) {
    $rentalId = $_GET['id'];
    $stmtRental = $pdo->prepare("SELECT console_id FROM rentals WHERE id = ?");
    $stmtRental->execute([$rentalId]);
    $data = $stmtRental->fetch();
    
    if ($data) {
        $rentalModel->endRental($rentalId);
        $consoleModel->updateStatus($data['console_id'], 'available');
        header("Location: index.php?page=rentals");
        exit;
    }
}

// Aksi Catat Kerusakan (Admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_damage' && $isAdmin) {
    $consoleId = $_POST['console_id'];
    $level = $_POST['level'];
    $desc = $_POST['description'];
    
    $damageModel->create($consoleId, $level, $desc);
    
    $currentConsole = $consoleModel->getById($consoleId);
    if ($level == 'berat') {
        $consoleModel->updateStatus($consoleId, 'maintenance', 'Rusak Berat');
    } else {
        // Jika rusak ringan/sedang, status konsol tetap (bisa masih in-use/available), tapi kondisi berubah
        $consoleModel->updateStatus($consoleId, $currentConsole['status'], 'Rusak Ringan');
    }
    header("Location: index.php?page=damages");
    exit;
}

// Aksi Hapus User (Admin)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && $isAdmin) {
    $userId = $_GET['id'];
    if ($userId != $_SESSION['user_id']) { // Tidak bisa hapus diri sendiri
        $userModel->delete($userId);
    }
    header("Location: index.php?page=users");
    exit;
}

// Aksi Tambah Konsol (Admin)
// Aksi Tambah Konsol (Admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_console' && $isAdmin) {
    $jenis_ps = $_POST['jenis_ps'];
    $nomor = trim($_POST['nomor']);
    $harga = $_POST['harga'];
    $kondisi = $_POST['kondisi'];
    $imageName = 'default.jpg'; // Default jika tidak ada gambar diupload

    // Proses Upload Gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];
        $fileType = $_FILES['image']['type'];
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Validasi ekstensi dan ukuran (Max 2MB)
        if (in_array($fileExtension, $allowedExtensions) && $fileSize < 2000000) {
            // Buat nama file unik agar tidak menimpa file lain
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = './uploads/consoles/';
            $destPath = $uploadFileDir . $newFileName;

            // Pindahkan file dari tmp ke folder uploads
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imageName = $newFileName;
            }
        }
    }

    if ($consoleModel->create($jenis_ps, $nomor, $harga, $kondisi, $imageName)) {
        header("Location: index.php?page=consoles");
        exit;
    } else {
        echo "<script>alert('Gagal menambah konsol! Nomor seri " . htmlspecialchars($nomor) . " sudah digunakan.'); window.history.back();</script>";
        exit;
    }
}

// ==========================================
// ROUTING HALAMAN
// ==========================================
 $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Proteksi Halaman (Guest hanya bisa akses login, register, consoles)
if (!$isLoggedIn && !in_array($page, ['login', 'register', 'consoles'])) {
    header("Location: index.php?page=login");
    exit;
}

// Proteksi Halaman Khusus Admin
if (in_array($page, ['rentals', 'history', 'damages', 'users']) && !$isAdmin) {
    die("Akses Ditolak! Halaman ini hanya untuk Admin.");
}

// Load Header
require_once 'views/layout/header.php';

// Load Sidebar jika sudah login
if ($isLoggedIn) {
    require_once 'views/layout/sidebar.php';
}

// Load Konten Halaman (Dengan penyesuaian margin jika sidebar muncul)
echo '<main class="flex-1 min-h-screen ' . ($isLoggedIn ? 'ml-64' : '') . '">';

switch ($page) {
    case 'login':
        require_once 'views/auth/login.php';
        break;
    case 'register':
        require_once 'views/auth/register.php';
        break;
    case 'consoles':
        require_once 'views/consoles.php';
        break;
    case 'booking':
        require_once 'views/booking.php';
        break;
    case 'rentals':
        require_once 'views/admin/rentals.php';
        break;
    case 'history':
        require_once 'views/admin/history.php';
        break;
    case 'damages':
        require_once 'views/admin/damages.php';
        break;
    case 'reports':
        require_once 'views/admin/reports.php';
        break;
    case 'users':
        require_once 'views/admin/users.php';
        break;
    case 'dashboard':
    default:
        require_once 'views/dashboard.php';
        break;
}

echo '</main>';

// Load Footer
require_once 'views/layout/footer.php';
?>