<?php
/**
 * admin/hapus_lagu.php
 * Delete: konfirmasi hapus, lalu unlink file fisik + DELETE record.
 * GET  -> tampilkan halaman konfirmasi (POST form).
 * POST -> eksekusi penghapusan.
 */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

global $koneksi;

$id   = (int)($_REQUEST['id'] ?? 0);
$song = get_song($id);

if (!$song) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Lagu tidak ditemukan."];
    header("Location: " . base_url('admin/dashboard.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $absPath = __DIR__ . '/../' . $song['file_path'];
    $fileDeleted = false;
    if (is_file($absPath)) {
        $fileDeleted = @unlink($absPath);
    } else {
        $fileDeleted = true; // file sudah tidak ada, anggap sukses
    }

    $stmt = mysqli_prepare($koneksi, "DELETE FROM songs WHERE id_song = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Lagu \"{$song['title']}\" berhasil dihapus."];
    } else {
        $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Gagal menghapus data: " . mysqli_error($koneksi)];
    }
    header("Location: " . base_url('admin/dashboard.php'));
    exit;
}

$pageTitle = 'Hapus Lagu';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="sstr-shell" style="max-width:760px">
    <div class="sstr-pagehead">
        <div>
            <span class="sstr-badge sstr-badge--error">DELETE // CONFIRM</span>
            <h1 style="margin-top:14px">Hapus Lagu</h1>
            <div class="sstr-pagehead__sub">Tindakan ini tidak dapat dibatalkan.</div>
        </div>
        <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-linkbtn">← Batal</a>
    </div>

    <div class="sstr-card">
        <div class="sstr-card__body">
            <p style="font-size:18px">Anda akan menghapus lagu berikut:</p>
            <div class="sstr-status-grid" style="margin:var(--space-sm) 0">
                <span class="sstr-badge sstr-badge--muted">JUDUL: <?= e($song['title']) ?></span>
                <span class="sstr-badge sstr-badge--muted">ARTIS: <?= e($song['artist']) ?></span>
                <span class="sstr-badge sstr-badge--muted">FILE: <?= e(basename($song['file_path'])) ?></span>
            </div>
            <p class="text-muted" style="font-size:13.6px">File audio fisik pada <code>assets/audio/</code> dan data di database akan ikut terhapus.</p>

            <form action="" method="POST">
                <input type="hidden" name="id" value="<?= (int)$id ?>">
                <div class="sstr-controls" style="margin-top:var(--space-sm)">
                    <button type="submit" class="sstr-btn sstr-btn--danger">Ya, Hapus Permanen</button>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-btn sstr-btn--ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
