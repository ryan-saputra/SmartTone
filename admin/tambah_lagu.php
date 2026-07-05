<?php
/**
 * admin/tambah_lagu.php
 * Create: tambah lagu baru + upload file MP3 (maks 5MB).
 */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

global $koneksi;
$error  = null;
$old    = ['title' => '', 'artist' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $old    = ['title' => $title, 'artist' => $artist];

    // Validasi field kosong
    if ($title === '' || $artist === '') {
        $error = "Judul dan artis wajib diisi.";
    } elseif (!isset($_FILES['file_lagu']) || $_FILES['file_lagu']['error'] === UPLOAD_ERR_NO_FILE) {
        $error = "File MP3 wajib diunggah.";
    } else {
        $file     = $_FILES['file_lagu'];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $maxSize  = 5 * 1024 * 1024; // 5MB
        $allowed  = ['mp3'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = "Terjadi kesalahan saat upload (kode " . $file['error'] . ").";
        } elseif (!in_array($ext, $allowed)) {
            $error = "Hanya file .mp3 yang diperbolehkan.";
        } elseif ($file['size'] > $maxSize) {
            $error = "Ukuran file melebihi 5MB.";
        } else {
            // nama unik agar tidak bentrok
            $namaBaru = uniqid('song_', true) . '.' . $ext;
            $relPath  = 'assets/audio/' . $namaBaru;
            $absDir   = __DIR__ . '/../assets/audio/';
            if (!is_dir($absDir)) {
                mkdir($absDir, 0777, true);
            }

            if (!move_uploaded_file($file['tmp_name'], $absDir . $namaBaru)) {
                $error = "Gagal menyimpan file ke server.";
            } else {
                $stmt = mysqli_prepare($koneksi, "INSERT INTO songs (title, artist, file_path) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $title, $artist, $relPath);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if ($ok) {
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => "Lagu \"$title\" berhasil ditambahkan."];
                    header("Location: " . base_url('admin/dashboard.php'));
                    exit;
                } else {
                    $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
                    // bersihkan file fisik yang sudah ter-upload
                    @unlink($absDir . $namaBaru);
                }
            }
        }
    }
}

$pageTitle = 'Tambah Lagu';
$activeNav = 'tambah';
include __DIR__ . '/../includes/header.php';
?>

<div class="sstr-shell" style="max-width:860px">
    <div class="sstr-pagehead">
        <div>
            <span class="sstr-badge">CREATE // NEW</span>
            <h1 style="margin-top:14px">Tambah Lagu</h1>
            <div class="sstr-pagehead__sub">Unggah backing track baru (MP3, maks 5MB).</div>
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
                           value="<?= e($old['title']) ?>" placeholder="mis. Vocal Warmup"
                           required oninvalid="this.setCustomValidity('Kolom ini wajib diisi')" oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="artist">Artis</label>
                    <input class="sstr-input" type="text" id="artist" name="artist"
                           value="<?= e($old['artist']) ?>" placeholder="mis. SmartTone"
                           required oninvalid="this.setCustomValidity('Kolom ini wajib diisi')" oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="file_lagu">File Audio (.mp3, maks 5MB)</label>
                    <input class="sstr-input" type="file" id="file_lagu" name="file_lagu"
                           accept=".mp3,audio/mpeg" required
                           oninvalid="this.setCustomValidity('Pilih file MP3')" oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-controls" style="margin-top:var(--space-sm)">
                    <button type="submit" class="sstr-btn sstr-btn--primary-accent">Simpan Lagu</button>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-btn sstr-btn--ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
