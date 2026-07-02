<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mode AR — AR Lingo</title>
    <script src="https://aframe.io/releases/1.6.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mind-ar@1.2.5/dist/mindar-image-aframe.prod.js"></script>

    <script>
    // === normalisasi ukuran model 3D otomatis ===
    // samakan ukuran tiap model ke ukuran standar

    const TARGET_SIZE = 0.5; // sisi terpanjang model = 0.5 lebar marker

    // ukur bounding box model dari transform lokal (biar hasilnya stabil)
    function measureBoxLocal(mesh) {
        const box = new THREE.Box3();
        const tmp = new THREE.Box3();
        function recurse(node, parentMatrix) {
            node.updateMatrix();
            const world = new THREE.Matrix4().multiplyMatrices(parentMatrix, node.matrix);
            if (node.geometry) {
                if (!node.geometry.boundingBox) node.geometry.computeBoundingBox();
                tmp.copy(node.geometry.boundingBox).applyMatrix4(world);
                box.union(tmp);
            }
            for (const child of node.children) recurse(child, world);
        }
        recurse(mesh, new THREE.Matrix4());
        return box;
    }

    // samakan ukuran & posisi model ke standar
    function normalizeModel(mesh) {
        // ukur kotak model
        const box = measureBoxLocal(mesh);
        if (box.isEmpty()) return;

        const size = new THREE.Vector3(); box.getSize(size);
        const center = new THREE.Vector3(); box.getCenter(center);

        // skala dari sisi terpanjang
        const largest = Math.max(size.x, size.y, size.z);
        if (!isFinite(largest) || largest <= 0) return;
        const k = TARGET_SIZE / largest;

        mesh.scale.multiplyScalar(k);
        mesh.position.multiplyScalar(k);

        // tengahkan X/Z, tempelkan dasar ke marker
        mesh.position.x -= center.x * k;
        mesh.position.z -= center.z * k;
        mesh.position.y -= box.min.y * k;

        // biar model gak hilang dari render
        mesh.traverse((n) => { n.frustumCulled = false; });
        mesh.updateMatrixWorld(true);
    }

    // jalankan normalisasi saat model selesai dimuat
    AFRAME.registerComponent('normalize-model', {
        init: function () {
            this.el.addEventListener('model-loaded', () => {
                const mesh = this.el.getObject3D('mesh');
                if (mesh) normalizeModel(mesh);
            });
        }
    });
    </script>

    @vite('resources/css/app.css')
</head>
<body class="ar-page">

@php
    function arAssetUrl(?string $path): string {
        if (!$path) return '';
        return asset('storage/' . $path);
    }
    $mindPath = $mindTarget && $mindTarget->mind_path
        ? asset('storage/' . $mindTarget->mind_path)
        : null;
@endphp

@if(!$mindPath || $vocabularies->isEmpty())
<div style="min-height:100vh;background:#111;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;text-align:center;padding:24px;">
    <div style="font-size:3rem;margin-bottom:16px;">⚠️</div>
    <h2 style="margin-bottom:8px;">Konten AR Belum Siap</h2>
    <p style="color:rgba(255,255,255,0.7);margin-bottom:24px;">
        Marker belum dikompilasi. Guru perlu menambahkan konten dan menunggu proses selesai.
    </p>
    <a href="{{ url()->previous() }}" class="btn btn-outline" style="color:#fff;border-color:#fff;">← Kembali</a>
</div>
@else

<button class="ar-back-btn" onclick="history.back()">←</button>

<div class="ar-scan-hint" id="scanHint">
    <div class="hint-icon">📷</div>
    <p>Arahkan kamera ke marker</p>
</div>

{{-- panah penunjuk arah objek --}}
<div class="ar-nav-arrow" id="arNavArrow">
    <div class="ar-nav-rotor" id="arNavRotor">
        <div class="ar-nav-icon">
            <svg viewBox="0 0 100 100" aria-hidden="true">
                <polygon points="50,8 90,92 50,70 10,92" />
            </svg>
        </div>
    </div>
    <span class="ar-nav-label" id="arNavLabel">Objek</span>
</div>

