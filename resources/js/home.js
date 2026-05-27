// resources/js/home.js
//
// Home page — Three.js scene initialisation.
// Imported by home.blade.php via Vite.  Three.js & GLTFLoader are
// already exposed on `window` by resources/js/app.js.

// ── Helpers ────────────────────────────────────────────────

/** @typedef {import('three').THREE.Scene} Scene */
/** @typedef {import('three').THREE.PerspectiveCamera} PerspectiveCamera */
/** @typedef {import('three').THREE.WebGLRenderer} WebGLRenderer */

// ── Scene setup ────────────────────────────────────────────

const container = document.getElementById('three-container');

const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(
    75, window.innerWidth / window.innerHeight, 0.1, 1000
);
const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });

renderer.setSize(window.innerWidth, window.innerHeight);
renderer.setPixelRatio(window.devicePixelRatio);
container.appendChild(renderer.domElement);

// ── Lighting ───────────────────────────────────────────────

scene.add(new THREE.AmbientLight(0xffffff, 0.6));

const directionalLight = new THREE.DirectionalLight(0x8888ff, 1);
directionalLight.position.set(5, 10, 7);
scene.add(directionalLight);

camera.position.set(0, 0, 6);

// ── Mouse tracking ─────────────────────────────────────────

let mouseX = 0, mouseY = 0;
document.addEventListener('mousemove', (event) => {
    mouseX = (event.clientX / window.innerWidth)  - 0.5;
    mouseY = (event.clientY / window.innerHeight) - 0.5;
});

// ── GLTF model loader ──────────────────────────────────────

const loader = new window.GLTFLoader();
let model = null;

loader.load(
    '/models/brainy.glb',
    /* onLoad   */ (gltf) => {
        model = gltf.scene;
        model.scale.set(30, 30, 30);
        model.position.set(0, -0.5, 0);

        model.traverse((child) => {
            if (child.isMesh) {
                child.material = new THREE.MeshStandardMaterial({
                    color:        0xff6b6b,
                    metalness:    0.1,
                    roughness:    0.8,
                    emissive:     0x331111,
                    emissiveIntensity: 0.2,
                });
            }
        });

        scene.add(model);
    },
    /* onProgress */ undefined,
    /* onError   */ (error) => {
        console.error('GLTF load failed — falling back to icosahedron:', error);

        const geometry = new THREE.IcosahedronGeometry(2, 1);
        const material = new THREE.MeshStandardMaterial({
            color:   0x4444ff,
            emissive: 0x2222ff,
            metalness: 0.8,
            roughness: 0.3,
        });
        model = new THREE.Mesh(geometry, material);
        scene.add(model);
    }
);

// ── Particle field ─────────────────────────────────────────

const PARTICLE_COUNT = 500;
const particlesGeometry = new THREE.BufferGeometry();
const posArray = new Float32Array(PARTICLE_COUNT * 3);

for (let i = 0; i < PARTICLE_COUNT * 3; i++) {
    posArray[i] = (Math.random() - 0.5) * 50;
}

particlesGeometry.setAttribute(
    'position',
    new THREE.BufferAttribute(posArray, 3)
);

const particlesMaterial = new THREE.PointsMaterial({
    size:       0.08,
    color:      0x8888ff,
    opacity:    0.7,
    transparent: true,
});

const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
scene.add(particlesMesh);

// ── Animation loop ─────────────────────────────────────────

function animate() {
    requestAnimationFrame(animate);

    if (model) {
        model.rotation.y += 0.003;
        model.position.x = mouseX * 0.3;
        model.position.y = -mouseY * 0.3;
    }

    particlesMesh.rotation.y += 0.0008;
    particlesMesh.rotation.x += 0.0003;

    renderer.render(scene, camera);
}

animate();

// ── Resize handling ────────────────────────────────────────

window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
});