<?php
/**
 * Class Database (MySQLi) - bertanggung jawab atas koneksi dan operasi data.
 * Semua operasi yang menerima input memakai PREPARED STATEMENT.
 * Konfigurasi koneksi dipisahkan ke ../config.php.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';   // menyediakan variabel $config

        // Error mysqli dilempar sebagai exception (perilaku sama di PHP 8.0 maupun 8.1+)
        mysqli_report(MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());   // detail hanya masuk log, tidak ditampilkan ke pengguna
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Hanya untuk SQL statis tanpa input pengguna. */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** READ: seluruh data user. */
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** READ: satu user berdasarkan id, atau null jika tidak ada. */
    public function getUserById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /**
     * CREATE (dipakai halaman Tambah Pengguna). Sejak Praktikum 11 kolom password_hash wajib diisi,
     * jadi parameter $passwordHash (hasil password_hash) ikut disimpan. Role selalu "user".
     * Melempar mysqli_sql_exception jika gagal (mis. email duplikat).
     */
    public function insertUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** UPDATE. */
    public function updateUser($id, $nama, $email)
    {
        $stmt = $this->conn->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $email, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** UPDATE password (hash) milik satu user. */
    public function updateUserPassword($id, $passwordHash)
    {
        $stmt = $this->conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->bind_param("si", $passwordHash, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** DELETE. Mengembalikan true jika ada baris yang terhapus. */
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $terhapus = $stmt->affected_rows > 0;
        $stmt->close();
        return $terhapus;
    }

    /* ================= PRAKTIKUM 11: AUTENTIKASI ================= */

    /** Mencari user (termasuk password_hash dan role) berdasarkan email, atau null jika tidak ada. */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $row;
    }

    /** Registrasi publik. Role dikunci "user" di sini sehingga tidak bisa dipilih dari form. */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** Daftar user beserta role untuk halaman admin (password_hash tidak ikut diambil). */
    public function getAllUsersWithRole()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** True jika exception disebabkan nilai UNIQUE duplikat (kode MySQL 1062). */
    public static function isDuplicate($e)
    {
        return $e instanceof mysqli_sql_exception && (int) $e->getCode() === 1062;
    }

    public function close()
    {
        $this->conn->close();
    }
}