<div class="ar-ui-overlay">
    <div class="ar-info-card" id="arInfoCard">
        <div class="ar-word-id" id="wordId">—</div>
        <div class="ar-word-en" id="wordEn">—</div>

        <div class="ar-audio-buttons">
            <button class="btn btn-secondary btn-sm" id="btnPlayId">🔊 Indonesia</button>
            <button class="btn btn-primary btn-sm" id="btnPlayEn">🔊 English</button>
        </div>

        <button class="ar-toggle-adjust" id="btnToggleAdjust" type="button">
            <span>⚙️ Atur Ukuran &amp; Posisi</span>
            <span class="toggle-chevron">▾</span>
        </button>

        <div class="ar-adjust-panel" id="adjustPanel">
            @if($isGuru ?? false)
            <button class="btn btn-sm ar-btn-save" id="btnSavePosition">💾 Simpan Ukuran & Posisi</button>
            @endif

            <div class="ar-control-group">
                <span class="ar-control-label">Ukuran</span>
                <div class="ar-scale-control">
                    <button class="scale-btn" id="btnScaleDown">−</button>
                    <input type="range" id="scaleSlider" min="1" max="10" value="5" step="1">
                    <button class="scale-btn" id="btnScaleUp">+</button>
                </div>
            </div>

            <div class="ar-control-group">
                <span class="ar-control-label">Posisi</span>
                <div class="ar-dpad">
                    <button class="dpad-btn" id="btnUp">▲</button>
                    <div class="dpad-row">
                        <button class="dpad-btn" id="btnLeft">◀</button>
                        <button class="dpad-btn dpad-reset" id="btnReset">●</button>
                        <button class="dpad-btn" id="btnRight">▶</button>
                    </div>
                    <button class="dpad-btn" id="btnDown">▼</button>
                </div>
            </div>
        </div>
    </div>
</div>

<a-scene
    mindar-image="imageTargetSrc: {{ $mindPath }}; maxTrack: 1; uiScanning: #scanHint;"
    color-space="sRGB"
    renderer="colorManagement: true; physicallyCorrectLights: true"
    vr-mode-ui="enabled: false"
    device-orientation-permission-ui="enabled: false">

    <a-assets>
        @foreach($vocabularies as $vocab)
            <a-asset-item id="model-{{ $vocab->target_index }}" src="{{ arAssetUrl($vocab->model_path) }}"></a-asset-item>
            @if($vocab->audio_id_path)
            <audio id="audio-id-{{ $vocab->target_index }}" src="{{ arAssetUrl($vocab->audio_id_path) }}" preload="auto"></audio>
            @endif
            @if($vocab->audio_en_path)
            <audio id="audio-en-{{ $vocab->target_index }}" src="{{ arAssetUrl($vocab->audio_en_path) }}" preload="auto"></audio>
            @endif
        @endforeach
    </a-assets>

    <a-camera></a-camera>

    @foreach($vocabularies as $vocab)
    <a-entity mindar-image-target="targetIndex: {{ $vocab->target_index }}"
              data-vocab-id="{{ $vocab->nama_id }}"
              data-vocab-en="{{ $vocab->nama_en }}"
              data-audio-id="audio-id-{{ $vocab->target_index }}"
              data-audio-en="audio-en-{{ $vocab->target_index }}"
              data-db-id="{{ $vocab->id ?? '' }}"
              data-default-scale="{{ $vocab->default_scale ?? 0.14 }}"
              data-default-pos-x="{{ $vocab->default_pos_x ?? 0.0 }}"
              data-default-pos-y="{{ $vocab->default_pos_y ?? 0.0 }}"
              class="ar-target">
        <a-gltf-model
            src="#model-{{ $vocab->target_index }}"
            normalize-model
            position="0 0 0"
            rotation="0 0 0"
            scale="1 1 1"
            animation="property: rotation; to: 0 360 0; loop: true; dur: 5000; easing: linear">
        </a-gltf-model>
    </a-entity>
    @endforeach
</a-scene>

<script>
const infoCard = document.getElementById('arInfoCard');
const wordId   = document.getElementById('wordId');
const wordEn   = document.getElementById('wordEn');
const scanHint = document.getElementById('scanHint');
const btnId    = document.getElementById('btnPlayId');
const btnEn    = document.getElementById('btnPlayEn');
const btnSave  = document.getElementById('btnSavePosition');
const scaleSlider  = document.getElementById('scaleSlider');
const btnScaleDown = document.getElementById('btnScaleDown');
const btnScaleUp   = document.getElementById('btnScaleUp');
const btnToggleAdjust = document.getElementById('btnToggleAdjust');
const adjustPanel     = document.getElementById('adjustPanel');

