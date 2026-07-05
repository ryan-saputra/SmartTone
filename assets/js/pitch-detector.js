/* =====================================================================
   pitch-detector.js
   Real-time pitch detection via Web Audio API + autokorelasi.
   Menangkap mikrofon, menghitung frekuensi dasar, lalu mengubahnya
   menjadi notasi nada (C..B) + oktaf + cents (akurasi).
   ===================================================================== */
(function () {
    'use strict';

    var NOTE_STRINGS = ["C", "C#", "D", "D#", "E", "F", "F#", "G", "G#", "A", "A#", "B"];

    var els = {
        toggle:   document.getElementById('micToggle'),
        stop:     document.getElementById('micStop'),
        note:     document.getElementById('noteValue'),
        hz:       document.getElementById('noteHz'),
        meter:    document.getElementById('micMeter'),
        state:    document.getElementById('micState'),
        octave:   document.getElementById('noteOctave'),
        cents:    document.getElementById('noteCents'),
        accuracy: document.getElementById('noteAccuracy'),
        error:    document.getElementById('mic-error'),
    };

    var ctx = null, analyser = null, stream = null, rafId = null, running = false;
    var buf = null, lastDetect = 0, throttle = 90;

    function showError(msg) {
        if (!els.error) return;
        els.error.textContent = msg;
        els.error.style.display = 'block';
    }
    function clearError() { if (els.error) els.error.style.display = 'none'; }

    function setState(label, on) {
        if (els.state) els.state.textContent = label;
        if (els.note) els.note.classList.toggle('is-on', !!on);
    }

    // --- Autokorelasi: cari frekuensi dasar dari waveform ---
    function autoCorrelate(buf, sampleRate) {
        var SIZE = buf.length, rms = 0, i, j;
        for (i = 0; i < SIZE; i++) { var v = buf[i]; rms += v * v; }
        rms = Math.sqrt(rms / SIZE);
        if (rms < 0.01) return { freq: -1, rms: rms };

        // potong bagian hening di tepi
        var r1 = 0, r2 = SIZE - 1, thres = 0.2;
        for (i = 0; i < SIZE / 2; i++) if (Math.abs(buf[i]) < thres) { r1 = i; break; }
        for (i = 1; i < SIZE / 2; i++) if (Math.abs(buf[SIZE - i]) < thres) { r2 = SIZE - i; break; }
        var sub = buf.subarray(r1, r2);
        var N = sub.length;
        if (N < 8) return { freq: -1, rms: rms };

        var c = new Float32Array(N);
        for (i = 0; i < N; i++) {
            var sum = 0;
            for (j = 0; j < N - i; j++) sum += sub[j] * sub[j + i];
            c[i] = sum;
        }

        var d = 0;
        while (d < N - 1 && c[d] > c[d + 1]) d++;
        var maxval = -1, maxpos = -1;
        for (i = d; i < N; i++) {
            if (c[i] > maxval) { maxval = c[i]; maxpos = i; }
        }
        var T0 = maxpos;
        if (T0 <= 0) return { freq: -1, rms: rms };

        // interpolasi parabolik untuk presisi
        var x1 = c[T0 - 1] || 0, x2 = c[T0], x3 = c[T0 + 1] || 0;
        var a = (x1 + x3 - 2 * x2) / 2, b = (x3 - x1) / 2;
        if (a) T0 = T0 - b / (2 * a);

        var freq = sampleRate / T0;
        if (freq < 50 || freq > 5000) return { freq: -1, rms: rms };
        return { freq: freq, rms: rms };
    }

    function freqToNote(freq) {
        var noteNum = 12 * (Math.log(freq / 440) / Math.log(2)) + 69;
        var rounded = Math.round(noteNum);
        var cents = Math.round((noteNum - rounded) * 100);
        var name = NOTE_STRINGS[((rounded % 12) + 12) % 12];
        var octave = Math.floor(rounded / 12) - 1;
        return { name: name, octave: octave, cents: cents, noteNum: rounded };
    }

    function loop(ts) {
        rafId = requestAnimationFrame(loop);
        if (!running || !analyser) return;

        analyser.getFloatTimeDomainData(buf);

        // meter (level) tiap frame
        var rms = 0;
        for (var i = 0; i < buf.length; i++) rms += buf[i] * buf[i];
        rms = Math.sqrt(rms / buf.length);
        if (els.meter) els.meter.style.width = Math.min(100, rms * 400) + '%';

        // deteksi nada di-throttle agar ringan
        if (ts - lastDetect < throttle) return;
        lastDetect = ts;

        var res = autoCorrelate(buf, ctx.sampleRate);
        if (res.freq < 0) {
            if (els.note) els.note.textContent = '—';
            if (els.note) els.note.classList.remove('is-on');
            if (els.hz) els.hz.textContent = '0.0 Hz';
            setState('LISTENING', false);
            return;
        }

        var n = freqToNote(res.freq);
        if (els.note) {
            els.note.textContent = n.name;
            els.note.classList.add('is-on');
        }
        if (els.hz) els.hz.textContent = res.freq.toFixed(1) + ' Hz';
        if (els.octave) els.octave.textContent = 'OKTAVE ' + n.octave;
        if (els.cents) {
            var sign = n.cents > 0 ? '+' : '';
            els.cents.textContent = 'CENTS ' + sign + n.cents;
        }
        if (els.accuracy) {
            els.accuracy.textContent = Math.abs(n.cents) < 5 ? 'AKURASI TEPAT' : 'AKURASI MELESET';
        }
        setState('DETECTING', true);
    }

    function start() {
        if (running) return;
        clearError();
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(function (s) {
                stream = s;
                ctx = new (window.AudioContext || window.webkitAudioContext)();
                var source = ctx.createMediaStreamSource(s);
                analyser = ctx.createAnalyser();
                analyser.fftSize = 2048;
                buf = new Float32Array(analyser.fftSize);
                source.connect(analyser);
                // tidak connect ke destination agar tidak menimbulkan feedback
                running = true;
                lastDetect = 0;
                setState('LISTENING', false);
                rafId = requestAnimationFrame(loop);
            })
            .catch(function (err) {
                var msg = "Akses mikrofon ditolak. Fitur deteksi nada memerlukan izin mikrofon.";
                if (err && err.name === 'NotFoundError') {
                    msg = "Tidak ada perangkat mikrofon yang terdeteksi pada perangkat ini.";
                }
                showError(msg);
                setState('MIC ERROR', false);
            });
    }

    function stop() {
        running = false;
        cancelAnimationFrame(rafId);
        if (stream) { stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; }
        if (ctx) { try { ctx.close(); } catch (e) {} ctx = null; }
        analyser = null;
        if (els.note) { els.note.textContent = '—'; els.note.classList.remove('is-on'); }
        if (els.hz) els.hz.textContent = '0.0 Hz';
        if (els.meter) els.meter.style.width = '0%';
        setState('MIC OFF', false);
    }

    function bind() {
        if (els.toggle) els.toggle.addEventListener('click', start);
        if (els.stop)   els.stop.addEventListener('click', stop);
    }

    document.addEventListener('DOMContentLoaded', bind);
})();
