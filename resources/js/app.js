import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

// Make THREE & GLTFLoader globally available for inline scripts and home.js
window.THREE = THREE;
window.GLTFLoader = GLTFLoader;

console.log('Three.js loaded:', THREE);
console.log('GLTFLoader available:', typeof GLTFLoader !== 'undefined');