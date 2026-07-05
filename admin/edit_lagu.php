<?php
/**
 * admin/edit_lagu.php
 * Update: ubah judul/artis dan/atau ganti file MP3.
 */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

global $koneksi;

$id = (int)($_GET['id'] ?? 0);
$song = get_song($id);

if (!$song) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => "Lagu tidak ditemukan."];
    header("Location: " . base_url('admin/dashboard.php'));
    exit;
}

$error = null;
$title  = $song['title'];
$artist = $song['artist'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');

    if ($title === '' || $artist === '') {
        $error = "Judul dan artis wajib diisi.";
    } else {
        $hasNewFile = isset($_FILES['file_lagu']) && $_FILES['file_lagu']['error'] !== UPLOAD_ERR_NO_FILE;
        $newRelPath = $song['file_path'];

        if ($hasNewFile) {
            $file = $_FILES['file_lagu'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $max  = 5 * 1024 * 1024;

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = "Terjadi kesalahan saat upload (kode " . $file['error'] . ").";
            } elseif (!in_array($ext, ['mp3'])) {
                $error = "Hanya file .mp3 yang diperbolehkan.";
            } elseif ($file['size'] > $max) {
                $error = "Ukuran file melebihi 5MB.";
            } else {
                $namaBaru = uniqid('song_', true) . '.' . $ext;
                $newRelPath = 'assets/audio/' . $namaBaru;
                $absDir = __DIR__ . '/../assets/audio/';
                if (!is_dir($absDir)) mkdir($absDir, 0777, true);

                if (!move_uploaded_file($file['tmp_name'], $absDir . $namaBaru)) {
                    $error = "Gagal menyimpan file baru ke server.";
                }
            }
        }

        if (!$error) {
            $stmt = mysqli_prepare($koneksi, "UPDATE songs SET title=?, artist=?, file_path=? WHERE id_song=?");
            mysqli_stmt_bind_param($stmt, "sssi", $title, $artist, $newRelPath, $id);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($ok) {
                // hapus file lama jika diganti
                if ($hasNewFile && $song['file_path'] !== $newRelPath) {
                    $oldAbs = __DIR__ . '/../' . $song['file_path'];
                    if (is_file($oldAbs)) @unlink($oldAbs);
                }
                $_SESSION['flash'] = ['type' => 'success', 'msg' => "Lagu \"$title\" berhasil diperbarui."];
                header("Location: " . base_url('admin/dashboard.php'));
                exit;
            } else {
                $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
            }
        }
    }
}

$pageTitle = 'Ubah Lagu';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="sstr-shell" style="max-width:860px">
    <div class="sstr-pagehead">
        <div>
            <span class="sstr-badge">UPDATE // EDIT</span>
            <h1 style="margin-top:14px">Ubah Lagu</h1>
            <div class="sstr-pagehead__sub">Perbarui judul, artis, atau ganti file audio.</div>
        </div>
        <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-linkbtn">← Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="sstr-alert sstr-alert--danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="sstr-card">
        <div class="sstr-card__body">
            <form action="" method="POST" enctype="multipart/form-data" novalidate>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="title">Judul Lagu</label>
                    <input class="sstr-input" type="text" id="title" name="title"
                           value="<?= e($title) ?>" required
                           oninvalid="this.setCustomValidity('Kolom ini wajib diisi')" oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="artist">Artis</label>
                    <input class="sstr-input" type="text" id="artist" name="artist"
                           value="<?= e($artist) ?>" required
                           oninvalid="this.setCustomValidity('Kolom ini wajib diisi')" oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label">File Saat Ini</label>
                    <div class="sstr-chip"><?= e(basename($song['file_path'])) ?></div>
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="file_lagu">Ganti File (opsional, .mp3 maks 5MB)</label>
                    <input class="sstr-input" type="file" id="file_lagu" name="file_lagu" accept=".mp3,audio/mpeg">
                </div>
                <div class="sstr-controls" style="margin-top:var(--space-sm)">
                    <button type="submit" class="sstr-btn sstr-btn--primary-accent">Simpan Perubahan</button>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-btn sstr-btn--ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
