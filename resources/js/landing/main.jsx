import React, { useCallback, useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import MafiaHatScene from './MafiaHatScene.jsx';

const DEFAULT_HATS = {
    blue: {
        label: 'Blue Hat',
        title: 'BLUE HAT',
        eyebrow: '01 / DEFENSIVE & BLUE TEAM',
        headline: 'Threat detection, packet forensics & resilient defense.',
        desc: 'Master Wireshark traffic analysis, defensive architecture, and incident response—carried directly into your Academy workspace.',
    },
    white: {
        label: 'White Hat',
        title: 'WHITE HAT',
        eyebrow: '02 / ETHICAL & WHITE HAT',
        headline: 'Authorized testing, ethics & security engineering.',
        desc: 'Learn how ethical hackers uncover vulnerabilities responsibly, write clean security reports, and protect real systems.',
    },
    red: {
        label: 'Red Hat',
        title: 'RED HAT',
        eyebrow: '03 / OFFENSIVE & RED HAT',
        headline: 'Adversarial simulation, recon & active probing.',
        desc: 'Explore Nmap reconnaissance, attack surface mapping, and offensive security tactics in controlled, beginner-friendly labs.',
    },
};

const STORAGE_KEY = 'cyberAcademy.hat';
const SWITCH_MIDPOINT_MS = 350;
const $ = (id) => document.getElementById(id);

function loadHats() {
    const root = $('hat-hero-root');
    if (!root || !root.dataset.hats) {
        return DEFAULT_HATS;
    }

    try {
        const parsed = JSON.parse(root.dataset.hats);
        return parsed && typeof parsed === 'object' ? { ...DEFAULT_HATS, ...parsed } : DEFAULT_HATS;
    } catch {
        return DEFAULT_HATS;
    }
}

const HATS = loadHats();

function applyDomTheme(hatKey) {
    const data = HATS[hatKey] || HATS.red;

    document.documentElement.dataset.hat = hatKey;
    localStorage.setItem(STORAGE_KEY, hatKey);

    const heroTitle = $('heroTitle');
    const hatSelectLabel = $('hatSelectLabel');
    const eyebrow = $('eyebrow');
    const headline = $('headline');
    const desc = $('desc');

    if (heroTitle) heroTitle.textContent = data.title;
    if (hatSelectLabel) hatSelectLabel.textContent = data.label;
    if (eyebrow) eyebrow.textContent = data.eyebrow;
    if (headline) headline.textContent = data.headline;
    if (desc) desc.textContent = data.desc;

    document.querySelectorAll('[data-hat-img]').forEach((img) => {
        img.classList.toggle('active', img.dataset.hatImg === hatKey);
    });

    document.querySelectorAll('[data-set-hat]').forEach((el) => {
        el.classList.toggle('active', el.dataset.setHat === hatKey);
    });
}

function getInitialHat() {
    const saved = localStorage.getItem(STORAGE_KEY);
    return HATS[saved] ? saved : 'red';
}

function LandingHatIsland() {
    const [activeHat, setActiveHat] = useState(getInitialHat);
    const lockedRef = useRef(false);
    const midpointTimerRef = useRef(null);

    const handleReady = useCallback(() => {
        document.querySelector('.hero-hats')?.classList.add('is-3d-ready');
    }, []);

    const handleFallback = useCallback(() => {
        document.querySelector('.hero-hats')?.classList.remove('is-3d-ready');
    }, []);

    const handleSwitchLock = useCallback((isLocked) => {
        lockedRef.current = isLocked;
        document.querySelectorAll('[data-set-hat]').forEach((el) => {
            if (el.tagName === 'BUTTON') {
                el.disabled = isLocked;
            }
            el.setAttribute('aria-disabled', String(isLocked));
        });
    }, []);

    // Connect the existing navbar dropdown and bottom segmented controls without altering the UI.
    useEffect(() => {
        const reducedMotion = Boolean(
            window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        );
        const btn = $('hatSelectBtn');
        const menu = $('hatMenu');

        const closeMenu = () => {
            if (!menu || !btn) return;
            menu.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        };

        const handleSelectHat = (nextHat) => {
            const key = HATS[nextHat] ? nextHat : 'red';
            closeMenu();

            if (lockedRef.current) return;

            setActiveHat((prev) => {
                if (prev === key) return prev;

                document.querySelectorAll('[data-set-hat]').forEach((el) => {
                    el.classList.toggle('active', el.dataset.setHat === key);
                });

                const is3dActive = document.querySelector('.hero-hats')?.classList.contains('is-3d-ready');
                if (reducedMotion || !is3dActive) {
                    applyDomTheme(key);
                } else {
                    window.clearTimeout(midpointTimerRef.current);
                    midpointTimerRef.current = window.setTimeout(() => applyDomTheme(key), SWITCH_MIDPOINT_MS);
                }

                return key;
            });
        };

        const onTriggerClick = (event) => {
            handleSelectHat(event.currentTarget.dataset.setHat);
        };

        const onMenuToggle = (event) => {
            event.stopPropagation();
            if (!menu || !btn) return;
            const open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', String(open));
        };

        const onKeyDown = (event) => {
            if (event.key === 'Escape') closeMenu();
        };

        const triggers = Array.from(document.querySelectorAll('[data-set-hat]'));
        triggers.forEach((el) => el.addEventListener('click', onTriggerClick));
        btn?.addEventListener('click', onMenuToggle);
        document.addEventListener('click', closeMenu);
        document.addEventListener('keydown', onKeyDown);

        return () => {
            window.clearTimeout(midpointTimerRef.current);
            triggers.forEach((el) => el.removeEventListener('click', onTriggerClick));
            btn?.removeEventListener('click', onMenuToggle);
            document.removeEventListener('click', closeMenu);
            document.removeEventListener('keydown', onKeyDown);
        };
    }, []);

    return (
        <MafiaHatScene
            activeHat={activeHat}
            onReady={handleReady}
            onFallback={handleFallback}
            onSwitchLock={handleSwitchLock}
        />
    );
}

// Hydrate text and fallback images immediately before WebGL mounts.
const initialHat = getInitialHat();
applyDomTheme(initialHat);

const mountEl = $('hat-hero-3d');
if (mountEl) {
    createRoot(mountEl).render(<LandingHatIsland />);
}
