import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import ThreeGlobe from 'three-globe';

// Data assets (static for now). If you later want dynamic server data, fetch then set on Globe instance.
// Use full datasets from the imported external globe demo directory for full feature parity
import countries from '../../github-globe-main/src/files/globe-data-min.json';
// LOD city tiers
import tier1 from './globe-data/cities-tier1.json';
import tier2 from './globe-data/cities-tier2.json';
import tier3 from './globe-data/cities-tier3.json';
// Capital/important city label tiers (labels appear only when zoomed in)
import capitalsTier1 from './globe-data/capitals-tier1.json';
import capitalsTier2 from './globe-data/capitals-tier2.json';
import capitalsTier3 from './globe-data/capitals-tier3.json';

let renderer, scene, camera, controls, globe;
const root = document.getElementById('globe-root');
const loaderEl = document.getElementById('globe-loader');
const errorEl = document.getElementById('globe-error');
let baseGeoLabels = [];

function init() {
    if (!root) {
        console.warn('No globe root element found');
        return;
    }
    if (!webglAvailable()) {
        loaderEl.style.display = 'none';
        errorEl.style.display = 'flex';
        errorEl.textContent = 'WebGL not supported on this device/browser.';
        return;
    }

    renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    root.appendChild(renderer.domElement);

    scene = new THREE.Scene();
    scene.background = new THREE.Color(0x040d21);
    scene.fog = new THREE.Fog(0x535ef3, 400, 2000);

    camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 5000);
    camera.position.set(0, 0, 400);

    const ambient = new THREE.AmbientLight(0xbbbbbb, 0.35);
    camera.add(ambient);
    const dir1 = new THREE.DirectionalLight(0xffffff, 0.8); dir1.position.set(-800, 2000, 400); camera.add(dir1);
    const dir2 = new THREE.DirectionalLight(0x7982f6, 1); dir2.position.set(-200, 500, 200); camera.add(dir2);
    const point = new THREE.PointLight(0x8566cc, 0.5); point.position.set(-200, 500, 200); camera.add(point);
    scene.add(camera);

    controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.enablePan = false;
    controls.minDistance = 200;
    controls.maxDistance = 500;
    controls.rotateSpeed = 0.8;
    controls.zoomSpeed = 1.0;
    controls.autoRotate = true; // gentle auto-rotation enabled
    controls.autoRotateSpeed = 0.3; // lower = slower (default is 2.0)
    controls.minPolarAngle = Math.PI / 3.5;
    controls.maxPolarAngle = Math.PI - Math.PI / 3;

    initGlobe();
    initLOD();
    window.addEventListener('resize', onWindowResize);
    animate();
}

function initGlobe() {
    globe = new ThreeGlobe({ waitForGlobeReady: true, animateIn: true })
        .hexPolygonsData(countries.features)
        .hexPolygonResolution(3)
        .hexPolygonMargin(0.7)
        .showAtmosphere(true)
        .atmosphereColor('#3a228a')
        .atmosphereAltitude(0.25)
        .hexPolygonColor(f => (
            ['KGZ', 'KOR', 'THA', 'RUS', 'UZB', 'IDN', 'KAZ', 'MYS'].includes(f.properties.ISO_A3)
                ? 'rgba(255,255,255,1)'
                : 'rgba(255,255,255,0.7)'
        ));

    // Major countries across continents + ocean labels (approximate centroids)
    const geoLabels = [
        // North America
        { name: 'USA', lat: 39.8283, lng: -98.5795, size: 1.2, type: 'country' },
        { name: 'Canada', lat: 56.1304, lng: -106.3468, size: 1.1, type: 'country' },
        { name: 'Mexico', lat: 23.6345, lng: -102.5528, size: 1.0, type: 'country' },
        // South America
        { name: 'Brazil', lat: -14.2350, lng: -51.9253, size: 1.15, type: 'country' },
        { name: 'Argentina', lat: -38.4161, lng: -63.6167, size: 1.0, type: 'country' },
        // Europe
        { name: 'UK', lat: 55.3781, lng: -3.4360, size: 1.0, type: 'country' },
        { name: 'France', lat: 46.2276, lng: 2.2137, size: 0.95, type: 'country' },
        { name: 'Germany', lat: 51.1657, lng: 10.4515, size: 0.95, type: 'country' },
        { name: 'Spain', lat: 40.4637, lng: -3.7492, size: 0.9, type: 'country' },
        { name: 'Italy', lat: 41.8719, lng: 12.5674, size: 0.9, type: 'country' },
        // Africa
        { name: 'Nigeria', lat: 9.0820, lng: 8.6753, size: 1.0, type: 'country' },
        { name: 'South Africa', lat: -30.5595, lng: 22.9375, size: 1.0, type: 'country' },
        { name: 'Egypt', lat: 26.8206, lng: 30.8025, size: 1.0, type: 'country' },
        { name: 'Kenya', lat: -0.0236, lng: 37.9062, size: 0.9, type: 'country' },
        // Asia
        { name: 'India', lat: 22.5937, lng: 78.9629, size: 1.2, type: 'country' },
        { name: 'China', lat: 35.8617, lng: 104.1954, size: 1.2, type: 'country' },
        { name: 'Japan', lat: 36.2048, lng: 138.2529, size: 0.95, type: 'country' },
        { name: 'Russia', lat: 61.5240, lng: 105.3188, size: 1.2, type: 'country' },
        { name: 'Indonesia', lat: -0.7893, lng: 113.9213, size: 1.0, type: 'country' },
        { name: 'Saudi Arabia', lat: 23.8859, lng: 45.0792, size: 0.95, type: 'country' },
        { name: 'Turkey', lat: 38.9637, lng: 35.2433, size: 0.9, type: 'country' },
        // Oceania
        { name: 'Australia', lat: -25.2744, lng: 133.7751, size: 1.15, type: 'country' },
        // Oceans
        { name: 'Pacific Ocean', lat: 5.0, lng: -140.0, size: 1.1, type: 'ocean' },
        { name: 'Atlantic Ocean', lat: 0.0, lng: -30.0, size: 1.05, type: 'ocean' },
        { name: 'Indian Ocean', lat: -15.0, lng: 80.0, size: 1.05, type: 'ocean' }, // adjusted lat for better visual centering
        { name: 'Arctic Ocean', lat: 80.0, lng: 0.0, size: 0.9, type: 'ocean' },
        { name: 'Southern Ocean', lat: -65.0, lng: 0.0, size: 0.9, type: 'ocean' }
    ];

    // Remember base labels for later LOD label merging
    baseGeoLabels = geoLabels;

    globe
        .labelsData(geoLabels)
        .labelText(d => d.name)
        .labelSize(d => d.type === 'capital' ? Math.max(d.size || 0.7, 0.8) : (d.size || 1.0))
        .labelColor(d => d.type === 'ocean' ? '#4da6ff' : '#ffcb21')
        .labelDotRadius(d => d.type === 'capital' ? 0.12 : 0)
        .labelAltitude(d => d.type === 'ocean' ? 0.028 : (d.type === 'capital' ? 0.03 : 0.024))
        .labelResolution(4);

    // Points and labels removed per request; globe only

    globe.rotateY(-Math.PI * (5 / 9));
    globe.rotateZ(-Math.PI / 6);
    const mat = globe.globeMaterial();
    mat.color = new THREE.Color(0x3a228a);
    mat.emissive = new THREE.Color(0x220038);
    mat.emissiveIntensity = 0.1;
    mat.shininess = 0.7;

    scene.add(globe);
    loaderEl && (loaderEl.style.display = 'none');
}

