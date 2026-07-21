# Headless CMS

A headless CMS built on Laravel 13 with a Filament 5 admin panel, exposing a versioned RESTful API for content consumption.

**Version:** 0.3.1

## Quick start (demo)

```bash
composer install
npm install && npm run build
php artisan key:generate      # only if you don't already have APP_KEY in .env
php artisan storage:link
php artisan migrate --seed    # uses SQLite by default; seeds two tenants: global / regional
php artisan serve             # http://127.0.0.1:8000/admin  (admin@example.com / password)
```

> Note: Redis is configured by default for cache/sessions/queues/rate-limiting.
> For a quick local demo without Redis, set `CACHE_STORE=file`,
> `SESSION_DRIVER=file`, and `QUEUE_CONNECTION=sync` in your `.env`.

## Features

- **Headless CMS Architecture**: Content managed via Filament admin panel, consumed via RESTful API
- **Filament 5 Admin Panel**: Modern, intuitive admin interface for content management
- **API Versioning**: `/api/v1` prefix for versioned API endpoints
- **Media Management**: Image uploads with automatic thumbnail generation via Spatie Media Library
- **Authentication**: Laravel Sanctum API token authentication
- **Rate Limiting**: Redis-backed rate limiting for API protection
- **Role-Based Access Control**: Admin and user roles via Spatie Permission
- **Docker Support**: Production-ready containerized deployment

## Installation

### Traditional Setup (Local PHP)

#### 1. Clone the repository

```bash
git clone <repository-url>
cd headless-cms
```

#### 2. Install dependencies

```bash
composer install
npm install
```

#### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database and Redis connection:

```env
DB_CONNECTION=mysql
DB_DATABASE=headless_cms
DB_USERNAME=your_username
DB_PASSWORD=your_password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

#### 4. Run migrations and seeders

```bash
php artisan migrate --seed
```

#### 5. Create storage link

```bash
php artisan storage:link
```

#### 6. Build frontend assets

```bash
npm run build
```

#### 7. Start the development server

```bash
php artisan serve
```

The admin panel will be available at `http://127.0.0.1:8000/admin`

### Docker Quick Start

#### Prerequisites

- Docker Desktop 4.15+ (or Docker Engine 20.10+ with Docker Compose v2)
- 2GB RAM available for containers
- 5GB disk space

#### Single-Command Startup

```bash
# Clone and navigate to project
git clone <repository-url>
cd headless-cms

# Configure environment for Docker
cp .env.docker.example .env
# Edit .env to change default passwords if needed

# Start all services (app, MySQL, Redis)
docker-compose up --build
```

First-time setup requires seeding the database:

```bash
# In a new terminal, run migrations and seed
docker-compose exec app php artisan migrate:fresh --seed
```

#### Access URLs

| Service | URL |
|---------|-----|
| Admin Panel | http://localhost:8000/admin |
| API (v1) | http://localhost:8000/api/v1 |
| Horizon (Queue Monitor) | http://localhost:8000/horizon |
| Pulse (App Monitoring) | http://localhost:8000/pulse |

#### Docker Compose Commands

```bash
# Start services in background
docker-compose up -d

# View logs
docker-compose logs -f app

# Stop services
docker-compose down

# Stop and remove volumes (fresh start)
docker-compose down -v

# Run artisan command in container
docker-compose exec app php artisan <command>

# Access shell in container
docker-compose exec app sh
```

For comprehensive Docker documentation including production deployment, see [DOCKER.md](DOCKER.md).

## API Documentation

### Base URL

All API endpoints are prefixed with `/api/v1`:

```
http://your-domain.com/api/v1
```

### Authentication

The API uses Laravel Sanctum for token-based authentication.

#### Obtaining an API Token

1. Log in via the `/api/login` endpoint:

```bash
curl -X POST http://your-domain.com/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "your-password"
  }'
```

2. The response will include your API token

#### Using the Token

Include the token in the `Authorization` header:

```bash
curl -X GET http://your-domain.com/api/v1/articles \
  -H "Authorization: Bearer your-api-token"
```

### Rate Limiting

| Endpoint Type | Limit |
|---------------|-------|
| Unauthenticated requests | 60 requests/minute |
| Authenticated requests | 120 requests/minute |
| Login endpoint | 5 requests/minute |

### Endpoints

#### Articles

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/articles` | List all articles (paginated) | No |
| GET | `/articles/{id}` | Get a single article | No |
| POST | `/articles` | Create a new article | Yes |
| PUT/PATCH | `/articles/{id}` | Update an article | Yes |
| DELETE | `/articles/{id}` | Delete an article | Yes |

#### Example: List Articles

```bash
curl http://your-domain.com/api/v1/articles
```

**Response:**

```json
{
  "data": [
    {
      "id": 1,
      "title": "Article Title",
      "slug": "article-title",
      "content": "Article content...",
      "status": "published",
      "published_at": "2026-03-22T12:00:00Z",
      "created_at": "2026-03-22T10:00:00Z",
      "updated_at": "2026-03-22T10:00:00Z"
    }
  ],
  "links": {
    "first": "http://your-domain.com/api/v1/articles?page=1",
    "last": "http://your-domain.com/api/v1/articles?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "links": [...],
    "path": "http://your-domain.com/api/v1/articles",
    "per_page": 15,
    "to": 10,
    "total": 10
  }
}
```

#### Example: Create Article

```bash
curl -X POST http://your-domain.com/api/v1/articles \
  -H "Authorization: Bearer your-api-token" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "New Article",
    "slug": "new-article",
    "content": "Article content here",
    "status": "published",
    "published_at": "2026-03-22T12:00:00Z",
    "user_id": 1
  }'
```

## Admin Panel

The Filament admin panel provides a GUI for content management.

### Access

- URL: `http://your-domain.com/admin`
- Default admin user created by seeder

### Features

- **Articles**: Create, edit, delete articles with rich text editing
- **Categories**: Organize content with categories
- **Products**: Product catalog with image galleries
- **Milestones**: Timeline milestones
- **Home Page Headers**: Hero slide carousel management
- **Media**: Upload and manage images
- **Users**: Manage user accounts and permissions

## Development

### Artisan Commands

```bash
# Tinker - Interactive REPL
php artisan tinker

# Clear caches
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Run tests
php artisan test

# Generate storage link
php artisan storage:link
```

### Queue Workers

```bash
# Run queue worker (for background jobs)
php artisan queue:work

# Monitor queues with Horizon
php artisan horizon
```

### Monitoring

- **Horizon**: `http://your-domain.com/horizon` - Queue monitoring
- **Pulse**: `http://your-domain.com/pulse` - Application performance monitoring

## Configuration

### Redis

Ensure Redis is running for:
- Cache storage
- Session storage
- Queue management
- Rate limiting

### Database

- Development: SQLite (`.env` setting: `DB_CONNECTION=sqlite`)
- Production: MySQL recommended

## License

This project is open-sourced software licensed under the [MIT license](LICENSE).
