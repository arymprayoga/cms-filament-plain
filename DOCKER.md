# Docker Deployment Guide

Complete guide for running Headless CMS using Docker containers.

## Architecture Overview

The Headless CMS Docker setup consists of three containers:

| Service | Image | Purpose |
|---------|-------|---------|
| **app** | Custom build (php:8.3-fpm-alpine) | Nginx + PHP-FPM application server |
| **mysql** | mysql:8.0 | MySQL 8.0 database |
| **redis** | redis:7-alpine | Redis cache and queue store |

### Application Container

The app container runs:
- **Nginx** — Web server handling HTTP requests on port 80
- **PHP-FPM** — PHP 8.3 FastCGI Process Manager
- **Supervisor** — Process manager for:
  - php-fpm
  - nginx
  - horizon (Laravel queue monitor)
  - pail (Laravel log viewer)

### Volume Persistence

| Volume | Purpose |
|--------|---------|
| `mysql_data` | MySQL database files |
| `redis_data` | Redis persistence (AOF enabled) |

## Prerequisites

### Required Software

- **Docker Desktop** 4.15+ (Mac/Windows)
  - Includes Docker Engine and Docker Compose
- **OR** Docker Engine 20.10+ with Docker Compose v2 (Linux)

### Verify Installation

```bash
docker --version
docker-compose --version
```

### Resource Requirements

| Resource | Minimum | Recommended |
|----------|---------|-------------|
| RAM | 2GB | 4GB |
| Disk | 5GB | 10GB |
| CPU | 2 cores | 4 cores |

## Local Development Setup

### Step 1: Clone Repository

```bash
git clone <repository-url>
cd headless-cms
```

### Step 2: Configure Environment

```bash
# Copy Docker environment template
cp .env.docker.example .env

# Edit .env if needed (default values work for local development)
nano .env
```

**Key environment variables:**

```env
# Application
APP_URL=http://localhost:8000
APP_ENV=local

# Database (Docker service name as host)
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=headless_cms
DB_USERNAME=cms_user
DB_PASSWORD=change_me_in_production

# MySQL root password (for container)
MYSQL_ROOT_PASSWORD=change_me_in_production

# Redis (Docker service name as host)
REDIS_HOST=redis
REDIS_PORT=6379
```

### Step 3: Build and Start Services

```bash
# Build images and start all services
docker-compose up --build

# Or start in background (detached)
docker-compose up -d --build
```

First startup takes 2-5 minutes for:
- Downloading base images (Alpine, MySQL, Redis)
- Installing PHP extensions
- Building application assets

### Step 4: Run Migrations

```bash
# In a new terminal (or after containers start)
docker-compose exec app php artisan migrate:fresh --seed
```

This creates:
- Database tables
- Default admin user (email: `admin@example.com`)
- Sample content for testing

### Step 5: Access Services

| Service | URL | Credentials |
|---------|-----|-------------|
| Admin Panel | http://localhost:8000/admin | admin@example.com / password |
| API (v1) | http://localhost:8000/api/v1 | See API documentation |
| Horizon | http://localhost:8000/horizon | Admin user required |
| Pulse | http://localhost:8000/pulse | Admin user required |

## Docker Compose Commands Reference

### Starting Services

```bash
# Start in foreground (see logs)
docker-compose up

# Start in background
docker-compose up -d

# Build and start (force rebuild)
docker-compose up --build

# Start specific service
docker-compose up app
```

### Stopping Services

```bash
# Stop all services (keeps containers)
docker-compose stop

# Stop and remove containers
docker-compose down

# Stop and remove volumes (deletes data!)
docker-compose down -v
```

### Viewing Logs

```bash
# Follow all logs
docker-compose logs -f

# Follow specific service logs
docker-compose logs -f app
docker-compose logs -f mysql

# View last 100 lines
docker-compose logs --tail=100 app
```

### Running Commands in Container

