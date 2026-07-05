<?php
/**
 * auth_process.php
 * Memproses form login: validasi server, prepared statement mysqli,
 * cek hash MD5, lalu set session & redirect berdasar role.
 */
require_once __DIR__ . '/includes/functions.php';
start_session();

// Hanya menerima POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . base_url("login.php"));
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// ---- Validasi server: field kosong ----
if ($username === '' || $password === '') {
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    $_SESSION['old_username'] = $username;
    header("Location: " . base_url("login.php"));
    exit;
}

// ---- Prepared statement mysqli (cegah SQL Injection) ----
global $koneksi;
$stmt = mysqli_prepare($koneksi, "SELECT id_user, username, password, role FROM users WHERE username = ?");
if (!$stmt) {
    $_SESSION['login_error'] = "Terjadi kesalahan sistem. Coba lagi.";
    header("Location: " . base_url("login.php"));
    exit;
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_array($res, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// ---- Cek kredensial (MD5). Pesan generik agar tidak membocorkan field mana yang salah. ----
$hash = md5($password);
if (!$user || !hash_equals($user['password'], $hash)) {
    $_SESSION['login_error'] = "Username atau password salah.";
    $_SESSION['old_username'] = $username;
    header("Location: " . base_url("login.php"));
    exit;
}

// ---- Berhasil: set session ----
session_regenerate_id(true);
$_SESSION['id_user']  = $user['id_user'];
$_SESSION['username']  = $user['username'];
$_SESSION['role']      = $user['role'];

// ---- Redirect berdasarkan role ----
if ($user['role'] === 'admin') {
    header("Location: " . base_url("admin/dashboard.php"));
} else {
    header("Location: " . base_url("studio.php"));
}
exit;
