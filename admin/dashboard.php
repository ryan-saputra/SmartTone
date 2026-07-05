<?php
/**
 * admin/dashboard.php
 * Read: daftar seluruh lagu (backing track).
 */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$songs = get_all_songs();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = 'Dashboard Lagu';
$activeNav = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="sstr-shell">
    <div class="sstr-pagehead">
        <div>
            <span class="sstr-badge">ADMIN // MANAGE</span>
            <h1 style="margin-top:14px">Manajemen Lagu</h1>
            <div class="sstr-pagehead__sub">Kelola backing track latihan vokal.</div>
        </div>
        <a href="<?= base_url('admin/tambah_lagu.php') ?>" class="sstr-btn sstr-btn--primary-accent">+ Tambah Lagu</a>
    </div>

    <?php if ($flash): ?>
        <div class="sstr-alert sstr-alert--<?= $flash['type'] ?? 'success' ?>" role="alert"><?= e($flash['msg']) ?></div>
    <?php endif; ?>

    <div class="sstr-stat-grid">
        <div class="sstr-stat">
            <div class="sstr-stat__label">Total Lagu</div>
            <div class="sstr-stat__value"><?= count($songs) ?></div>
        </div>
        <div class="sstr-stat">
            <div class="sstr-stat__label">Role Aktif</div>
            <div class="sstr-stat__value">Admin</div>
        </div>
        <div class="sstr-stat">
            <div class="sstr-stat__label">Penyimpanan</div>
            <div class="sstr-stat__value">assets/audio/</div>
        </div>
    </div>

    <div class="sstr-table-wrap">
        <table class="sstr-table">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Judul</th>
                    <th>Artis</th>
                    <th>File</th>
                    <th style="width:220px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($songs)): ?>
                    <tr>
                        <td colspan="5">
                            <div class="sstr-empty">
                                <p>Belum ada lagu tersimpan.</p>
                                <a class="sstr-linkbtn" href="<?= base_url('admin/tambah_lagu.php') ?>">Tambah lagu pertama →</a>
                            </div>
                        </td>
                    </tr>
                <?php else: $no = 1; foreach ($songs as $s): ?>
                    <tr>
                        <td class="text-muted"><?= $no++ ?></td>
                        <td><?= e($s['title']) ?></td>
                        <td class="text-muted"><?= e($s['artist']) ?></td>
                        <td class="text-muted" style="font-size:12px"><?= e($s['file_path']) ?></td>
                        <td>
                            <div class="sstr-row-actions">
                                <a href="<?= base_url('admin/edit_lagu.php?id=' . (int)$s['id_song']) ?>" class="sstr-btn sstr-btn--ghost sstr-btn--sm">Ubah</a>
                                <a href="<?= base_url('admin/hapus_lagu.php?id=' . (int)$s['id_song']) ?>" class="sstr-btn sstr-btn--ghost sstr-btn--sm sstr-btn--danger"
                                   onclick="return confirm('Hapus lagu &quot;<?= e($s['title']) ?>&quot;? File audio juga akan dihapus.')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
