<?php

class Database
{
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "PortalLoker1";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal.");
        }
    }

    // Menampilkan seluruh data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    // Mengambil banyak data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        if (empty($where)) {
            return $this->show($tabel);
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE "
             . implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchAll();
    }

    // Mengambil satu data
    public function get($tabel, $where)
    {
        if (empty($where)) {
            return false;
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE "
             . implode(" AND ", $conditions)
             . " LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetch();
    }

    // Menghitung data berdasarkan kondisi
    public function countWhere($tabel, $where = [])
    {
        $values = [];

        $sql = "SELECT COUNT(*) FROM `$tabel`";

        if (!empty($where)) {
            $conditions = [];

            foreach ($where as $key => $value) {
                $conditions[] = "`$key` = ?";
                $values[] = $value;
            }

            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return (int) $query->fetchColumn();
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        if (empty($where)) {
            return 0;
        }

        try {
            $conditions = [];
            $values = [];

            foreach ($where as $key => $value) {
                $conditions[] = "`$key` = ?";
                $values[] = $value;
            }

            $sql = "DELETE FROM `$tabel` WHERE "
                 . implode(" AND ", $conditions);

            $query = $this->db->prepare($sql);
            $query->execute($values);

            return $query->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Menambahkan data
    public function insert($table, $data = [])
    {
        if (empty($data)) {
            return 0;
        }

        try {
            $columns = array_keys($data);
            $columnString = implode(
                ", ",
                array_map(function ($column) {
                    return "`$column`";
                }, $columns)
            );

            $placeholders = implode(
                ", ",
                array_fill(0, count($data), "?")
            );

            $sql = "INSERT INTO `$table` ($columnString)
                    VALUES ($placeholders)";

            $query = $this->db->prepare($sql);
            $query->execute(array_values($data));

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        if (empty($setvals) || empty($condition)) {
            return 0;
        }

        try {
            $set = [];
            $values = [];

            foreach ($setvals as $key => $value) {
                $set[] = "`$key` = ?";
                $values[] = $value;
            }

            $conditions = [];

            foreach ($condition as $key => $value) {
                $conditions[] = "`$key` = ?";
                $values[] = $value;
            }

            $sql = "UPDATE `$tabel` SET "
                 . implode(", ", $set)
                 . " WHERE "
                 . implode(" AND ", $conditions);

            $query = $this->db->prepare($sql);
            $query->execute($values);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // Menjalankan query SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}

if (!function_exists('e')) {
    // Mengamankan output HTML
    function e($value)
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    // Mengambil atau membuat CSRF token di session
    function csrf_token()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf_token')) {
    // Memverifikasi CSRF token dari form POST
    function verify_csrf_token($token)
    {
        if (empty($_SESSION['csrf_token']) || !is_string($token)) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('require_role')) {
    // Memastikan user login dan role di database sesuai
    function require_role($role, Database $db)
    {
        if (empty($_SESSION[$role]) || empty($_SESSION['user'])) {
            header("Location: ../login.php");
            exit;
        }

        $akun = $db->get("users", [
            "username" => $_SESSION['user']
        ]);

        if (!$akun || ($akun['role'] ?? '') !== $role) {
            unset($_SESSION[$role]);
            header("Location: ../login.php");
            exit;
        }

        return $akun;
    }
}
?>
