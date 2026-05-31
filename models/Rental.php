<?php
class Rental {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getActive() {
        $stmt = $this->pdo->query("
            SELECT r.*, c.nomor as console_nomor, c.jenis_ps, c.kondisi, u.nama as user_nama 
            FROM rentals r 
            JOIN consoles c ON r.console_id = c.id 
            JOIN users u ON r.user_id = u.id 
            WHERE r.status = 'active'
            ORDER BY r.waktu_mulai DESC
        ");
        return $stmt->fetchAll();
    }

    public function getHistory() {
        $stmt = $this->pdo->query("
            SELECT r.*, c.nomor as console_nomor, c.jenis_ps, c.kondisi, u.nama as user_nama 
            FROM rentals r 
            JOIN consoles c ON r.console_id = c.id 
            JOIN users u ON r.user_id = u.id 
            WHERE r.status = 'selesai'
            ORDER BY r.waktu_selesai DESC
        ");
        return $stmt->fetchAll();
    }

    public function createBooking($userId, $consoleId, $durasi, $totalBayar) {
        $stmt = $this->pdo->prepare("
            INSERT INTO rentals (user_id, console_id, waktu_mulai, durasi, total_bayar, status) 
            VALUES (:user_id, :console_id, NOW(), :durasi, :total_bayar, 'active')
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'console_id' => $consoleId,
            'durasi' => $durasi,
            'total_bayar' => $totalBayar
        ]);
    }

    public function endRental($id) {
        $stmt = $this->pdo->prepare("UPDATE rentals SET status = 'selesai', waktu_selesai = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getTotalRevenue() {
        $stmt = $this->pdo->query("SELECT SUM(total_bayar) as total FROM rentals WHERE status = 'selesai'");
        $res = $stmt->fetch();
        return $res['total'] ? $res['total'] : 0;
    }

    // Method untuk Laporan Statistik
    public function getStats() {
        $stats = [];
        
        // Total Transaksi Selesai
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM rentals WHERE status = 'selesai'");
        $stats['total_transactions'] = $stmt->fetch()['total'];
        
        // Total Pendapatan
        $stats['total_revenue'] = $this->getTotalRevenue();
        
        // Rata-rata Durasi
        $stmt = $this->pdo->query("SELECT AVG(durasi) as avg_dur FROM rentals WHERE status = 'selesai'");
        $res = $stmt->fetch();
        $stats['avg_duration'] = $res['avg_dur'] ? round($res['avg_dur'], 1) : 0;
        
        return $stats;
    }

    // Method untuk Penggunaan per Jenis Konsol
    public function getUsageByType() {
        $stmt = $this->pdo->query("
            SELECT c.jenis_ps, COUNT(r.id) as total_rentals, SUM(r.total_bayar) as total_revenue
            FROM rentals r
            JOIN consoles c ON r.console_id = c.id
            WHERE r.status = 'selesai'
            GROUP BY c.jenis_ps
            ORDER BY total_rentals DESC
        ");
        return $stmt->fetchAll();
    }
}

class Damage {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT d.*, c.nomor as console_nomor 
            FROM damages d 
            JOIN consoles c ON d.console_id = c.id 
            ORDER BY d.tanggal DESC
        ");
        return $stmt->fetchAll();
    }

    public function create($consoleId, $level, $description) {
        $stmt = $this->pdo->prepare("
            INSERT INTO damages (console_id, level, description) 
            VALUES (:console_id, :level, :description)
        ");
        return $stmt->execute([
            'console_id' => $consoleId,
            'level' => $level,
            'description' => $description
        ]);
    }
}
?>