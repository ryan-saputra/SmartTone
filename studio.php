<?php
/**
 * studio.php
 * Studio Vokal Interaktif: deteksi nada real-time + key transposition.
 * Akses: wajib login (semua role).
 */
require_once __DIR__ . '/includes/functions.php';
require_login();

$songs = get_all_songs();

$pageTitle = 'Studio Vokal';
$activeNav = 'studio';
include __DIR__ . '/includes/header.php';
?>

<div class="sstr-shell">
    <div class="sstr-pagehead">
        <div>
            <span class="sstr-badge">STUDIO // LIVE</span>
            <h1 style="margin-top:14px">Studio Vokal</h1>
            <div class="sstr-pagehead__sub">Bidik nada suara Anda secara real-time dan sesuaikan kunci backing track.</div>
        </div>
    </div>

    <div class="sstr-studio">
        <!-- ============ KIRI: Deteksi nada ============ -->
        <section class="sstr-card sstr-card--flush">
            <div class="sstr-card__head">
                <span class="sstr-card__title">Pitch Detector</span>
                <span id="micState" class="sstr-badge sstr-badge--muted">MIC OFF</span>
            </div>
            <div class="sstr-card__body">
                <div class="sstr-note">
                    <div class="sstr-note__label">NADA TERDETEKSI</div>
                    <div class="sstr-note__value" id="noteValue">—</div>
                    <div class="sstr-note__hz" id="noteHz">0.0 Hz</div>
                </div>

                <div class="sstr-meter">
                    <div class="sstr-meter__fill" id="micMeter"></div>
                </div>

                <div class="sstr-controls" style="margin-top:var(--space-sm)">
                    <button id="micToggle" class="sstr-btn sstr-btn--primary-accent">Mulai Deteksi</button>
                    <button id="micStop" class="sstr-btn sstr-btn--ghost">Stop</button>
                </div>

                <div id="mic-error" class="sstr-alert sstr-alert--danger" role="alert" style="display:none;margin-top:var(--space-sm)"></div>

                <hr class="sstr-divider">
                <div class="sstr-status-grid">
                    <div><span class="sstr-badge sstr-badge--muted" id="noteOctave">OKTAVE —</span></div>
                    <div><span class="sstr-badge sstr-badge--muted" id="noteCents">CENTS 0</span></div>
                    <div><span class="sstr-badge sstr-badge--muted" id="noteAccuracy">AKURASI —</span></div>
                </div>
            </div>
        </section>

        <!-- ============ KANAN: Backing track + key shift ============ -->
        <section class="sstr-stack">
            <div class="sstr-card sstr-card--flush">
                <div class="sstr-card__head">
                    <span class="sstr-card__title">Backing Track</span>
                    <span id="trackState" class="sstr-badge sstr-badge--muted">STOPPED</span>
                </div>
                <div class="sstr-card__body">
                    <?php if (empty($songs)): ?>
                        <div class="sstr-empty">
                            <p>Belum ada backing track.</p>
                            <a class="sstr-linkbtn" href="<?= base_url('admin/tambah_lagu.php') ?>">Tambah lagu pertama Anda →</a>
                        </div>
                    <?php else: ?>
                        <ul class="sstr-tracklist" id="trackList">
                            <?php foreach ($songs as $i => $s): ?>
                                <li>
                                    <span>
                                        <span class="sstr-tracklist__title"><?= e($s['title']) ?></span><br>
                                        <span class="sstr-tracklist__artist"><?= e($s['artist']) ?></span>
                                    </span>
                                    <button class="sstr-linkbtn track-pick"
                                            data-path="<?= e($s['file_path']) ?>"
                                            data-title="<?= e($s['title']) ?>"
                                            data-artist="<?= e($s['artist']) ?>">
                                        Pilih →
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <hr class="sstr-divider">

                    <div id="nowPlaying" class="sstr-chip">Belum ada track dipilih</div>

                    <div class="sstr-progress" style="margin-top:var(--space-sm)">
                        <div class="sstr-progress__bar" id="trackProgress"></div>
                    </div>

                    <div class="sstr-controls" style="margin-top:var(--space-sm)">
                        <button id="playBtn" class="sstr-btn" disabled>Putar</button>
                        <button id="pauseBtn" class="sstr-btn sstr-btn--ghost" disabled>Jeda</button>
                        <button id="stopBtn" class="sstr-btn sstr-btn--ghost" disabled>Stop</button>
                    </div>

                    <div id="track-error" class="sstr-alert sstr-alert--danger" role="alert" style="display:none;margin-top:var(--space-sm)"></div>
                </div>
            </div>

            <!-- Key transposition -->
            <div class="sstr-card">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="sstr-card__title">Key Transposition</span>
                    <span id="keyValue" class="sstr-badge">0</span>
                </div>
                <p class="text-muted" style="font-size:13px;margin:.5rem 0 1rem">Geser untuk menyesuaikan nada dasar lagu ke rentang vokal Anda (±3 semitone).</p>

                <input type="range" min="-3" max="3" step="1" value="0" class="sstr-keyslider" id="keySlider">
                <div class="sstr-key-labels">
                    <span>-3</span><span>-2</span><span>-1</span><span>0</span><span>+1</span><span>+2</span><span>+3</span>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Data lagu untuk JS -->
<script id="songData" type="application/json"><?= json_encode($songs) ?></script>
<script src="<?= base_url('assets/js/pitch-shifter.js') ?>"></script>
<script src="<?= base_url('assets/js/pitch-detector.js') ?>"></script>

<?php include __DIR__ . '/includes/footer.php'; ?>
