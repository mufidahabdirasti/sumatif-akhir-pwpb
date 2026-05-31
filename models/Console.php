<?php
class Console {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM consoles ORDER BY id ASC")->fetchAll();
    }

    public function getAvailable() {
        $stmt = $this->pdo->query("SELECT * FROM consoles WHERE status = 'available'");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM consoles WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function updateStatus($id, $status, $kondisi = null) {
        $sql = "UPDATE consoles SET status = :status";
        if ($kondisi !== null) $sql .= ", kondisi = :kondisi";
        $sql .= " WHERE id = :id";
        
        $params = ['status' => $status, 'id' => $id];
        if ($kondisi !== null) $params['kondisi'] = $kondisi;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function create($jenis_ps, $nomor, $harga, $kondisi, $image) {
        // Cek apakah nomor konsol sudah ada
        $stmt = $this->pdo->prepare("SELECT id FROM consoles WHERE nomor = :nomor");
        $stmt->execute(['nomor' => $nomor]);
        if ($stmt->fetch()) {
            return false; // Nomor seri sudah digunakan
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO consoles (jenis_ps, nomor, harga, kondisi, image, status) 
            VALUES (:jenis_ps, :nomor, :harga, :kondisi, :image, 'available')
        ");
        return $stmt->execute([
            'jenis_ps' => $jenis_ps,
            'nomor' => $nomor,
            'harga' => $harga,
            'kondisi' => $kondisi,
            'image' => $image
        ]);
    }
}
?>