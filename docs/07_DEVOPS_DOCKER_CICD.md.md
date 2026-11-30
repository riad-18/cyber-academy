# 07 — DevOps, Docker & CI/CD Pipeline to VPS

> **Navigation:** [← 06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md) | [Index](./README.md) | [08 — Testing & Clean Code →](./08_TESTS_AND_CLEAN_CODE.md)

## What This File Is For
This guide explains how our code travels safely from a teammate's laptop to our live production VPS—without manual FTP uploads or "it works on my machine" surprises. Every Pull Request is automatically tested by **GitHub Actions (CI)**, and every merge to `main` automatically builds a **Docker image** and deploys it to our VPS **(CD)**.

## Watch Before Touching Infrastructure
* **Docker Fundamentals:** [The Only Docker Tutorial You Need To Get Started (The Coding Sloth)](https://www.youtube.com/watch?v=DQdB7wFEygo)
* **Running Multi-Container Apps:** [Docker Compose Tutorial (Programming with Mosh)](https://www.youtube.com/watch?v=HG6yIjZapSA)
* **GitHub Actions CI/CD Concept:** [CI/CD Tutorial using GitHub Actions - Automated Testing & Automated Deployments (Tom Shaw)](https://www.youtube.com/watch?v=YLtlz88zrLg)
* **Full Docker + VPS Pipeline Walkthrough:** [Production Deployment On VPS Using Docker & Github Actions pipeline (Ali Bouali)](https://www.youtube.com/watch?v=QI7ZAlwJ2rY)

---

## Strict Directory & Ownership Rules

> **Ownership Rule:** All DevOps and deployment files are managed by the **Tech Lead ONLY**. Teammates do not edit Docker or GitHub workflow files unless assigned a specific infrastructure ticket.

| File / Folder | Purpose |
| :--- | :--- |
| `Dockerfile` | Multi-stage recipe that compiles Vite assets (Tailwind + React 3D) and packages our Laravel PHP-FPM runtime |
| `.dockerignore` | Stops `.git`, `node_modules`, `.env`, and local logs from leaking into the production Docker image |
| `docker-compose.yml` | Orchestrates our 3 production containers (`nginx`, `app`, `db`) on the VPS |
| `docker/nginx/default.conf` | Nginx routing config (serves static files + `fedora-draco.glb` and forwards PHP requests to PHP-FPM) |
| `.github/workflows/ci.yml` | Runs automatically on every Pull Request (Linting + Vite Build + PHPUnit/Pest Tests) |
| `.github/workflows/deploy.yml` | Runs automatically on merge to `main` (Builds Docker image → Pushes to GHCR → Deploys to VPS via SSH) |

---

## Production Container Architecture (3 Containers)

```text
Internet (HTTPS :443)
        ↓
[ nginx ] (nginx:1.27-alpine)  ── Serves /public assets (CSS, JS, fedora-draco.glb)
        ↓ FastCGI (:9000, internal network only)
[ app   ] (php:8.3-fpm-alpine) ── Runs Laravel 13 controllers, services & Blade views
        ↓ TCP (:3306, internal network only — NEVER exposed to internet)
[ db    ] (mysql:8.4)          ── Persistent volume `mysql_data`
```

---

## 1. Multi-Stage Production `Dockerfile`

Using a multi-stage build keeps Node.js out of the final production image, cutting image size and reducing the attack surface:

```dockerfile
# Stage 1: Build Frontend Assets (Tailwind v4 + Vanilla JS + React 3D Island)
FROM node:22-alpine AS frontend-builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build

# Stage 2: Install PHP Production Dependencies
FROM composer:2 AS vendor-builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Stage 3: Lean Production PHP-FPM Runtime
FROM php:8.3-fpm-alpine AS production
WORKDIR /var/www

RUN apk add --no-cache libpng-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring gd zip opcache

COPY . /var/www
COPY --from=vendor-builder /app/vendor /var/www/vendor
COPY --from=frontend-builder /app/public/build /var/www/public/build

RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

USER www-data
EXPOSE 9000
CMD ["php-fpm"]
```

---

## 2. Production `docker-compose.yml` (On VPS)

```yaml
services:
  app:
    image: ghcr.io/YOUR_ORG/cyber-academy:latest
    container_name: cyber_app
    restart: unless-stopped
    env_file: .env
    volumes:
      - app_storage:/var/www/storage
    depends_on:
      db:
        condition: service_healthy
    networks:
      - cyber_net

  nginx:
    image: nginx:1.27-alpine
    container_name: cyber_nginx
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf:ro
      - /etc/letsencrypt:/etc/letsencrypt:ro
    depends_on:
      - app
    networks:
      - cyber_net

  db:
    image: mysql:8.4
    container_name: cyber_db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: ${DB_DATABASE}
      MYSQL_USER: ${DB_USERNAME}
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 10s
      timeout: 5s
      retries: 5
    networks:
      - cyber_net

volumes:
  mysql_data:
  app_storage:

networks:
  cyber_net:
    driver: bridge
```

> **Static Asset Tip (`docker/nginx/default.conf`):** Enable `gzip on;` and long cache headers (`expires 30d;`) for `/build/` and `/models/fedora-draco.glb` so returning visitors load the 3D landing page instantly.

---

## 3. Automated CI Gate (`.github/workflows/ci.yml`)

Every Pull Request triggers this workflow automatically. If **any** step fails, GitHub blocks the merge button:

```yaml
name: CI — Quality & Tests

on:
  pull_request:
    branches: [main]

jobs:
  verify:
    runs-on: ubuntu-latest

    services:
      mysql:
        image: mysql:8.4
        env:
          MYSQL_ROOT_PASSWORD: secret
          MYSQL_DATABASE: cyber_test
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=5

    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP 8.3
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.3'
          extensions: pdo_mysql, mbstring, gd

      - name: Install Composer Dependencies
        run: composer install --prefer-dist --no-progress

      - name: Check Code Formatting (Laravel Pint)
        run: ./vendor/bin/pint --test

      - name: Setup Node & Build Frontend Assets
        uses: actions/setup-node@v4
        with:
          node-version: '22'
          cache: 'npm'
      - run: npm ci && npm run build

      - name: Run Automated Test Suite
        env:
          APP_ENV: testing
          APP_KEY: base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=
          DB_CONNECTION: mysql
          DB_HOST: 127.0.0.1
          DB_PORT: 3306
          DB_DATABASE: cyber_test
          DB_USERNAME: root
          DB_PASSWORD: secret
        run: |
          php artisan migrate --force
          php artisan test --compact
```

---

## 4. Automated CD Deployment (`.github/workflows/deploy.yml`)

Runs **only** after the Tech Lead approves and merges a PR into `main`:

```yaml
name: CD — Build & Deploy to VPS

on:
  push:
    branches: [main]

permissions:
  contents: read
  packages: write

jobs:
  build-and-deploy:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4

      - name: Log in to GitHub Container Registry
        uses: docker/login-action@v3
        with:
          registry: ghcr.io
          username: ${{ github.actor }}
          password: ${{ secrets.GITHUB_TOKEN }}

      - name: Build and Push Production Image
        uses: docker/build-push-action@v6
        with:
          context: .
          push: true
          tags: |
            ghcr.io/${{ github.repository }}:latest
            ghcr.io/${{ github.repository }}:${{ github.sha }}

      - name: Deploy on VPS via SSH
        uses: appleboy/ssh-action@v1
        with:
          host: ${{ secrets.VPS_HOST }}
          username: ${{ secrets.VPS_USER }}
          key: ${{ secrets.VPS_SSH_KEY }}
          script: |
            cd /srv/cyber-academy
            docker compose pull app
            docker compose up -d --remove-orphans
            docker compose exec -T app php artisan migrate --force
            docker compose exec -T app php artisan optimize
            docker image prune -f
```

### Required GitHub Repository Secrets
Add these under **GitHub Repo → Settings → Secrets and variables → Actions** (never put them in code):
* `VPS_HOST` — Your VPS public IP or domain
* `VPS_USER` — Non-root deploy user (member of the `docker` group)
* `VPS_SSH_KEY` — Dedicated ED25519 private SSH key used exclusively by GitHub Actions

---

## 5. VPS Hardening & Backup Checklist (Cybersecurity Standard)
* **Firewall (UFW):** Allow ONLY ports `22` (SSH), `80` (HTTP redirect), and `443` (HTTPS). Keep MySQL port `3306` closed to the public internet.
* **SSH Security:** Disable root login and password authentication (`PasswordAuthentication no` in `/etc/ssh/sshd_config`).
* **HTTPS:** Terminate TLS with Let's Encrypt certificates mounted into Nginx.
* **Nightly Encrypted Backups:** Schedule a daily cron job on the VPS running `docker compose exec -T db mysqldump ... | gzip > /backups/cyber_$(date +%F).sql.gz` and retain the last 7 days.
* **Optional Week 5 Bonus (Kubernetes / K3s):** Do **not** touch Kubernetes before December 22. Only after our entire app is live, tested, and verified on Docker Compose may we create a separate `k8s/` folder (Deployments, Services, PersistentVolumeClaim, Ingress) as an extra DevOps showcase for our defense.

---
**Related Docs:** [01 — Git & Workflow](./01_GIT_AND_WORKFLOW.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [08 — Testing & Clean Code](./08_TESTS_AND_CLEAN_CODE.md)