// buka-tutup panel ukuran & posisi
btnToggleAdjust.addEventListener('click', () => {
    adjustPanel.classList.toggle('open');
    btnToggleAdjust.classList.toggle('open');
});

function closeAdjustPanel() {
    adjustPanel.classList.remove('open');
    btnToggleAdjust.classList.remove('open');
}

let currentAudioId = null, currentAudioEn = null;
let currentModel   = null;
let currentDbId    = null;
let modelPos = { x: 0, y: 0, z: 0 };
const POS_STEP = 0.05;

// pengali ukuran (1.0 = ukuran standar)
const SCALE_STEPS = [0.4, 0.5, 0.65, 0.8, 1.0, 1.2, 1.4, 1.6, 1.8, 2.0];

function findClosestStepIndex(scale) {
    return SCALE_STEPS.reduce((best, s, i) =>
        Math.abs(s - scale) < Math.abs(SCALE_STEPS[best] - scale) ? i : best, 0);
}

function applyPosition() {
    if (!currentModel) return;
    currentModel.setAttribute('position', `${modelPos.x} ${modelPos.y} ${modelPos.z}`);
}

function applyScale(stepIndex) {
    if (!currentModel) return;
    const s = SCALE_STEPS[stepIndex];
    currentModel.setAttribute('scale', `${s} ${s} ${s}`);
}

document.getElementById('btnUp').addEventListener('click',    () => { modelPos.y += POS_STEP; applyPosition(); });
document.getElementById('btnDown').addEventListener('click',  () => { modelPos.y -= POS_STEP; applyPosition(); });
document.getElementById('btnLeft').addEventListener('click',  () => { modelPos.x -= POS_STEP; applyPosition(); });
document.getElementById('btnRight').addEventListener('click', () => { modelPos.x += POS_STEP; applyPosition(); });
document.getElementById('btnReset').addEventListener('click', () => { modelPos = { x: 0, y: 0, z: 0 }; applyPosition(); });

scaleSlider.addEventListener('input', () => applyScale(parseInt(scaleSlider.value) - 1));
btnScaleDown.addEventListener('click', () => {
    const v = Math.max(1, parseInt(scaleSlider.value) - 1);
    scaleSlider.value = v; applyScale(v - 1);
});
btnScaleUp.addEventListener('click', () => {
    const v = Math.min(10, parseInt(scaleSlider.value) + 1);
    scaleSlider.value = v; applyScale(v - 1);
});

// Pinch-to-zoom
let pinchStartDist = null, pinchStartStep = 5;
document.addEventListener('touchstart', e => {
    if (e.touches.length === 2) {
        const dx = e.touches[0].clientX - e.touches[1].clientX;
        const dy = e.touches[0].clientY - e.touches[1].clientY;
        pinchStartDist = Math.hypot(dx, dy);
        pinchStartStep = parseInt(scaleSlider.value);
    }
}, { passive: true });
document.addEventListener('touchmove', e => {
    if (e.touches.length === 2 && pinchStartDist) {
        const dx = e.touches[0].clientX - e.touches[1].clientX;
        const dy = e.touches[0].clientY - e.touches[1].clientY;
        const delta = Math.round((Math.hypot(dx, dy) - pinchStartDist) / 30);
        const newStep = Math.min(10, Math.max(1, pinchStartStep + delta));
        scaleSlider.value = newStep; applyScale(newStep - 1);
    }
}, { passive: true });
document.addEventListener('touchend', () => { pinchStartDist = null; }, { passive: true });

function stopAllAudio() {
    document.querySelectorAll('audio').forEach(a => { a.pause(); a.currentTime = 0; });
}

