/**
 * Three.js Immersive Login Background - Laundry App
 *
 * A futuristic laundry ecosystem with the 3D washing machine model
 * as the centerpiece, surrounded by water particles, soap bubbles,
 * fabric waves, and ambient motion.
 *
 * Features:
 * - Fullscreen WebGL scene behind login card
 * - Loads 3D washing machine GLB model
 * - Mouse parallax interaction
 * - Mobile-aware performance scaling
 * - Proper cleanup/disposal
 */

import * as THREE from 'three';
import { GLTFLoader } from 'three-stdlib';

class LaundryBackground {
    constructor(container) {
        this.container = container;
        this.isMobile = window.innerWidth < 768;
        this.clock = new THREE.Clock();
        this.mouse = new THREE.Vector2(0, 0);
        this.targetMouse = new THREE.Vector2(0, 0);
        this.objects = [];
        this.modelLoaded = false;

        this.init();

        if (!this.isMobile) {
            this.loadModel();
        }

        this.createParticles();
        this.createBubbles();
        this.createFabricWave();

        if (!this.isMobile) {
            this.createLightReflections();
        }

        this.setupInteraction();
        this.animate();
    }

    init() {
        const { innerWidth, innerHeight } = window;

        // Scene
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0x0F172A);

        // Camera
        this.camera = new THREE.PerspectiveCamera(60, innerWidth / innerHeight, 0.1, 100);
        this.camera.position.z = this.isMobile ? 18 : 22;
        this.camera.position.y = 2;

        // Renderer
        this.renderer = new THREE.WebGLRenderer({ 
            antialias: !this.isMobile,
            alpha: false,
            powerPreference: this.isMobile ? 'low-power' : 'high-performance'
        });
        this.renderer.setSize(innerWidth, innerHeight);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, this.isMobile ? 1 : 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.2;
        this.container.appendChild(this.renderer.domElement);

        // Resize handler
        this.onResize = this.onResize.bind(this);
        window.addEventListener('resize', this.onResize);

        // Lights
        const ambientLight = new THREE.AmbientLight(0x334466, 0.6);
        this.scene.add(ambientLight);

        const dirLight = new THREE.DirectionalLight(0x60A5FA, 1.4);
        dirLight.position.set(5, 10, 7);
        this.scene.add(dirLight);

        const fillLight = new THREE.DirectionalLight(0x06B6D4, 0.5);
        fillLight.position.set(-5, 0, 5);
        this.scene.add(fillLight);

        const pointLight = new THREE.PointLight(0x2563EB, 0.8, 30);
        pointLight.position.set(-5, 3, 5);
        this.scene.add(pointLight);

        const backLight = new THREE.PointLight(0x06B6D4, 0.4, 20);
        backLight.position.set(3, -2, -10);
        this.scene.add(backLight);

