<?php
class User {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // METHOD BARU UNTUK REGISTRASI PENGGUNA BARU
    public function register($nama, $username, $password) {
        // Cek apakah username sudah digunakan
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            return false; // Username sudah ada
        }

        // Hash password dan simpan ke database dengan role 'user'
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (:nama, :username, :password, 'user')");
        return $stmt->execute(['nama' => $nama, 'username' => $username, 'password' => $hash]);
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
    }

    public function create($nama, $username, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (nama, username, password, role) VALUES (:nama, :username, :password, :role)");
        return $stmt->execute(['nama' => $nama, 'username' => $username, 'password' => $hash, 'role' => $role]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>