// --- LOD (Level of Detail) City Points ---
let currentPointTier = -1;
let currentLabelTier = -1;
const tierData = [[], tier1, tier2, tier3]; // index 0 empty to allow distance fade-in
const tierThresholds = [360, 300, 260]; // points breakpoints (descending detail)
const labelThresholds = [420, 380, 330]; // labels show earlier than points
let lodPending = false;
// Label tiers for capitals/important cities (shown only when zooming in)
const labelTierData = [
    [],
    capitalsTier1,
    [...capitalsTier1, ...capitalsTier2],
    [...capitalsTier1, ...capitalsTier2, ...capitalsTier3]
];

function initLOD() {
    controls.addEventListener('change', () => {
        if (lodPending) return;
        lodPending = true;
        requestAnimationFrame(() => { lodPending = false; updateLOD(); });
    });
    updateLOD();
}

function updateLOD() {
    if (!globe) return;
    const dist = camera.position.length();

    // Points tier: dist > 360 => 0, >300 =>1, >260 =>2 else 3
    let pointTier = 0;
    if (dist <= tierThresholds[0]) pointTier = 1;
    if (dist <= tierThresholds[1]) pointTier = 2;
    if (dist <= tierThresholds[2]) pointTier = 3;

    // Labels tier: show earlier
    let labelTier = 0;
    if (dist <= labelThresholds[0]) labelTier = 1;
    if (dist <= labelThresholds[1]) labelTier = 2;
    if (dist <= labelThresholds[2]) labelTier = 3;

    // Update points only when tier changes
    if (pointTier !== currentPointTier) {
        currentPointTier = pointTier;
        const data = tierData[pointTier];
        globe
            .pointsData(data)
            .pointColor(d => d.pop ? popColor(d.pop) : '#ffffff')
            .pointsMerge(true)
            .pointAltitude(0.02)
            .pointRadius(d => radiusForPop(d.pop));
    }

    // Update labels when label tier changes
    if (labelTier !== currentLabelTier) {
        currentLabelTier = labelTier;
        const cityLabels = labelTierData[labelTier] || [];
        const mergedLabels = baseGeoLabels.concat(cityLabels);
        globe.labelsData(mergedLabels);
    }
}

function popColor(pop) {
    if (pop > 20000000) return '#ff5722';
    if (pop > 10000000) return '#ff9800';
    if (pop > 5000000) return '#ffc107';
    return '#ffee58';
}

function radiusForPop(pop) {
    if (!pop) return 0.025;
    return Math.min(0.07, 0.025 + (pop / 35000000));
}

function onWindowResize() {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
}

function animate() {
    requestAnimationFrame(animate);
    controls.update();
    renderer.render(scene, camera);
}

function webglAvailable() {
    try {
        const canvas = document.createElement('canvas');
        return !!window.WebGLRenderingContext && (
            canvas.getContext('webgl') || canvas.getContext('experimental-webgl')
        );
    } catch (e) {
        return false;
    }
}

init();