document.querySelectorAll('.ar-target').forEach(target => {
    target.addEventListener('targetFound', () => {
        wordId.textContent = target.dataset.vocabId;
        wordEn.textContent = target.dataset.vocabEn;
        currentAudioId = document.getElementById(target.dataset.audioId);
        currentAudioEn = document.getElementById(target.dataset.audioEn);
        currentModel   = target.querySelector('a-gltf-model');
        currentDbId    = target.dataset.dbId;

        // posisi awal dari nilai tersimpan
        modelPos = {
            x: parseFloat(target.dataset.defaultPosX) || 0,
            y: parseFloat(target.dataset.defaultPosY) || 0,
            z: 0,
        };
        applyPosition();

        // ambil pengali tersimpan (kalau di luar rentang, pakai 1.0)
        const savedMult   = parseFloat(target.dataset.defaultScale);
        const defaultMult = (savedMult >= SCALE_STEPS[0] && savedMult <= SCALE_STEPS[SCALE_STEPS.length - 1])
            ? savedMult : 1.0;
        const stepIndex = findClosestStepIndex(defaultMult);
        scaleSlider.value = stepIndex + 1;
        applyScale(stepIndex);

        infoCard.classList.add('visible');
        scanHint.style.display = 'none';
        closeAdjustPanel();
        if (btnSave) btnSave.textContent = '💾 Simpan Ukuran & Posisi';
    });

    target.addEventListener('targetLost', () => {
        infoCard.classList.remove('visible');
        scanHint.style.display = '';
        closeAdjustPanel();
        stopAllAudio();
        currentAudioId = null;
        currentAudioEn = null;
        currentModel   = null;
        currentDbId    = null;
    });
});

btnId.addEventListener('click', () => { stopAllAudio(); if (currentAudioId) currentAudioId.play(); });
btnEn.addEventListener('click', () => { stopAllAudio(); if (currentAudioEn) currentAudioEn.play(); });

// simpan ukuran & posisi (guru)
if (btnSave) {
    btnSave.addEventListener('click', () => {
        if (!currentDbId || !currentModel) return;

        const scale = SCALE_STEPS[parseInt(scaleSlider.value) - 1];
        btnSave.textContent = '⏳ Menyimpan...';
        btnSave.disabled = true;

        fetch(`/ar/vocab/${currentDbId}/position`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ scale, pos_x: modelPos.x, pos_y: modelPos.y }),
        })
        .then(r => r.json())
        .then(data => {
            btnSave.textContent = data.success ? '✓ Tersimpan!' : '✗ Gagal';
        })
        .catch(() => { btnSave.textContent = '✗ Gagal'; })
        .finally(() => {
            btnSave.disabled = false;
            setTimeout(() => { btnSave.textContent = '💾 Simpan Ukuran & Posisi'; }, 2500);
        });
    });
}

// ===== panah penunjuk arah objek =====
const navArrow  = document.getElementById('arNavArrow');
const navRotor  = document.getElementById('arNavRotor');
const navScene  = document.querySelector('a-scene');
const _navPos   = new THREE.Vector3();

function updateNav() {
    requestAnimationFrame(updateNav);
    const cam = navScene.camera;
    if (!currentModel || !cam) { navArrow.classList.remove('show'); return; }

    // posisi objek → koordinat layar (NDC)
    currentModel.object3D.getWorldPosition(_navPos);
    _navPos.project(cam);

    const behind = _navPos.z > 1;            // objek di belakang kamera
    let nx = _navPos.x, ny = _navPos.y;
    const onScreen = !behind && nx >= -1 && nx <= 1 && ny >= -1 && ny <= 1;

    // objek terlihat → sembunyikan panah
    if (onScreen) { navArrow.classList.remove('show'); return; }

    if (behind) { nx = -nx; ny = -ny; }

    const W = window.innerWidth, H = window.innerHeight;
    const cx = W / 2, cy = H / 2;
    let dx = nx, dy = -ny;
    const margin = 84;                        // jarak aman dari tepi
    const s = Math.min((cx - margin) / (Math.abs(dx) || 1e-6),
                       (cy - margin) / (Math.abs(dy) || 1e-6));
    navArrow.classList.add('show');
    navArrow.style.left = (cx + dx * s) + 'px';
    navArrow.style.top  = (cy + dy * s) + 'px';
    // putar panah supaya menunjuk ke objek
    navRotor.style.transform = 'rotate(' + Math.atan2(dx, -dy) + 'rad)';
}
requestAnimationFrame(updateNav);
</script>
@endif
</body>
</html>
