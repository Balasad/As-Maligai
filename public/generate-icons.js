// Run: node public/generate-icons.js
// Requires: npm install canvas (run once)
const { createCanvas } = require('canvas');
const fs = require('fs');

function makeIcon(size) {
    const canvas = createCanvas(size, size);
    const ctx = canvas.getContext('2d');
    const r = size * 0.12; // corner radius

    // Background — brand green
    ctx.fillStyle = '#00694C';
    ctx.beginPath();
    ctx.moveTo(r, 0);
    ctx.lineTo(size - r, 0);
    ctx.quadraticCurveTo(size, 0, size, r);
    ctx.lineTo(size, size - r);
    ctx.quadraticCurveTo(size, size, size - r, size);
    ctx.lineTo(r, size);
    ctx.quadraticCurveTo(0, size, 0, size - r);
    ctx.lineTo(0, r);
    ctx.quadraticCurveTo(0, 0, r, 0);
    ctx.closePath();
    ctx.fill();

    // White circle
    const cx = size / 2, cy = size * 0.42, cr = size * 0.28;
    ctx.fillStyle = 'rgba(255,255,255,0.15)';
    ctx.beginPath();
    ctx.arc(cx, cy, cr * 1.35, 0, Math.PI * 2);
    ctx.fill();

    // Letter "AS" in white
    ctx.fillStyle = '#ffffff';
    ctx.font = `bold ${size * 0.28}px sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('AS', cx, cy);

    // "Maligai" below
    ctx.font = `600 ${size * 0.11}px sans-serif`;
    ctx.fillText('Maligai', cx, size * 0.72);

    // Small leaf emoji row
    ctx.font = `${size * 0.1}px sans-serif`;
    ctx.fillText('🌿', cx, size * 0.86);

    const out = canvas.toBuffer('image/png');
    fs.writeFileSync(`public/icons/icon-${size}.png`, out);
    console.log(`✅ icon-${size}.png created`);
}

fs.mkdirSync('public/icons', { recursive: true });
makeIcon(192);
makeIcon(512);
makeIcon(180); // Apple touch icon
