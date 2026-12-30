import * as THREE from 'three';

const CROWN_RX = 0.80;
const CROWN_RZ = 0.96;
const BRIM_INNER_RX = 0.78;
const BRIM_INNER_RZ = 0.94;
const BRIM_OUTER_RX = 1.78;
const BRIM_OUTER_RZ = 1.98;

const TAU = Math.PI * 2;

function smoothstep(edge0, edge1, x) {
    const t = Math.max(0, Math.min(1, (x - edge0) / (edge1 - edge0)));
    return t * t * (3 - 2 * t);
}

function wrapAngleDiff(a, b) {
    let diff = (a - b) % TAU;
    if (diff > Math.PI) diff -= TAU;
    if (diff < -Math.PI) diff += TAU;
    return diff;
}

/**
 * Evaluates a point on the classic Borsalino / mafia fedora crown.
 * theta = 0 faces +Z (front), v runs 0 (brim seam) -> 1 (top apex).
 */
function sampleCrownPoint(theta, v, radialOffset = 0) {
    const sinT = Math.sin(theta);
    const cosT = Math.cos(theta);

    const psi = Math.min(1, Math.max(0, v)) * (Math.PI / 2);
    const cosPsi = Math.cos(psi);
    const sinPsi = Math.sin(psi);

    // Superellipse profile keeps crisp fedora walls with a rounded shoulder ridge.
    const rBase = Math.pow(Math.max(0, cosPsi), 0.34);
    const yRaw = Math.pow(Math.max(0, sinPsi), 0.56);

    // Subtle upward taper typical of a tailored mafia fedora.
    const taper = 1.0 - 0.13 * yRaw;
    let rScale = rBase * taper;

    // Front-to-back height rake (slightly taller prow in front).
    const crownHeight = 1.06 + 0.08 * cosT;
    let y = yRaw * crownHeight - 0.025;

    // Front temple pinches (left/right indentations at ~±38 deg from +Z).
    const leftDiff = wrapAngleDiff(theta, 0.66);
    const rightDiff = wrapAngleDiff(theta, -0.66);
    const pinchAngle =
        Math.exp(-Math.pow(leftDiff / 0.35, 2)) +
        Math.exp(-Math.pow(rightDiff / 0.35, 2));
    const pinchHeight = Math.exp(-Math.pow((yRaw - 0.72) / 0.25, 2));
    rScale *= 1.0 - 0.165 * pinchAngle * pinchHeight;

    // Slight forward prow sharpness right at the front pinch crest.
    const frontDiff = wrapAngleDiff(theta, 0);
    const prow = Math.exp(-Math.pow(frontDiff / 0.27, 2)) * smoothstep(0.45, 0.94, yRaw);

    const x = (CROWN_RX * rScale + radialOffset) * sinT;
    const z = (CROWN_RZ * rScale + radialOffset) * cosT + 0.032 * prow;

    // Teardrop center crease running front-to-back across the top plateau.
    const topWeight = smoothstep(0.58, 0.93, yRaw);
    const xNorm = x / CROWN_RX;
    const zNorm = z / CROWN_RZ;
    const creaseAcrossX = Math.exp(-Math.pow(xNorm / 0.26, 2));
    const creaseAlongZ = Math.exp(-Math.pow((zNorm + 0.02) / 0.56, 2));
    const backBowl = Math.exp(-Math.pow(xNorm / 0.36, 2)) * Math.exp(-Math.pow((zNorm + 0.28) / 0.28, 2));
    y -= topWeight * (0.24 * creaseAcrossX * creaseAlongZ + 0.08 * backBowl);

    return new THREE.Vector3(x, y, z);
}

/**
 * Evaluates a point on the curved mafia snap-brim.
 * t runs 0 (crown seam) -> 1 (outer rim).
 */
