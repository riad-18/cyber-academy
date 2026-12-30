import React, { Component, useEffect, useMemo, useRef } from 'react';
import { Canvas, useFrame } from '@react-three/fiber';
import gsap from 'gsap';
import * as THREE from 'three';
import {
    buildBrimGeometry,
    buildCrownGeometry,
    buildHatbandGeometry,
    buildInnerCapGeometry,
    createFeltTextures,
    createGrosgrainTexture,
    createRimGlowMaterial,
    getBowPlacement,
} from './buildMafiaHat.js';

const HAT_COLORS = {
    blue: { accent: '#3b82f6', rimIntensity: 1.55, pipingIntensity: 1.45, rimLight: 4.5 },
    white: { accent: '#f4f5f7', rimIntensity: 1.15, pipingIntensity: 1.05, rimLight: 3.3 },
    red: { accent: '#e11d48', rimIntensity: 1.65, pipingIntensity: 1.55, rimLight: 4.8 },
};

const BASE_ROT = { x: 0.25, y: -0.58, z: -0.14 };
const SPIN_DURATION_S = 0.85;
const SWITCH_MIDPOINT_S = 0.35;

function canUseWebGL() {
    try {
        const canvas = document.createElement('canvas');
        return Boolean(
            window.WebGLRenderingContext &&
                (canvas.getContext('webgl2') || canvas.getContext('webgl')),
        );
    } catch {
        return false;
    }
}

class WebGLErrorBoundary extends Component {
    constructor(props) {
        super(props);
        this.state = { hasError: false };
    }

    static getDerivedStateFromError() {
        return { hasError: true };
    }

    componentDidCatch() {
        if (this.props.onError) {
            this.props.onError();
        }
    }

    render() {
        if (this.state.hasError) {
            return null;
        }
        return this.props.children;
    }
}

