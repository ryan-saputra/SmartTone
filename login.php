<?php
/**
 * login.php
 * Halaman login (Guest). Menampilkan error jika ada dari auth_process.
 */
require_once __DIR__ . '/includes/functions.php';
start_session();

// Jika sudah login, langsung arahkan.
if (is_logged_in()) {
    header("Location: " . base_url("index.php"));
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$pageTitle = 'Masuk';
include __DIR__ . '/includes/header.php';
?>

<section class="sstr-auth">
    <div class="sstr-auth__hero">
        <div>
            <span class="sstr-badge">VOCAL // STUDIO</span>
            <h1 style="margin-top:28px">Bidik nada<br>dengan presisi.</h1>
            <p>SmartTone menangkap frekuensi suara Anda secara real-time, mengubahnya jadi notasi nada, dan membiarkan Anda menggeser kunci backing track hingga ±3 semitone.</p>
        </div>
        <div class="sstr-status-grid" style="max-width:340px">
            <span class="sstr-badge sstr-badge--muted">REAL-TIME</span>
            <span class="sstr-badge sstr-badge--muted">PITCH DETECT</span>
            <span class="sstr-badge sstr-badge--muted">KEY SHIFT</span>
        </div>
    </div>

    <div class="sstr-auth__form-wrap">
        <div class="sstr-auth__form">
            <h2>Masuk ke Studio</h2>
            <p class="sstr-sub">Gunakan akun yang terdaftar untuk mulai berlatih.</p>

            <?php if ($error): ?>
                <div class="sstr-alert sstr-alert--danger" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form action="<?= base_url('auth_process.php') ?>" method="POST" autocomplete="off" novalidate>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="username">Username</label>
                    <input class="sstr-input" type="text" id="username" name="username"
                           placeholder="masukkan username"
                           value="<?= e($_SESSION['old_username'] ?? '') ?>"
                           required
                           oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="sstr-form-group">
                    <label class="sstr-label" for="password">Password</label>
                    <input class="sstr-input" type="password" id="password" name="password"
                           placeholder="masukkan password"
                           required
                           oninvalid="this.setCustomValidity('Kolom ini wajib diisi')"
                           oninput="this.setCustomValidity('')">
                </div>
                <button type="submit" class="sstr-btn sstr-btn--full">Masuk</button>
            </form>

            <div class="sstr-auth__hint">
                <strong>Akun demo:</strong><br>
                Admin — <code>admin / admin123</code><br>
                User — <code>user / user123</code>
            </div>
        </div>
    </div>
</section>

<?php
unset($_SESSION['old_username']);
include __DIR__ . '/includes/footer.php';
