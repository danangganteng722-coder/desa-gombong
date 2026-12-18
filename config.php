<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

$docroot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
$dir     = str_replace('\\', '/', __DIR__);
define('BASE_URL', rtrim(str_replace($docroot, '', $dir), '/'));
define('PER_HALAMAN', 6);

class Database
{
    private $host   = 'sql102.infinityfree.com';
    private $user   = 'if0_43721840';
    private $pass   = 'mhddanang10';
    private $dbname = 'if0_43721840_desagombong';
    private $pdo;

    public function __construct()
    {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->user,
                $this->pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die('Koneksi database gagal. Periksa pengaturan di config.php.');
        }
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

   
    public function getAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    
    public function getOne($sql, $params = [])
    {
        $row = $this->query($sql, $params)->fetch();
        return $row ?: null;
    }

    
    public function execute($sql, $params = [])
    {
        return $this->query($sql, $params)->rowCount();
    }

    
    public function insert($sql, $params = [])
    {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }
}

$db = new Database();

/* ---------- Fungsi bantu ---------- */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header('Location: ' . $url); exit; }

function flash($type = null, $msg = null)
{
    if ($msg !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; return null; }
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}

function is_admin() { return isset($_SESSION['admin']); }

function require_admin()
{
    if (!is_admin()) {
        flash('warning', 'Silakan login terlebih dahulu.');
        redirect(BASE_URL . '/login.php');
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check()
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Muat ulang halaman.');
    }
}

function tanggal_id($datetime)
{
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($datetime);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function ringkas($teks, $n = 120)
{
    $teks = trim(strip_tags($teks));
    return mb_strlen($teks) > $n ? mb_substr($teks, 0, $n) . '...' : $teks;
}