function MafiaHatRig({ activeHat, onSwitchLock, dragRef }) {
    const floatGroupRef = useRef(null);
    const spinGroupRef = useRef(null);
    const leftRimRef = useRef(null);
    const rightRimRef = useRef(null);
    const underLightRef = useRef(null);
    const pipingMatRef = useRef(null);

    const hasMountedRef = useRef(false);
    const currentHatRef = useRef(activeHat);
    const mouseRef = useRef({ x: 0, y: 0 });
    const spinTimelineRef = useRef(null);

    const reducedMotion = useMemo(() => {
        if (typeof window === 'undefined' || !window.matchMedia) return false;
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }, []);

    const initialSpec = HAT_COLORS[activeHat] || HAT_COLORS.red;

    const assets = useMemo(() => {
        const crownGeo = buildCrownGeometry();
        const { brimGeometry, rimPipingGeometry } = buildBrimGeometry();
        const bandGeo = buildHatbandGeometry();
        const capGeo = buildInnerCapGeometry();
        const bowPlacement = getBowPlacement();
        const feltTextures = createFeltTextures();
        const grosgrainTex = createGrosgrainTexture();
        const rimMaterial = createRimGlowMaterial(initialSpec.accent);
        rimMaterial.uniforms.uIntensity.value = initialSpec.rimIntensity;

        return {
            crownGeo,
            brimGeometry,
            rimPipingGeometry,
            bandGeo,
            capGeo,
            bowPlacement,
            feltTextures,
            grosgrainTex,
            rimMaterial,
        };
    }, []); // eslint-disable-line react-hooks/exhaustive-deps

    // Dispose all procedural geometries, textures, and shaders cleanly on unmount.
    useEffect(() => {
        return () => {
            assets.crownGeo.dispose();
            assets.brimGeometry.dispose();
            assets.rimPipingGeometry.dispose();
            assets.bandGeo.dispose();
            assets.capGeo.dispose();
            assets.feltTextures.bumpMap.dispose();
            assets.feltTextures.roughnessMap.dispose();
            assets.grosgrainTex.dispose();
            assets.rimMaterial.dispose();
            if (spinTimelineRef.current) {
                spinTimelineRef.current.kill();
            }
        };
    }, [assets]);

    // Track subtle pointer parallax across the hero without blocking page controls.
    useEffect(() => {
        if (reducedMotion) return undefined;

        const handleMove = (event) => {
            mouseRef.current.x = (event.clientX / window.innerWidth) * 2 - 1;
            mouseRef.current.y = (event.clientY / window.innerHeight) * 2 - 1;
        };

        window.addEventListener('pointermove', handleMove, { passive: true });
        return () => window.removeEventListener('pointermove', handleMove);
    }, [reducedMotion]);

    // Initial drop-in spin on mount (matches docs/06 choreography).
    useEffect(() => {
        const spinGroup = spinGroupRef.current;
        if (!spinGroup) return;

        if (reducedMotion) {
            spinGroup.position.set(0, -0.05, 0);
            spinGroup.rotation.set(BASE_ROT.x, BASE_ROT.y, BASE_ROT.z);
            hasMountedRef.current = true;
            return;
        }

        spinGroup.position.set(0, 4.2, 0);
        spinGroup.rotation.set(BASE_ROT.x + 0.08, BASE_ROT.y - Math.PI * 6, 0.25);

        const tl = gsap.timeline({
            onComplete: () => {
                hasMountedRef.current = true;
            },
        });

        tl.to(
            spinGroup.position,
            { y: -0.05, duration: 1.1, ease: 'power4.out' },
            0,
        ).to(
            spinGroup.rotation,
            {
                x: BASE_ROT.x,
                y: BASE_ROT.y,
                z: BASE_ROT.z,
                duration: 1.1,
                ease: 'power4.out',
            },
            0,
        );

        spinTimelineRef.current = tl;
        return () => tl.kill();
    }, [reducedMotion]);

    // Whip-spin and morph rim/light colors at peak spin velocity on team switch.
    useEffect(() => {
        if (!hasMountedRef.current) {
            // If user clicks before initial drop finishes, still update colors cleanly.
            if (currentHatRef.current === activeHat) return;
        }

        if (currentHatRef.current === activeHat) return;
        currentHatRef.current = activeHat;

        const spec = HAT_COLORS[activeHat] || HAT_COLORS.red;
        const targetColor = new THREE.Color(spec.accent);
        const spinGroup = spinGroupRef.current;

        const applyColors = (duration) => {
            const uniforms = assets.rimMaterial.uniforms;
            gsap.to(uniforms.uColor.value, {
                r: targetColor.r,
                g: targetColor.g,
                b: targetColor.b,
                duration,
                ease: 'power2.out',
            });
            gsap.to(uniforms.uIntensity, {
                value: spec.rimIntensity,
                duration,
                ease: 'power2.out',
            });

            if (pipingMatRef.current) {
                gsap.to(pipingMatRef.current.color, {
                    r: targetColor.r,
                    g: targetColor.g,
                    b: targetColor.b,
                    duration,
                });
                gsap.to(pipingMatRef.current.emissive, {
                    r: targetColor.r,
                    g: targetColor.g,
                    b: targetColor.b,
                    duration,
                });
                gsap.to(pipingMatRef.current, {
                    emissiveIntensity: spec.pipingIntensity,
                    duration,
                });
            }

            for (const lightRef of [leftRimRef, rightRimRef, underLightRef]) {
                if (lightRef.current) {
                    gsap.to(lightRef.current.color, {
                        r: targetColor.r,
                        g: targetColor.g,
                        b: targetColor.b,
                        duration,
                    });
                }
            }
            if (leftRimRef.current) {
                gsap.to(leftRimRef.current, { intensity: spec.rimLight, duration });
            }
            if (rightRimRef.current) {
                gsap.to(rightRimRef.current, { intensity: spec.rimLight * 0.85, duration });
            }
        };

        if (reducedMotion || !spinGroup) {
            applyColors(0.28);
            return;
        }

        if (spinTimelineRef.current) {
            spinTimelineRef.current.kill();
        }

        onSwitchLock(true);

        const tl = gsap.timeline({
            onComplete: () => {
                onSwitchLock(false);
            },
        });

        tl.to(
            spinGroup.rotation,
            {
                y: `+=${Math.PI * 4}`,
                duration: SPIN_DURATION_S,
                ease: 'expo.inOut',
            },
            0,
        )
            .to(
                spinGroup.position,
                { y: 0.38, duration: SPIN_DURATION_S * 0.45, ease: 'power2.out' },
                0,
            )
            .to(
                spinGroup.position,
                { y: -0.05, duration: SPIN_DURATION_S * 0.55, ease: 'power2.inOut' },
                SPIN_DURATION_S * 0.45,
            )
            .add(() => applyColors(0.26), SWITCH_MIDPOINT_S);

        spinTimelineRef.current = tl;
    }, [activeHat, assets, onSwitchLock, reducedMotion]);

    // Idle float, mouse parallax, and smooth spring-back after user drags.
    useFrame((state, delta) => {
        const group = floatGroupRef.current;
        if (!group) return;

        const dt = Math.min(delta, 0.05);
        const drag = dragRef.current;

        if (!drag.active) {
            drag.rotY = THREE.MathUtils.damp(drag.rotY, 0, 3.2, dt);
            drag.rotX = THREE.MathUtils.damp(drag.rotX, 0, 3.2, dt);
        }

        if (reducedMotion) {
            group.position.y = 0;
            group.rotation.y = drag.rotY;
            group.rotation.x = drag.rotX;
            return;
        }

        const t = state.clock.elapsedTime;
        group.position.y = Math.sin(t * 1.18) * 0.085;
        group.rotation.z = Math.sin(t * 0.65) * 0.025;

        const targetRotY = mouseRef.current.x * 0.22 + drag.rotY;
        const targetRotX = mouseRef.current.y * 0.1 + drag.rotX;

        group.rotation.y = THREE.MathUtils.damp(group.rotation.y, targetRotY, 4.5, dt);
        group.rotation.x = THREE.MathUtils.damp(group.rotation.x, targetRotX, 4.5, dt);
    });

    return (
        <>
            <ambientLight intensity={0.48} color="#f8fafc" />
            <directionalLight position={[-2.6, 4.5, 3.8]} intensity={1.75} color="#f8fafc" />
            <directionalLight position={[3.2, 1.4, 2.4]} intensity={0.72} color="#cbd5e1" />

            <directionalLight
                ref={leftRimRef}
                position={[-3.4, 2.3, -3.5]}
                intensity={initialSpec.rimLight}
                color={initialSpec.accent}
            />
            <directionalLight
                ref={rightRimRef}
                position={[3.4, 1.2, -3.1]}
                intensity={initialSpec.rimLight * 0.85}
                color={initialSpec.accent}
            />
            <pointLight
                ref={underLightRef}
                position={[0, -2.1, 1.5]}
                intensity={1.4}
                distance={7}
                decay={2}
                color={initialSpec.accent}
            />

            <group ref={floatGroupRef}>
                <group ref={spinGroupRef} scale={0.92}>
                    {/* Sculpted felt crown */}
                    <mesh geometry={assets.crownGeo}>
                        <meshStandardMaterial
                            color="#16161b"
                            roughness={0.86}
                            metalness={0.04}
                            bumpMap={assets.feltTextures.bumpMap}
                            bumpScale={0.018}
                            roughnessMap={assets.feltTextures.roughnessMap}
                        />
                    </mesh>

                    {/* Solid dark underside so tilted angles never look hollow */}
                    <mesh geometry={assets.capGeo}>
                        <meshStandardMaterial color="#09090c" roughness={0.95} metalness={0} />
                    </mesh>

                    {/* Classic wide mafia snap-brim */}
                    <mesh geometry={assets.brimGeometry}>
                        <meshStandardMaterial
                            color="#15151a"
                            roughness={0.85}
                            metalness={0.05}
                            bumpMap={assets.feltTextures.bumpMap}
                            bumpScale={0.018}
                            roughnessMap={assets.feltTextures.roughnessMap}
                        />
                    </mesh>

                    {/* Satin grosgrain silk hatband */}
                    <mesh geometry={assets.bandGeo}>
                        <meshStandardMaterial
                            color="#0f1014"
                            roughness={0.38}
                            metalness={0.18}
                            bumpMap={assets.grosgrainTex}
                            bumpScale={0.014}
                        />
                    </mesh>

                    {/* Classic tailored left-side grosgrain bow & center keeper */}
                    <group position={assets.bowPlacement.position} rotation={assets.bowPlacement.rotation}>
                        <mesh position={[-0.085, 0, 0.01]} rotation={[0, 0, 0.06]} scale={[1.35, 0.85, 0.36]}>
                            <boxGeometry args={[0.13, 0.16, 0.06]} />
                            <meshStandardMaterial
                                color="#121318"
                                roughness={0.36}
                                metalness={0.2}
                                bumpMap={assets.grosgrainTex}
                                bumpScale={0.01}
                            />
                        </mesh>
                        <mesh position={[0.085, 0, 0.01]} rotation={[0, 0, -0.06]} scale={[1.35, 0.85, 0.36]}>
                            <boxGeometry args={[0.13, 0.16, 0.06]} />
                            <meshStandardMaterial
                                color="#121318"
                                roughness={0.36}
                                metalness={0.2}
                                bumpMap={assets.grosgrainTex}
                                bumpScale={0.01}
                            />
                        </mesh>
                        <mesh position={[0, 0, 0.018]}>
                            <boxGeometry args={[0.055, 0.215, 0.042]} />
                            <meshStandardMaterial
                                color="#0d0e12"
                                roughness={0.34}
                                metalness={0.22}
                                bumpMap={assets.grosgrainTex}
                                bumpScale={0.01}
                            />
                        </mesh>
                    </group>

                    {/* Razor-sharp outer brim rim accent tube */}
                    <mesh geometry={assets.rimPipingGeometry}>
                        <meshStandardMaterial
                            ref={pipingMatRef}
                            color={initialSpec.accent}
                            emissive={initialSpec.accent}
                            emissiveIntensity={initialSpec.pipingIntensity}
                            roughness={0.25}
                            metalness={0.1}
                            toneMapped={false}
                        />
                    </mesh>

                    {/* Additive Fresnel rim-glow shell matching the iconic felt edge lighting */}
                    <mesh geometry={assets.crownGeo} scale={1.003} material={assets.rimMaterial} />
                    <mesh geometry={assets.brimGeometry} scale={[1.002, 1.01, 1.002]} material={assets.rimMaterial} />
                </group>
            </group>
        </>
    );
}

