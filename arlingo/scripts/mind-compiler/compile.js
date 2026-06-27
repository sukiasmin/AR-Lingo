// GUNA: Membaca daftar path image marker dari argumen, mengompilasinya menjadi
//       satu file .mind multi-target memakai mind-ar OfflineCompiler (Node.js native,
//       tanpa browser/Puppeteer), lalu menulis hasil ke path output.
// Input  : --images="path1,path2,..." --out="storage/app/public/mind/{kode}.mind"
// Output : JSON { total_targets, order: [...] } ke stdout

import * as tf from '@tensorflow/tfjs';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { PNG } from 'pngjs';
import jpegJs from 'jpeg-js';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

// Gunakan CPU backend agar tidak butuh browser/WebGL
await tf.setBackend('cpu');
await tf.ready();

// Daftarkan CPU kernels mind-ar (agar bisa jalan tanpa WebGL)
await import('./node_modules/mind-ar/src/image-target/detector/kernels/cpu/index.js');

// Import CompilerBase setelah backend diset
const { CompilerBase } = await import('./node_modules/mind-ar/src/image-target/compiler-base.js');
const { buildTrackingImageList } = await import('./node_modules/mind-ar/src/image-target/image-list.js');
const { extractTrackingFeatures } = await import('./node_modules/mind-ar/src/image-target/tracker/extract-utils.js');

// NodeCompiler: subclass CompilerBase yang tidak butuh canvas atau browser
class NodeCompiler extends CompilerBase {
    createProcessCanvas(img) {
        // img.__rgbaData berisi RGBA Buffer dari pngjs/jpeg-js
        const rgba = img.__rgbaData;
        return {
            width: img.width,
            height: img.height,
            getContext: () => ({
                drawImage: () => {},  // no-op — data sudah di closure
                getImageData: () => ({ data: rgba }),
            }),
        };
    }

    compileTrack({ progressCallback, targetImages, basePercent }) {
        return new Promise((resolve) => {
            const percentPerImage = (100 - basePercent) / targetImages.length;
            let percent = 0;
            const list = [];
            for (let i = 0; i < targetImages.length; i++) {
                const imageList = buildTrackingImageList(targetImages[i]);
                const percentPerAction = percentPerImage / imageList.length;
                const trackingData = extractTrackingFeatures(imageList, () => {
                    percent += percentPerAction;
                    progressCallback(basePercent + percent);
                });
                list.push(trackingData);
            }
            resolve(list);
        });
    }
}

// Decode image file → { width, height, __rgbaData }
function decodeImage(filePath) {
    const ext = path.extname(filePath).toLowerCase();
    const buf = fs.readFileSync(filePath);
    if (ext === '.png') {
        const png = PNG.sync.read(buf);
        return { width: png.width, height: png.height, __rgbaData: new Uint8ClampedArray(png.data) };
    }
    if (ext === '.jpg' || ext === '.jpeg') {
        const { width, height, data } = jpegJs.decode(buf, { useTArray: true });
        return { width, height, __rgbaData: new Uint8ClampedArray(data) };
    }
    throw new Error(`Format tidak didukung: ${ext}`);
}

// ── Main ────────────────────────────────────────────────────────────────────
const args = process.argv.slice(2);
const getArg = (name) => {
    const a = args.find(a => a.startsWith(`--${name}=`));
    return a ? a.split('=').slice(1).join('=') : null;
};

const imagesArg = getArg('images');
const outPath   = getArg('out');

if (!imagesArg || !outPath) {
    console.error(JSON.stringify({ error: 'Missing --images or --out argument' }));
    process.exit(1);
}

const imagePaths = imagesArg.split(',').map(p => p.trim()).filter(Boolean);

if (imagePaths.length === 0) {
    console.error(JSON.stringify({ error: 'No image paths provided' }));
    process.exit(1);
}

try {
    const images = imagePaths.map(decodeImage);
    const compiler = new NodeCompiler();
    await compiler.compileImageTargets(images, () => {});
    const exported = compiler.exportData();

    const outDir = path.dirname(outPath);
    if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });
    fs.writeFileSync(outPath, Buffer.from(exported));

    console.log(JSON.stringify({
        total_targets: images.length,
        order: imagePaths.map((_, i) => i),
    }));
} catch (err) {
    console.error(JSON.stringify({ error: err.message }));
    process.exit(1);
}
