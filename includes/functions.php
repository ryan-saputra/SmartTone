<?php
/**
 * includes/functions.php
 * Kumpulan fungsi murni (prosedural) untuk SmartTone.
 */

require_once __DIR__ . '/../config/koneksi.php';

/**
 * Pastikan session sudah dimulai (aman dipanggil berulang).
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Cek apakah user sudah login.
 */
function is_logged_in(): bool
{
    start_session();
    return isset($_SESSION['id_user']);
}

/**
 * Wajib login. Jika belum, redirect ke login.php.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: " . base_url("login.php"));
        exit;
    }
}

/**
 * Wajib role admin. Jika bukan, redirect ke studio.php.
 */
function require_admin(): void
{
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: " . base_url("studio.php"));
        exit;
    }
}

/**
 * Hitung URL absolut relatif terhadap root proyek.
 * Mendukung deployment di subfolder.
 */
function base_url(string $path = ''): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $root   = rtrim($script, '/');

    // Jika berada di dalam folder admin/, naik satu tingkat
    if (preg_match('#/admin$#', $root)) {
        $root = substr($root, 0, -strlen('/admin'));
    }

    $root = ($root === '' || $root === '/') ? '' : $root;
    return $root . '/' . ltrim($path, '/');
}

/**
 * Sanitasi input teks untuk ditampilkan (mencegah XSS).
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitasi input teks untuk query (cadangan, utamanya pakai prepared statement).
 */
function sanitasi_input(mysqli $koneksi, string $value): string
{
    return mysqli_real_escape_string($koneksi, trim($value));
}

/**
 * Baca preferensi tema dari cookie dark_mode.
 */
function is_dark_mode(): bool
{
    return isset($_COOKIE['dark_mode']) && $_COOKIE['dark_mode'] === "1";
}

/**
 * Set / hapus cookie dark_mode.
 */
function set_dark_mode(bool $dark): void
{
    if ($dark) {
        setcookie("dark_mode", "1", time() + (86400 * 30), "/");
    } else {
        setcookie("dark_mode", "0", time() - 3600, "/");
        setcookie("dark_mode", "0", time() + (86400 * 30), "/");
    }
}

/**
 * Ambil semua lagu, urut terbaru di atas.
 */
function get_all_songs(): array
{
    global $koneksi;
    $sql  = "SELECT * FROM songs ORDER BY created_at DESC";
    $res  = mysqli_query($koneksi, $sql);
    $rows = [];
    if ($res) {
        while ($row = mysqli_fetch_array($res, MYSQLI_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Ambil satu lagu berdasarkan id.
 */
function get_song(int $id_song): ?array
{
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM songs WHERE id_song = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_song);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

/**
 * Format ukuran file menjadi label yang mudah dibaca.
 */
function format_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }
    return $bytes . ' B';
}
