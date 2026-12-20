<?php
// ====== SESSION & COOKIE ======
// Cookie sesi (PHPSESSID): berlaku 2 jam, hanya bisa dibaca server (HttpOnly),
// tidak ikut terkirim dari situs lain (SameSite=Lax), dan hanya lewat HTTPS bila situs memakai HTTPS.
session_set_cookie_params([
    'lifetime' => 7200,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_start();
date_default_timezone_set('Asia/Jakarta');

// ====== KONEKSI DATABASE ======
$DB_HOST = 'localhost';
$DB_NAME = 'studia_db';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

// ====== HELPER ======
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function bulan_pendek($n) {
    $b = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return $b[(int)$n];
}
function bulan_panjang($n) {
    $b = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    return $b[(int)$n];
}
function nama_hari($date) { // 'Senin'...'Minggu'
    $h = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'];
    return $h[(int)date('N', strtotime($date))];
}
function tgl_pendek($date) { // 05 Okt 2026
    $t = strtotime($date);
    return date('d', $t) . ' ' . bulan_pendek(date('n', $t)) . ' ' . date('Y', $t);
}
function tgl_panjang($date) { // Kamis, 3 Desember 2026
    $t = strtotime($date);
    return nama_hari($date) . ', ' . date('j', $t) . ' ' . bulan_panjang(date('n', $t)) . ' ' . date('Y', $t);
}

function require_login() {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function current_user() {
    global $pdo;
    // data login (users) digabung dengan data profil (profil_mahasiswa) yang disimpan terpisah
    $st = $pdo->prepare('SELECT u.*, COALESCE(p.nama_lengkap, \'\') AS nama_lengkap, COALESCE(p.nim, \'\') AS nim, COALESCE(p.alamat, \'\') AS alamat
                         FROM users u LEFT JOIN profil_mahasiswa p ON p.user_id = u.id WHERE u.id = ?');
    $st->execute([$_SESSION['user_id']]);
    $u = $st->fetch();
    if (!$u) { session_destroy(); header('Location: login.php'); exit; }
    return $u;
}
function avatar_letter($u) {
    $s = trim($u['nama_lengkap'] ?: $u['name']);
    return strtoupper(mb_substr($s, 0, 1));
}
