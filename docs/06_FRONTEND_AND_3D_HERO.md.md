# 06 — Frontend Architecture, Theme Bridge & 3D Hat Hero

> **Navigation:** [← 05 — Backend & API](./05_BACKEND_AND_API.md) | [Index](./README.md) | [07 — DevOps & CI/CD →](./07_DEVOPS_DOCKER_CICD.md)

## What This File Is For
Our frontend is split into **two visual worlds** inside one Vite build:
1. **Part A (Teammates 1–5):** The Academy, Quiz Runner, Certificate Viewer, and Admin Cockpit built with **Laravel Blade + Tailwind CSS v4 + Vanilla JS**.
2. **Part B (Tech Lead ONLY):** The full-bleed **3D Spinning Hat Landing Page** (`/`) built as an isolated **React + Three.js (R3F) + GSAP** island.

## Watch Before Writing Frontend Code
* **Blade Layouts & Components (Teammates 1–5):** [Create a Layout File Using Blade Components (Laracasts)](https://www.youtube.com/watch?v=H5R3vV38QiM)
* **Tailwind CSS v4 Basics (Teammates 1–5):** [Tailwind CSS v4 Full Course (JavaScript Mastery)](https://www.youtube.com/watch?v=6biMWgD6_JY)
* **Tailwind CSS v4 Theme Variables (Teammate 1):** [The NEW CSS-first configuration with Tailwind CSS v4 (Lukas)](https://www.youtube.com/watch?v=bupetqS1SMU)
* **3D Product Showcase (Tech Lead Only):** [This 3D Animation Makes Your Product Page Feel Alive — GSAP & Three.js (Codegrid)](https://www.youtube.com/watch?v=gIPk9j4byQs) & [React Three Fiber — How to Animate 3D Models (Wawa Sensei)](https://www.youtube.com/watch?v=mdj7Z3PCxRg)

---

## Strict Directory Map (Do Not Cross Boundaries)

| Folder | Owner | What Goes Here |
| :--- | :--- | :--- |
| `resources/css/app.css` | Teammate 1 + Tech Lead | Tailwind v4 `@import`, `@theme`, and Red/White/Black CSS tokens |
| `resources/views/layouts/` | Teammate 1 | `app.blade.php`, `admin.blade.php`, `_navbar.blade.php`, `_footer.blade.php` |
| `resources/views/academy/` | Teammate 2 | Course catalog, lesson reader, Wireshark/Nmap command cards |
| `resources/views/quiz/` | Teammate 3 | Quiz runner, score result, printable certificate |
| `resources/views/admin/` | Teammates 4 & 5 | Dashboard charts (`dashboard/`) and CRUD forms (`manage/`) |
| `resources/js/academy/` | Teammates 1, 3, 4 | Plain Vanilla JS (`theme-sync.js`, `quiz.js`, `charts.js`) |
| `resources/js/landing/` | **Tech Lead ONLY** | React JSX, Three.js scene, GSAP hat spin choreography |
| `public/models/` | **Tech Lead ONLY** | Draco-compressed `.glb` 3D hat model (`fedora-draco.glb`) |

---

## Part A — For the Team (Blade + Tailwind v4 + Theme Bridge)

### 1. The Red / White / Black Theme Bridge (`resources/css/app.css`)
When a user selects a hat on the 3D landing page, we store `localStorage.setItem('cyber_hat_theme', 'red' | 'white' | 'black')` and set `data-theme="..."` on `<html>`. Teammates NEVER hardcode hex colors—always use semantic theme classes (`bg-surface`, `text-ink`, `bg-accent`, `border-accent`):

```css
@import "tailwindcss";

@theme {
  --font-display: "Space Grotesk", sans-serif;
  --font-sans: "Inter", sans-serif;
  --font-mono: "JetBrains Mono", monospace;

  --color-surface: var(--theme-surface);
  --color-panel: var(--theme-panel);
  --color-ink: var(--theme-ink);
  --color-muted: var(--theme-muted);
  --color-accent: var(--theme-accent);
  --color-accent-glow: var(--theme-accent-glow);
}

/* Default / Red Hat Theme */
:root,
[data-theme="red"] {
  --theme-surface: #090506;
  --theme-panel: #140b0e;
  --theme-ink: #f8fafc;
  --theme-muted: #94a3b8;
  --theme-accent: #e11d48;
  --theme-accent-glow: rgba(225, 29, 72, 0.35);
}

/* White Hat Theme (High-trust clean slate with crisp ice-cyan accent) */
[data-theme="white"] {
  --theme-surface: #f4f6f9;
  --theme-panel: #ffffff;
  --theme-ink: #0f172a;
  --theme-muted: #475569;
  --theme-accent: #0284c7;
  --theme-accent-glow: rgba(2, 132, 199, 0.22);
}

/* Black Hat Theme (Stealth void pitch with sharp silver-violet rim) */
[data-theme="black"] {
  --theme-surface: #030305;
  --theme-panel: #0c0c12;
  --theme-ink: #f1f5f9;
  --theme-muted: #9ca3af;
  --theme-accent: #a855f7;
  --theme-accent-glow: rgba(168, 85, 247, 0.35);
}
```

### 2. Zero-Flash Theme Boot (`resources/views/layouts/app.blade.php`)
Put this 4-line script inside `<head>` *before* CSS renders so pages never flash the wrong color on load:
```html
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        const savedTheme = localStorage.getItem('cyber_hat_theme') || 'red';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
    @vite(['resources/css/app.css', 'resources/js/academy/theme-sync.js'])
</head>
```

### 3. Pro UI Polish Standards (Required on Every Page)
To avoid generic template vibes, every interactive view must follow three rules:
1. **Single-Click Submission Locks + Spinners:** Every form submit button (Login, Quiz Submit, Admin Create/Delete) disables itself on click and shows an inline loading spinner until the request completes—preventing duplicate quiz attempts or double database inserts.
2. **Skeleton Loaders (Not Blank Screens):** While `charts.js` fetches `/internal/admin/analytics`, display pulsing Tailwind skeleton blocks (`animate-pulse bg-panel rounded-xl`) matching the chart height so the layout never jumps.
3. **Interactive Tool Breakdown Cards (Teammate 2):** For Wireshark (`tcp.port == 443 && http`) and Nmap (`nmap -sS -sV -O 192.168.1.10`) lessons, render commands in a dark terminal card (`font-mono`) with a Vanilla JS **Copy Command** button and flag-by-flag explanation badges underneath.

---

## Part B — For the Tech Lead ONLY (3D React Island Blueprint)

### 1. Vite Dual-Entry Configuration (`vite.config.js`)
Vite compiles the team's lightweight assets separately from the heavy React + Three.js landing bundle so `/academy` and `/admin` stay blazing fast:
```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/academy/theme-sync.js',
                'resources/js/academy/quiz.js',
                'resources/js/academy/charts.js',
                'resources/js/landing/main.jsx', // Loaded ONLY on "/"
            ],
            refresh: true,
        }),
        tailwindcss(),
        react(),
    ],
});
```

### 2. Mounting the React Island (`resources/views/landing/index.blade.php`)
Pass your seeded `hats` data directly from Laravel into a `data-hats` JSON attribute—zero extra loading spinner on page load:
```blade
<!DOCTYPE html>
<html lang="en" data-theme="red">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cyber Academy — Choose Your Hat</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/landing/main.jsx'])
</head>
<body class="bg-surface text-ink antialiased overflow-x-hidden">
    <div id="hat-hero-root"
         data-hats='@json($hats)'
         data-academy-url="{{ route('academy.index') }}">
    </div>
    @include('layouts._footer')
</body>
</html>
```

### 3. The 3D Hat Asset & Animation Choreography (`resources/js/landing/`)
**Packages to install:**
```bash
npm install react react-dom three @react-three/fiber @react-three/drei gsap
```

**Asset Pipeline Checklist:**
1. Source one clean CC0/licensed fedora `.glb` model and open it once in Blender to **Set Origin → Origin to Geometry** (so it spins around its true center, not off-axis).
2. Compress with Draco (`npx gltf-pipeline -i fedora.glb -o public/models/fedora-draco.glb -d`) targeting under 1.5 MB.
3. Load **one** geometry and morph its PBR material dynamically—never load three separate `.glb` files.

**Depth & Layering Layout (What Creates the "Stop Breathing" Effect):**
* **Layer 1 (`z-0`):** Full-viewport radial glow orb driven by `--theme-accent-glow`.
* **Layer 2 (`z-10`):** Giant oversized display title (`RED HAT` / `WHITE HAT` / `BLACK HAT`) spanning 85% viewport width behind the hat.
* **Layer 3 (`z-20`, `pointer-events-none`):** Full-screen transparent `<Canvas>` rendering the 3D fedora **in front of** the giant typography so the brim overlaps the letters.
* **Layer 4 (`z-30`):** Bottom HUD bar with concise team intent explanation, the **Red / White / Black** pill switcher, and the primary **"Enter the Academy"** CTA button.

**Exact GSAP Choreography & Performance Rules:**
* **Initial Drop-In (On Mount):** Start hat at `position.y = 5.5`, `rotation.z = 0.25`. Animate with GSAP to `y = 0` over `1.1s` (`power4.out`) while spinning `rotation.y` by `Math.PI * 6` (3 rapid full revolutions). At `t = 0.65s`, stagger-reveal the giant background headline and expand the radial glow.
* **Team Switch Whip-Spin (On Click):**
  1. Lock selector buttons for `0.85s` so rapid clicking cannot corrupt the timeline.
  2. Spin `hatRef.current.rotation.y += Math.PI * 4` over `0.85s` (`expo.inOut`) with a slight upward bounce (`y: 0 -> 0.45 -> 0`).
  3. At the `0.35s` peak-velocity midpoint (hidden by rotational blur), tween the mesh `material.color`, `roughness`, `metalness`, and rim-light `color`, AND flip `document.documentElement.dataset.theme` + `localStorage.setItem('cyber_hat_theme', nextTheme)`.
* **60fps Discipline:**
  * **NEVER** call React `useState` inside `useFrame()`—only mutate `hatRef.current` directly for idle floating (`Math.sin(t) * 0.12`) and subtle mouse parallax.
  * Use 3-point studio lighting: soft ambient fill + directional key light + **high-intensity colored rim spotlight from behind** (crucial for the **Black Hat**, where specular silver/violet edge lighting defines the matte-black silhouette against the void background).
  * Detect `window.matchMedia('(prefers-reduced-motion: reduce)')` and skip rapid spins for accessibility.

---
**Related Docs:** [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md) · [05 — Backend & API](./05_BACKEND_AND_API.md) · [07 — DevOps & CI/CD](./07_DEVOPS_DOCKER_CICD.md)