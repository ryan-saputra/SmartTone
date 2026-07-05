<?php
/**
 * theme.php
 * Toggle cookie dark_mode (preferensi tampilan) lalu kembali ke halaman asal.
 */
require_once __DIR__ . '/includes/functions.php';
start_session();

$next = is_dark_mode() ? false : true;
set_dark_mode($next);

$back = $_SERVER['HTTP_REFERER'] ?? base_url('index.php');
header("Location: " . $back);
exit;