```bash
# Open shell in app container
docker-compose exec app sh

# Run artisan command
docker-compose exec app php artisan <command>

# Run tinker (REPL)
docker-compose exec app php artisan tinker

# Run tests
docker-compose exec app php artisan test
```

### Rebuilding Images

```bash
# Rebuild without cache
docker-compose build --no-cache

# Rebuild specific service
docker-compose build app
```

## Production Deployment

### Environment Configuration

For production, create a production `.env` file:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Use strong passwords
DB_PASSWORD=<strong-random-password>
MYSQL_ROOT_PASSWORD=<strong-random-password>
```

### Building Production Image

```bash
# Build production image
docker build -t headless-cms:prod .

# Or use docker-compose with production env
docker-compose --env-file .env.prod up -d
```

### Volume Mounts for Persistence

Add to `docker-compose.yml` for production:

```yaml
services:
  app:
    volumes:
      - ./storage:/var/www/html/storage
      - ./bootstrap/cache:/var/www/html/bootstrap/cache
```

### Health Checks

The app container includes a health check:

```yaml
healthcheck:
  test: ["CMD", "curl", "-f", "http://localhost/health"]
  interval: 30s
  timeout: 10s
  retries: 3
```

Check health status:

```bash
docker-compose ps
```

### Reverse Proxy (Optional)

For production, use a reverse proxy (Nginx, Traefik):

```yaml
# Example Traefik labels
labels:
  - "traefik.enable=true"
  - "traefik.http.routers.cms.rule=Host(`your-domain.com`)"
  - "traefik.http.routers.cms.tls=true"
```

## Troubleshooting

### Container Startup Issues

**Problem:** Containers exit immediately

```bash
# Check logs
docker-compose logs app

# Common causes:
# 1. Port 8000 already in use — change ports: in docker-compose.yml
# 2. .env file missing — copy from .env.docker.example
# 3. Permission issues — run with proper user
```

### Database Connection Errors

**Problem:** App can't connect to MySQL

```bash
# Check MySQL is healthy
docker-compose ps mysql

# Check MySQL logs
docker-compose logs mysql

# Verify DB_HOST in .env is "mysql" (service name)
```

**Solution:** Wait for MySQL health check to pass (30 seconds after startup)

### Permission Problems

**Problem:** Storage directory not writable

```bash
# Fix permissions from host
docker-compose exec app chown -R www-data:www-data storage

# Or rebuild with proper ownership
docker-compose down
docker-compose up --build
```

### Cache Issues

**Problem:** Changes not reflected

```bash
# Clear all caches
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear

# Restart containers
docker-compose restart
```

### Port Conflicts

**Problem:** Port 8000 already in use

```bash
# Change port mapping in docker-compose.yml
ports:
  - "8080:80"  # Use 8080 instead of 8000
```

### Out of Memory

**Problem:** Containers killed by OOM killer

```bash
# Increase Docker memory limit (Docker Desktop)
# Settings > Resources > Memory > 4GB+

# Or reduce PHP memory limit in .env
MEMORY_LIMIT=256M
```

### Fresh Start

To completely reset everything:

```bash
# Stop and remove everything including volumes
docker-compose down -v

# Remove built images
docker rmi headless-cms-app headless-cms-mysql headless-cms-redis

# Rebuild from scratch
docker-compose up --build
```

## Security Considerations

### Secrets Management

- **Never commit** `.env` file with production secrets
- Use Docker secrets or environment variable files for sensitive data
- Rotate default passwords before production deployment

### Exposed Ports

- MySQL port 3306 is **internal only** (not exposed to host)
- Only HTTP port 80 is exposed via port 8000
- Consider SSL/TLS termination at reverse proxy

### User Permissions

- Container runs as `www-data` (non-root user)
- Storage directories owned by `www-data`

### Updates

```bash
# Pull latest code
git pull

# Rebuild images
docker-compose build --no-cache

# Restart services
docker-compose up -d
```

## Additional Resources

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Reference](https://docs.docker.com/compose/)
- [Laravel Docker Deployment](https://laravel.com/docs/deployment)
- [Main README](README.md)
