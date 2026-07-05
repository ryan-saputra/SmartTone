/* =====================================================================
   pitch-shifter.js
   Backing track player dengan Key Transposition via Web Audio API.
   Memakai AudioBufferSourceNode.detune (cents) agar durasi lagu tidak
   berubah signifikan - cocok untuk latihan vokal.
   ===================================================================== */
(function () {
    'use strict';

    let ctx = null;
    let currentSource = null;
    let currentBuffer = null;
    let bufferCache = {};

    let state = 'stopped';      // stopped | playing | paused
    let offset = 0;             // posisi pemutaran (detik)
    let startedAt = 0;          // ctx.currentTime saat start
    let currentDetune = 0;      // cents aktif
    let selectedTrack = null;   // { path, title, artist }
    let rafId = null;

    const els = {
        play:        document.getElementById('playBtn'),
        pause:       document.getElementById('pauseBtn'),
        stop:        document.getElementById('stopBtn'),
        slider:      document.getElementById('keySlider'),
        keyVal:      document.getElementById('keyValue'),
        progress:    document.getElementById('trackProgress'),
        nowPlaying:  document.getElementById('nowPlaying'),
        trackState:  document.getElementById('trackState'),
        trackError:  document.getElementById('track-error'),
        picks:       document.querySelectorAll('.track-pick'),
    };

    function ensureCtx() {
        if (!ctx) {
            ctx = new (window.AudioContext || window.webkitAudioContext)();
        }
        if (ctx.state === 'suspended') ctx.resume();
        return ctx;
    }

    function showError(msg) {
        if (!els.trackError) return;
        els.trackError.textContent = msg;
        els.trackError.style.display = 'block';
    }
    function clearError() {
        if (els.trackError) els.trackError.style.display = 'none';
    }

    function setState(s) {
        state = s;
        const label = { stopped: 'STOPPED', playing: 'PLAYING', paused: 'PAUSED' }[s] || s.toUpperCase();
        if (els.trackState) els.trackState.textContent = label;
        if (els.play)   els.play.disabled   = (s === 'playing' || !selectedTrack);
        if (els.pause)  els.pause.disabled = (s !== 'playing');
        if (els.stop)   els.stop.disabled  = (s === 'stopped');
    }

    async function loadBuffer(path) {
        if (bufferCache[path]) return bufferCache[path];
        const res = await fetch(path);
        if (!res.ok) throw new Error('File audio tidak ditemukan (' + res.status + ').');
        const arr = await res.arrayBuffer();
        const buf = await ctx.decodeAudioData(arr);
        bufferCache[path] = buf;
        return buf;
    }

    function spawnSource() {
        const src = ctx.createBufferSource();
        src.buffer = currentBuffer;
        src.detune.value = currentDetune;
        src.connect(ctx.destination);
        src.onended = function () {
            if (state === 'playing') {
                // pemutaran selesai natural
                cancelAnimationFrame(rafId);
                offset = 0;
                setState('stopped');
                if (els.progress) els.progress.style.width = '0%';
            }
        };
        return src;
    }

    async function play() {
        if (!selectedTrack) {
            showError('Pilih backing track terlebih dahulu.');
            return;
        }
        clearError();
        try {
            ensureCtx();
            if (!currentBuffer || currentBuffer._path !== selectedTrack.path) {
                currentBuffer = await loadBuffer(selectedTrack.path);
                currentBuffer._path = selectedTrack.path;
            }
            currentSource = spawnSource();
            const at = Math.min(offset, currentBuffer.duration - 0.05);
            currentSource.start(0, at < 0 ? 0 : at);
            startedAt = ctx.currentTime - at;
            setState('playing');
            tick();
        } catch (err) {
            console.error(err);
            showError('Gagal memuat audio: ' + err.message);
            setState('stopped');
        }
    }

    function pause() {
        if (state !== 'playing' || !currentSource) return;
        offset = ctx.currentTime - startedAt;
        try { currentSource.onended = null; currentSource.stop(); } catch (e) {}
        currentSource = null;
        cancelAnimationFrame(rafId);
        setState('paused');
    }

    function stop() {
        if (currentSource) {
            try { currentSource.onended = null; currentSource.stop(); } catch (e) {}
            currentSource = null;
        }
        cancelAnimationFrame(rafId);
        offset = 0;
        if (els.progress) els.progress.style.width = '0%';
        setState('stopped');
    }

    function tick() {
        cancelAnimationFrame(rafId);
        rafId = requestAnimationFrame(tick);
        if (state !== 'playing' || !currentBuffer) return;
        let elapsed = ctx.currentTime - startedAt;
        if (elapsed >= currentBuffer.duration) elapsed = currentBuffer.duration;
        const pct = (elapsed / currentBuffer.duration) * 100;
        if (els.progress) els.progress.style.width = pct + '%';
    }

    function selectTrack(track) {
        stop();
        selectedTrack = track;
        currentBuffer = null;
        offset = 0;
        if (els.nowPlaying) {
            els.nowPlaying.textContent = track.title + ' — ' + track.artist;
        }
        if (els.play) els.play.disabled = false;
        clearError();
    }

    function bind() {
        if (els.picks) {
            els.picks.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    selectTrack({
                        path:   btn.getAttribute('data-path'),
                        title:  btn.getAttribute('data-title'),
                        artist: btn.getAttribute('data-artist'),
                    });
                    els.picks.forEach(function (b) { b.textContent = 'Pilih →'; });
                    btn.textContent = 'Aktif ✓';
                });
            });
        }

        if (els.play)  els.play.addEventListener('click', play);
        if (els.pause) els.pause.addEventListener('click', pause);
        if (els.stop)  els.stop.addEventListener('click', stop);

        if (els.slider) {
            els.slider.addEventListener('input', function () {
                const semitone = parseInt(this.value, 10) || 0;
                currentDetune = semitone * 100;
                if (els.keyVal) els.keyVal.textContent = (semitone > 0 ? '+' : '') + semitone;
                if (currentSource) currentSource.detune.value = currentDetune;
            });
        }
    }

    document.addEventListener('DOMContentLoaded', bind);
})();