        // Ground ring light
        const rimLight = new THREE.DirectionalLight(0x2563EB, 0.3);
        rimLight.position.set(0, -5, 0);
        this.scene.add(rimLight);
    }

    /**
     * Load the 3D washing machine GLB model
     */
    loadModel() {
        const loader = new GLTFLoader();
        const modelPath = '/washing_machine_login_3d_object.glb';

        loader.load(
            modelPath,
            (gltf) => {
                const model = gltf.scene;

                // Scale and position the model
                model.scale.set(2.5, 2.5, 2.5);
                model.position.set(0, -0.5, -10);

                // Enable shadows if supported
                model.traverse((child) => {
                    if (child.isMesh) {
                        child.castShadow = true;
                        child.receiveShadow = true;

                        // Enhance materials for better look
                        if (child.material) {
                            child.material.envMapIntensity = 1.2;
                            child.material.needsUpdate = true;
                        }
                    }
                });

                // Model animation data
                model.userData = {
                    floatAmp: 0.4,
                    floatSpeed: 0.35,
                    floatOffset: Math.random() * Math.PI * 2,
                    rotSpeed: 0.003,
                    initialY: model.position.y,
                    initialRotY: 0,
                    mouseInfluence: 0.003
                };

                this.scene.add(model);
                this.objects.push(model);
                this.washingMachineModel = model;
                this.modelLoaded = true;
            },
            (xhr) => {
                // Progress (silent)
            },
            (error) => {
                console.warn('Failed to load 3D washing machine model:', error);
                // Fallback: create procedural models
                this.createProceduralFallback();
            }
        );
    }

    /**
     * Fallback if GLB fails to load
     */
    createProceduralFallback() {
        // Simple geometric stand-in
        const group = new THREE.Group();

        const bodyGeo = new THREE.BoxGeometry(2, 2.4, 1.8);
        const bodyMat = new THREE.MeshPhysicalMaterial({
            color: 0x1E293B,
            roughness: 0.3,
            metalness: 0.7,
            envMapIntensity: 1
        });
        const body = new THREE.Mesh(bodyGeo, bodyMat);
        group.add(body);

        const ringGeo = new THREE.TorusGeometry(0.8, 0.1, 16, 32);
        const ringMat = new THREE.MeshPhysicalMaterial({
            color: 0x60A5FA,
            roughness: 0.2,
            metalness: 0.9,
            emissive: 0x2563EB,
            emissiveIntensity: 0.15
        });
        const ring = new THREE.Mesh(ringGeo, ringMat);
        ring.position.set(0, 0.1, 0.95);
        group.add(ring);

        group.scale.set(1.2, 1.2, 1.2);
        group.position.set(0, -0.5, -10);

        group.userData = {
            floatAmp: 0.4,
            floatSpeed: 0.35,
            floatOffset: 0,
            rotSpeed: 0.003,
            initialY: group.position.y,
            initialRotY: 0,
            mouseInfluence: 0.003
        };

        this.scene.add(group);
        this.objects.push(group);
        this.washingMachineModel = group;
        this.modelLoaded = true;
    }

    createParticles() {
        const count = this.isMobile ? 400 : 1200;
        const geometry = new THREE.BufferGeometry();
        const positions = new Float32Array(count * 3);
        const velocities = [];

        for (let i = 0; i < count; i++) {
            positions[i * 3] = (Math.random() - 0.5) * 40;
            positions[i * 3 + 1] = (Math.random() - 0.5) * 25;
            positions[i * 3 + 2] = (Math.random() - 0.5) * 30 - 5;
            velocities.push({
                x: (Math.random() - 0.5) * 0.02,
                y: Math.random() * 0.01 + 0.005,
                z: (Math.random() - 0.5) * 0.01
            });
        }

        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        const texture = this.createParticleTexture();
        const material = new THREE.PointsMaterial({
            color: 0x60A5FA,
            size: this.isMobile ? 0.08 : 0.1,
            map: texture,
            transparent: true,
            opacity: 0.5,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            sizeAttenuation: true
        });

        this.particles = new THREE.Points(geometry, material);
        this.particleVelocities = velocities;
        this.particleCount = count;
        this.scene.add(this.particles);
        this.objects.push(this.particles);
    }

    createParticleTexture() {
        const canvas = document.createElement('canvas');
        canvas.width = 32;
        canvas.height = 32;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createRadialGradient(16, 16, 0, 16, 16, 16);
        gradient.addColorStop(0, 'rgba(255,255,255,1)');
        gradient.addColorStop(0.3, 'rgba(200,220,255,0.6)');
        gradient.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, 32, 32);
        return new THREE.CanvasTexture(canvas);
    }

    createBubbles() {
        const count = this.isMobile ? 12 : 30;

        for (let i = 0; i < count; i++) {
            const size = Math.random() * 0.35 + 0.08;
            const geometry = new THREE.SphereGeometry(size, 16, 16);
            const material = new THREE.MeshPhysicalMaterial({
                color: 0x60A5FA,
                transparent: true,
                opacity: 0.15 + Math.random() * 0.08,
                roughness: 0.1,
                metalness: 0,
                clearcoat: 0.8,
                clearcoatRoughness: 0.2,
                envMapIntensity: 0.5,
                side: THREE.DoubleSide
            });

            const bubble = new THREE.Mesh(geometry, material);
            bubble.position.set(
                (Math.random() - 0.5) * 28,
                (Math.random() - 0.5) * 14 - 2,
                (Math.random() - 0.5) * 18 - 5
            );

            bubble.userData = {
                floatSpeed: Math.random() * 0.3 + 0.1,
                floatOffset: Math.random() * Math.PI * 2,
                initialX: bubble.position.x,
                initialY: bubble.position.y,
                rotationSpeed: (Math.random() - 0.5) * 0.01
            };

            this.scene.add(bubble);
            this.objects.push(bubble);
            this.bubbles = this.bubbles || [];
            this.bubbles.push(bubble);
        }
    }

    createFabricWave() {
        const width = this.isMobile ? 20 : 30;
        const depth = this.isMobile ? 15 : 22;
        const segments = this.isMobile ? 32 : 64;

        const geometry = new THREE.PlaneGeometry(width, depth, segments, segments);
        geometry.rotateX(-Math.PI / 2);

        const material = new THREE.MeshPhysicalMaterial({
            color: 0x1E3A5F,
            transparent: true,
            opacity: 0.12,
            roughness: 0.8,
            metalness: 0.2,
            side: THREE.DoubleSide
        });

        this.fabricWave = new THREE.Mesh(geometry, material);
        this.fabricWave.position.y = -6.5;
        this.fabricWave.position.z = -12;

        const pos = geometry.attributes.position;
        this.fabricOriginalPos = new Float32Array(pos.array);

        this.scene.add(this.fabricWave);
        this.objects.push(this.fabricWave);

        // Wireframe overlay
        if (!this.isMobile) {
            const wireMat = new THREE.MeshBasicMaterial({
                color: 0x2563EB,
                wireframe: true,
                transparent: true,
                opacity: 0.04
            });
            this.fabricWire = new THREE.Mesh(geometry.clone(), wireMat);
            this.fabricWire.position.y = -6.5;
            this.fabricWire.position.z = -12;
            this.scene.add(this.fabricWire);
            this.objects.push(this.fabricWire);
        }
    }

    createLightReflections() {
        const streakMat = new THREE.MeshBasicMaterial({
            color: 0x2563EB,
            transparent: true,
            opacity: 0.03,
            side: THREE.DoubleSide
        });

        for (let i = 0; i < 6; i++) {
            const width = Math.random() * 6 + 1;
            const height = Math.random() * 0.04 + 0.01;
            const geo = new THREE.PlaneGeometry(width, height);
            const streak = new THREE.Mesh(geo, streakMat);
            streak.position.set(
                (Math.random() - 0.5) * 28,
                (Math.random() - 0.5) * 14,
                (Math.random() - 0.5) * 14 - 8
            );
            streak.rotation.z = (Math.random() - 0.5) * 0.5;
            streak.rotation.x = (Math.random() - 0.5) * 0.3;
            this.scene.add(streak);
            this.objects.push(streak);
        }
    }

    setupInteraction() {
        this.onMouseMove = this.onMouseMove.bind(this);
        document.addEventListener('mousemove', this.onMouseMove, { passive: true });

        this.onTouchMove = this.onTouchMove.bind(this);
        document.addEventListener('touchmove', this.onTouchMove, { passive: true });
    }

    onMouseMove(event) {
        this.targetMouse.x = (event.clientX / window.innerWidth) * 2 - 1;
        this.targetMouse.y = -(event.clientY / window.innerHeight) * 2 + 1;
    }

    onTouchMove(event) {
        if (event.touches.length > 0) {
            this.targetMouse.x = (event.touches[0].clientX / window.innerWidth) * 2 - 1;
            this.targetMouse.y = -(event.touches[0].clientY / window.innerHeight) * 2 + 1;
        }
    }

    onResize() {
        const { innerWidth, innerHeight } = window;
        this.camera.aspect = innerWidth / innerHeight;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(innerWidth, innerHeight);
        this.isMobile = window.innerWidth < 768;
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, this.isMobile ? 1 : 2));
    }

    animate() {
        this.animationId = requestAnimationFrame(() => this.animate());
        const delta = this.clock.getDelta();
        const elapsedTime = this.clock.getElapsedTime();

        // Smooth mouse interpolation
        this.mouse.x += (this.targetMouse.x - this.mouse.x) * 0.05;
        this.mouse.y += (this.targetMouse.y - this.mouse.y) * 0.05;

        // Subtle camera motion
        this.camera.position.x = Math.sin(elapsedTime * 0.05) * 1.5 + this.mouse.x * 0.8;
        this.camera.position.y = 2 + Math.sin(elapsedTime * 0.03) * 0.5 + this.mouse.y * 0.3;
        this.camera.lookAt(0, 0, -5);

        // Update particles
        this.updateParticles(delta);

        // Update bubbles
        this.updateBubbles(elapsedTime);

        // Update fabric wave
        this.updateFabricWave(elapsedTime);

        // Update 3D model
        this.updateModel(elapsedTime);

        this.renderer.render(this.scene, this.camera);
    }

    updateParticles(delta) {
        if (!this.particles) return;
        const positions = this.particles.geometry.attributes.position.array;

        for (let i = 0; i < this.particleCount; i++) {
            positions[i * 3] += this.particleVelocities[i].x * delta * 30;
            positions[i * 3 + 1] += this.particleVelocities[i].y * delta * 30;
            positions[i * 3 + 2] += this.particleVelocities[i].z * delta * 10;

            if (positions[i * 3 + 1] > 12) {
                positions[i * 3] = (Math.random() - 0.5) * 40;
                positions[i * 3 + 1] = -10;
                positions[i * 3 + 2] = (Math.random() - 0.5) * 30 - 5;
            }

            positions[i * 3] += this.mouse.x * 0.002;
        }

        this.particles.geometry.attributes.position.needsUpdate = true;
    }

    updateBubbles(elapsedTime) {
        if (!this.bubbles) return;

        this.bubbles.forEach((bubble) => {
            const ud = bubble.userData;
            bubble.position.x = ud.initialX + Math.sin(elapsedTime * ud.floatSpeed + ud.floatOffset) * 1.5 + this.mouse.x * 0.3;
            bubble.position.y = ud.initialY + Math.sin(elapsedTime * ud.floatSpeed * 0.7 + ud.floatOffset) * 1.2 + this.mouse.y * 0.2;
            bubble.position.y += Math.sin(elapsedTime * 0.5 + ud.floatOffset) * 0.2;
            bubble.rotation.x += ud.rotationSpeed;
            bubble.rotation.z += ud.rotationSpeed * 0.7;
            bubble.material.opacity = (0.15 + Math.sin(elapsedTime * 0.5 + ud.floatOffset) * 0.05) + 0.08;
        });
    }

    updateFabricWave(elapsedTime) {
        if (!this.fabricWave) return;

        const pos = this.fabricWave.geometry.attributes.position;
        const array = pos.array;
        const original = this.fabricOriginalPos;

        for (let i = 0; i < array.length; i += 3) {
            const x = original[i];
            const z = original[i + 2];
            const wave1 = Math.sin(x * 0.3 + elapsedTime * 0.4) * 0.3;
            const wave2 = Math.sin(z * 0.2 + elapsedTime * 0.3) * 0.2;
            const wave3 = Math.sin((x + z) * 0.15 + elapsedTime * 0.2) * 0.15;
            array[i + 1] = original[i + 1] + wave1 + wave2 + wave3;
        }

        pos.needsUpdate = true;
        this.fabricWave.geometry.computeVertexNormals();

        if (this.fabricWire) {
            const wirePos = this.fabricWire.geometry.attributes.position;
            const wireArray = wirePos.array;
            for (let i = 0; i < wireArray.length; i += 3) {
                const x = original[i];
                const z = original[i + 2];
                const wave1 = Math.sin(x * 0.3 + elapsedTime * 0.4) * 0.3;
                const wave2 = Math.sin(z * 0.2 + elapsedTime * 0.3) * 0.2;
                const wave3 = Math.sin((x + z) * 0.15 + elapsedTime * 0.2) * 0.15;
                wireArray[i + 1] = original[i + 1] + wave1 + wave2 + wave3;
            }
            wirePos.needsUpdate = true;
        }
    }

    updateModel(elapsedTime) {
        if (!this.modelLoaded || !this.washingMachineModel) return;

        const model = this.washingMachineModel;
        const ud = model.userData;

        // Gentle floating
        model.position.y = ud.initialY + Math.sin(elapsedTime * ud.floatSpeed + ud.floatOffset) * ud.floatAmp;

        // Slow rotation
        model.rotation.y = ud.initialRotY + Math.sin(elapsedTime * ud.rotSpeed * 8 + ud.floatOffset) * 0.08;

        // Subtle lean
        model.rotation.z = Math.sin(elapsedTime * ud.floatSpeed * 0.5 + ud.floatOffset) * 0.02;

        // Mouse influence — partial rotation toward cursor
        model.rotation.y += this.mouse.x * ud.mouseInfluence;
        model.position.x += this.mouse.x * 0.02;
    }

    dispose() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }

        document.removeEventListener('mousemove', this.onMouseMove);
        document.removeEventListener('touchmove', this.onTouchMove);
        window.removeEventListener('resize', this.onResize);

        // Dispose all tracked objects
        this.objects.forEach(obj => {
            if (obj.traverse) {
                obj.traverse((child) => {
                    if (child.isMesh) {
                        if (child.geometry) child.geometry.dispose();
                        if (child.material) {
                            if (child.material.map) child.material.map.dispose();
                            child.material.dispose();
                        }
                    }
                });
            } else {
                if (obj.geometry) obj.geometry.dispose();
                if (obj.material) {
                    if (obj.material.map) obj.material.map.dispose();
                    obj.material.dispose();
                }
            }
            this.scene.remove(obj);
        });

        // Dispose particles specifically
        if (this.particles) {
            if (this.particles.geometry) this.particles.geometry.dispose();
            if (this.particles.material) {
                if (this.particles.material.map) this.particles.material.map.dispose();
                this.particles.material.dispose();
            }
        }

        this.renderer.dispose();
        if (this.renderer.domElement && this.renderer.domElement.parentNode) {
            this.renderer.domElement.parentNode.removeChild(this.renderer.domElement);
        }
    }
}

// Export factory function
export function initLaundryBackground(container) {
    let instance = null;

    function init() {
        if (!instance) {
            instance = new LaundryBackground(container);
        }
        return instance;
    }

    function destroy() {
        if (instance) {
            instance.dispose();
            instance = null;
        }
    }

    return { init, destroy };
}

export default LaundryBackground;