export default function MafiaHatScene({ activeHat, onReady, onFallback, onSwitchLock }) {
    const dragRef = useRef({ active: false, startX: 0, startY: 0, startRotY: 0, startRotX: 0, rotY: 0, rotX: 0 });
    const supported = useMemo(() => canUseWebGL(), []);

    useEffect(() => {
        if (!supported && onFallback) {
            onFallback();
        }
    }, [supported, onFallback]);

    if (!supported) {
        return null;
    }

    const handlePointerDown = (event) => {
        dragRef.current.active = true;
        dragRef.current.startX = event.clientX;
        dragRef.current.startY = event.clientY;
        dragRef.current.startRotY = dragRef.current.rotY;
        dragRef.current.startRotX = dragRef.current.rotX;
        event.currentTarget.setPointerCapture?.(event.pointerId);
    };

    const handlePointerMove = (event) => {
        if (!dragRef.current.active) return;
        const dx = event.clientX - dragRef.current.startX;
        const dy = event.clientY - dragRef.current.startY;
        dragRef.current.rotY = dragRef.current.startRotY + dx * 0.012;
        dragRef.current.rotX = THREE.MathUtils.clamp(dragRef.current.startRotX + dy * 0.008, -0.55, 0.75);
    };

    const handlePointerUp = () => {
        dragRef.current.active = false;
    };

    return (
        <WebGLErrorBoundary onError={onFallback}>
            <div
                className="hero-hat-canvas-wrap"
                onPointerDown={handlePointerDown}
                onPointerMove={handlePointerMove}
                onPointerUp={handlePointerUp}
                onPointerCancel={handlePointerUp}
                onPointerLeave={handlePointerUp}
            >
                <Canvas
                    dpr={[1, 2]}
                    camera={{ position: [0, 0.72, 7.15], fov: 35, near: 0.1, far: 50 }}
                    gl={{
                        alpha: true,
                        antialias: true,
                        powerPreference: 'high-performance',
                        toneMapping: THREE.ACESFilmicToneMapping,
                        toneMappingExposure: 1.15,
                    }}
                    onCreated={({ gl }) => {
                        gl.setClearColor(0x000000, 0);
                        gl.domElement.addEventListener('webglcontextlost', (event) => {
                            event.preventDefault();
                            if (onFallback) onFallback();
                        });
                        if (onReady) onReady();
                    }}
                >
                    <MafiaHatRig activeHat={activeHat} onSwitchLock={onSwitchLock} dragRef={dragRef} />
                </Canvas>
            </div>
        </WebGLErrorBoundary>
    );
}