function sampleBrimCenter(theta, t) {
    const sinT = Math.sin(theta);
    const cosT = Math.cos(theta);

    const rx = BRIM_INNER_RX + (BRIM_OUTER_RX - BRIM_INNER_RX) * t;
    const rz = BRIM_INNER_RZ + (BRIM_OUTER_RZ - BRIM_INNER_RZ) * t;

    const x = rx * sinT;
    const z = rz * cosT;

    // Signature snap-brim wave: front dips down sharply, rear sweeps upward, sides lift subtly.
    const baseSlope = -0.025 * t;
    const frontBackTilt = -0.29 * Math.pow(t, 1.42) * cosT;
    const rearKick = 0.11 * Math.pow(t, 1.85) * Math.pow(Math.max(0, -cosT), 1.55);
    const sideLift = 0.065 * Math.sin(t * Math.PI * 0.88) * (sinT * sinT);
    const outerRoll = 0.018 * Math.pow(Math.max(0, (t - 0.84) / 0.16), 2) * (-cosT * 0.6 + 0.4);

    return new THREE.Vector3(x, baseSlope + frontBackTilt + rearKick + sideLift + outerRoll, z);
}

export function buildCrownGeometry(thetaSegs = 128, heightSegs = 64) {
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let r = 0; r <= heightSegs; r++) {
        const v = r / heightSegs;
        for (let c = 0; c <= thetaSegs; c++) {
            const u = c / thetaSegs;
            const p = sampleCrownPoint(u * TAU, v);
            positions.push(p.x, p.y, p.z);
            uvs.push(u * 2.5, v * 1.4);
        }
    }

    const row = thetaSegs + 1;
    for (let r = 0; r < heightSegs; r++) {
        for (let c = 0; c < thetaSegs; c++) {
            const a = r * row + c;
            const b = a + 1;
            const d = a + row + 1;
            const e = a + row;
            indices.push(a, b, d, a, d, e);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    return geometry;
}

export function buildInnerCapGeometry(thetaSegs = 64) {
    const positions = [0, 0.02, 0];
    const uvs = [0.5, 0.5];
    const indices = [];

    for (let c = 0; c <= thetaSegs; c++) {
        const theta = (c / thetaSegs) * TAU;
        const x = (CROWN_RX - 0.015) * Math.sin(theta);
        const z = (CROWN_RZ - 0.015) * Math.cos(theta);
        positions.push(x, 0.02, z);
        uvs.push(0.5 + 0.5 * Math.sin(theta), 0.5 + 0.5 * Math.cos(theta));
    }

    // Winding faces -Y so the hat underside looks solid when tilted.
    for (let c = 1; c <= thetaSegs; c++) {
        indices.push(0, c + 1, c);
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    return geometry;
}

export function buildBrimGeometry(thetaSegs = 128, radialSegs = 26) {
    const rimArcSegs = 5;
    const totalRings = radialSegs + 1 + rimArcSegs + radialSegs + 1;
    const positions = [];
    const uvs = [];
    const indices = [];
    const outerRimPoints = [];

    const addRing = (pts, vCoord) => {
        for (let c = 0; c <= thetaSegs; c++) {
            const p = pts[c];
            positions.push(p.x, p.y, p.z);
            uvs.push((c / thetaSegs) * 3.0, vCoord);
        }
    };

    const thicknessAt = (t) => 0.028 * (1 - 0.25 * t);

    // Top surface (inner -> outer)
    for (let r = 0; r <= radialSegs; r++) {
        const t = r / radialSegs;
        const h = thicknessAt(t);
        const ring = [];
        for (let c = 0; c <= thetaSegs; c++) {
            const p = sampleBrimCenter((c / thetaSegs) * TAU, t);
            p.y += h;
            ring.push(p);
        }
        addRing(ring, t * 0.45);
    }

    // Rounded outer rim lip (top -> bottom)
    const outerHalf = thicknessAt(1);
    for (let s = 1; s < rimArcSegs; s++) {
        const phi = (s / rimArcSegs) * Math.PI; // 0 = top, PI = bottom
        const outBoost = Math.sin(phi) * outerHalf * 1.15;
        const yOff = Math.cos(phi) * outerHalf;
        const ring = [];
        for (let c = 0; c <= thetaSegs; c++) {
            const theta = (c / thetaSegs) * TAU;
            const p = sampleBrimCenter(theta, 1);
            p.x += Math.sin(theta) * outBoost;
            p.z += Math.cos(theta) * outBoost;
            p.y += yOff;
            ring.push(p);
        }
        addRing(ring, 0.45 + (s / rimArcSegs) * 0.1);
    }

    // Bottom surface (outer -> inner)
    for (let r = radialSegs; r >= 0; r--) {
        const t = r / radialSegs;
        const h = thicknessAt(t);
        const ring = [];
        for (let c = 0; c <= thetaSegs; c++) {
            const p = sampleBrimCenter((c / thetaSegs) * TAU, t);
            p.y -= h;
            ring.push(p);
        }
        addRing(ring, 0.55 + (1 - t) * 0.45);
    }

    // Outer center curve for the glowing rim piping accent.
    for (let c = 0; c < thetaSegs; c++) {
        const theta = (c / thetaSegs) * TAU;
        const p = sampleBrimCenter(theta, 1);
        p.x += Math.sin(theta) * outerHalf * 1.16;
        p.z += Math.cos(theta) * outerHalf * 1.16;
        outerRimPoints.push(p);
    }

    const row = thetaSegs + 1;
    const ringCount = totalRings - 1;
    for (let r = 0; r < ringCount - 1; r++) {
        for (let c = 0; c < thetaSegs; c++) {
            const a = r * row + c;
            const b = a + 1;
            const e = a + row;
            const d = e + 1;
            indices.push(a, e, d, a, d, b);
        }
    }

    const brimGeometry = new THREE.BufferGeometry();
    brimGeometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    brimGeometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    brimGeometry.setIndex(indices);
    brimGeometry.computeVertexNormals();

    const rimCurve = new THREE.CatmullRomCurve3(outerRimPoints, true, 'centripetal');
    const rimPipingGeometry = new THREE.TubeGeometry(rimCurve, thetaSegs, 0.015, 10, true);

    return { brimGeometry, rimPipingGeometry };
}

export function buildHatbandGeometry(thetaSegs = 128, heightSegs = 10) {
    const vStart = 0.001;
    const vEnd = 0.048;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let r = 0; r <= heightSegs; r++) {
        const frac = r / heightSegs;
        const v = vStart + (vEnd - vStart) * frac;
        // Soft chamfer at top and bottom of the silk grosgrain ribbon.
        const chamfer = Math.sin(frac * Math.PI);
        const offset = 0.016 + 0.008 * Math.pow(chamfer, 0.35);

        for (let c = 0; c <= thetaSegs; c++) {
            const u = c / thetaSegs;
            const p = sampleCrownPoint(u * TAU, v, offset);
            positions.push(p.x, p.y, p.z);
            uvs.push(u * 12, frac);
        }
    }

    const row = thetaSegs + 1;
    for (let r = 0; r < heightSegs; r++) {
        for (let c = 0; c < thetaSegs; c++) {
            const a = r * row + c;
            const b = a + 1;
            const e = a + row;
            const d = e + 1;
            indices.push(a, b, d, a, d, e);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    return geometry;
}

/**
 * Computes position & rotation for the classic left-side folded grosgrain keeper & bow.
 */
export function getBowPlacement() {
    const theta = -Math.PI * 0.48;
    const center = sampleCrownPoint(theta, 0.021, 0.026);
    const tangent = sampleCrownPoint(theta + 0.02, 0.021, 0.026).sub(center).normalize();
    // Outward normal in XZ plane is tangent x +Y (at theta=0, tangent=+X -> outward=+Z).
    const outwardX = -tangent.z;
    const outwardZ = tangent.x;
    const rotY = Math.atan2(outwardX, outwardZ);
    return {
        position: [center.x, center.y, center.z],
        rotation: [0, rotY, 0],
    };
}

/**
 * Generates procedural wool-felt bump and roughness textures in memory (zero network loads).
 */
export function createFeltTextures() {
    const size = 256;
    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bCtx = bumpCanvas.getContext('2d');
    const bImg = bCtx.createImageData(size, size);

    const roughCanvas = document.createElement('canvas');
    roughCanvas.width = size;
    roughCanvas.height = size;
    const rCtx = roughCanvas.getContext('2d');
    const rImg = rCtx.createImageData(size, size);

    // Deterministic pseudo-random wool grain so renders look identical across refreshes.
    let seed = 1337;
    const nextRand = () => {
        seed = (seed * 16807) % 2147483647;
        return (seed - 1) / 2147483646;
    };

    for (let i = 0; i < size * size; i++) {
        const grain = nextRand() * 0.65 + nextRand() * 0.35;
        const bVal = Math.floor(96 + grain * 130);
        const rVal = Math.floor(195 + grain * 50);
        const idx = i * 4;

        bImg.data[idx] = bVal;
        bImg.data[idx + 1] = bVal;
        bImg.data[idx + 2] = bVal;
        bImg.data[idx + 3] = 255;

        rImg.data[idx] = rVal;
        rImg.data[idx + 1] = rVal;
        rImg.data[idx + 2] = rVal;
        rImg.data[idx + 3] = 255;
    }

    bCtx.putImageData(bImg, 0, 0);
    rCtx.putImageData(rImg, 0, 0);

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    const roughnessMap = new THREE.CanvasTexture(roughCanvas);

    for (const tex of [bumpMap, roughnessMap]) {
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(3, 2);
        tex.needsUpdate = true;
    }

    return { bumpMap, roughnessMap };
}

/**
 * Generates horizontal ribbed silk grosgrain bump texture for the hatband.
 */
export function createGrosgrainTexture() {
    const size = 128;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    for (let y = 0; y < size; y++) {
        const rib = Math.round(115 + Math.sin((y / size) * Math.PI * 36) * 85);
        ctx.fillStyle = `rgb(${rib},${rib},${rib})`;
        ctx.fillRect(0, y, size, 1);
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.RepeatWrapping;
    texture.repeat.set(1, 1);
    texture.needsUpdate = true;
    return texture;
}

/**
 * Additive Fresnel rim-light shell matching the iconic glowing felt edge silhouette.
 */
export function createRimGlowMaterial(initialHex) {
    return new THREE.ShaderMaterial({
        uniforms: {
            uColor: { value: new THREE.Color(initialHex) },
            uIntensity: { value: 1.45 },
            uPower: { value: 2.85 },
        },
        vertexShader: /* glsl */ `
            varying vec3 vNormalView;
            varying vec3 vViewDir;

            void main() {
                vec4 mvPosition = modelViewMatrix * vec4(position, 1.0);
                vNormalView = normalize(normalMatrix * normal);
                vViewDir = normalize(-mvPosition.xyz);
                gl_Position = projectionMatrix * mvPosition;
            }
        `,
        fragmentShader: /* glsl */ `
            uniform vec3 uColor;
            uniform float uIntensity;
            uniform float uPower;

            varying vec3 vNormalView;
            varying vec3 vViewDir;

            void main() {
                float ndotv = clamp(abs(dot(normalize(vNormalView), normalize(vViewDir))), 0.0, 1.0);
                float fresnel = pow(1.0 - ndotv, uPower);
                float edge = smoothstep(0.08, 0.92, fresnel);
                vec3 color = uColor * edge * uIntensity;
                gl_FragColor = vec4(color, edge * 0.95);
            }
        `,
        transparent: true,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
        side: THREE.FrontSide,
    });
}
