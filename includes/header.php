<?php
/**
 * includes/header.php
 * SSTR Industrial Dark - shared document head + navigation bar.
 * Set $pageTitle sebelum include.
 */
require_once __DIR__ . '/functions.php';
start_session();

$pageTitle = $pageTitle ?? 'SmartTone';
$activeNav = $activeNav ?? '';
$isDark    = is_dark_mode();
$role      = $_SESSION['role'] ?? null;
$username  = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0C0C0C">
    <title><?= e($pageTitle) ?> — SmartTone</title>

    <!-- Bootstrap 5 (grid + komponen responsif) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Space Grotesk = alternatif gratis terdekat untuk ABC Monument Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="<?= $isDark ? 'dark-mode' : '' ?>">

<nav class="sstr-nav">
    <div class="sstr-nav__inner">
        <a class="sstr-brand" href="<?= base_url('index.php') ?>">
            <span class="sstr-brand__mark"></span>
            <span class="sstr-brand__name">Smart<span class="text-primary">Tone</span></span>
        </a>

        <button class="sstr-nav__burger" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sstrNavLinks">
            <span></span><span></span><span></span>
        </button>

        <div class="sstr-nav__links" id="sstrNavLinks">
            <?php if (is_logged_in()): ?>
                <?php if ($role === 'admin'): ?>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="sstr-nav__link <?= $activeNav === 'dashboard' ? 'is-active' : '' ?>">Dashboard</a>
                    <a href="<?= base_url('admin/tambah_lagu.php') ?>" class="sstr-nav__link <?= $activeNav === 'tambah' ? 'is-active' : '' ?>">Tambah Lagu</a>
                <?php else: ?>
                    <a href="<?= base_url('studio.php') ?>" class="sstr-nav__link <?= $activeNav === 'studio' ? 'is-active' : '' ?>">Studio</a>
                <?php endif; ?>

                <a href="<?= base_url('theme.php') ?>" class="sstr-nav__toggle" title="Ganti tema">
                    <?= $isDark ? 'Light' : 'Dark' ?>
                </a>

                <div class="sstr-nav__user">
                    <span class="sstr-chip"><?= e($username) ?></span>
                    <a href="<?= base_url('logout.php') ?>" class="sstr-btn sstr-btn--ghost sstr-btn--sm">Keluar</a>
                </div>
            <?php else: ?>
                <a href="<?= base_url('theme.php') ?>" class="sstr-nav__toggle" title="Ganti tema">
                    <?= $isDark ? 'Light' : 'Dark' ?>
                </a>
                <a href="<?= base_url('login.php') ?>" class="sstr-btn sstr-btn--sm">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
