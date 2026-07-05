<?php
/**
 * index.php
 * Router sederhana: arahkan user sesuai status session & role.
 */
require_once __DIR__ . '/includes/functions.php';
start_session();

if (!is_logged_in()) {
    header("Location: " . base_url("login.php"));
    exit;
}

if (($_SESSION['role'] ?? '') === 'admin') {
    header("Location: " . base_url("admin/dashboard.php"));
} else {
    header("Location: " . base_url("studio.php"));
}
exit;
