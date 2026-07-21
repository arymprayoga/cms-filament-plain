# Product Requirements Document

**Headless CMS with API Backend**  
Version 1.0 · MVP Scope · March 2026  

---

## 1. Project Overview

A headless CMS built on **Laravel 13** with a **Filament 5** admin panel, exposing a versioned RESTful API (`v1`) for content consumption.  

The system is designed for:
- Scalability  
- Developer productivity  
- AI-assisted development via Laravel Boost  

---

## 2. Tech Stack

### Framework
- Laravel 13  
- Filament 5 (admin panel)

### Database
- MySQL (Primary data store)

### In-Memory Store
- Redis (Cache + queue backend)

### Queue
- Laravel Horizon (Job & queue management)

### Authentication
- JWT (TBD package)

### AI Tooling
- Laravel Boost (AI-assisted development)

---

## 3. Packages & Dependencies

| Package                     | Purpose                                             | Category |
|---------------------------|-----------------------------------------------------|----------|
| Filament 5                | Admin panel — tables, forms, UI components          | Core     |
| Spatie Laravel Permission | Role-based access control                           | Core     |
| Spatie Media Library      | Image handling & compression                        | Core     |
| Laravel Horizon           | Queue monitoring & job management (Redis)           | Infra    |
| Laravel Pulse             | Application health & error monitoring               | Infra    |
| Laravel Pint              | Code style & linting (PSR-12)                       | DX       |
| Laravel Boost             | AI-assisted code generation                         | DX       |
| JWT package (TBD)         | API authentication                                  | TBD      |

---

## 4. API Specification

### Base Path
/api/v1


### Authentication
- JWT Bearer Token

### Rate Limiting
- Laravel default throttle

### Versioning
- URI versioning (`v1`)

---

## 5. Admin Panel (Filament)

All admin UI components are exclusively provided by **Filament 5**.

### Key Rules
- No custom-built tables, forms, or buttons  
- All CMS interactions must use Filament Resources  

### Features
- Content management via Filament Resources (tables + form builders)  
- Media uploads & image compression via Spatie Media Library  
- Role & permission management via Spatie Laravel Permission  
- Horizon dashboard for queue monitoring  
- Pulse dashboard for health monitoring  

---

## 6. Infrastructure & Configuration

| Concern        | Solution            | Notes                                      |
|----------------|-------------------|-------------------------------------------|
| Log rotation   | Logtail (daily)   | Daily rotation via Laravel logging channel |
| Queues         | Horizon + Redis   | Job creation, retries, monitoring          |
| App health     | Laravel Pulse     | Error rate & performance metrics           |
| Code quality   | Laravel Pint      | PSR-12 enforcement                         |

---

## 7. Out of Scope (MVP)

The following are **excluded** from MVP:

- Push notifications  
- Scheduled tasks / cron jobs  
- Email notifications  
- Multi-language / i18n support  

---

## 8. Open Items

### TBD

- Finalise JWT authentication package  
  - Options: `tymon/jwt-auth` or alternatives  

- Define initial content models and resource types for the CMS  

---

## Notes

This PRD covers **MVP scope only**.  

Future versions may include:
- Expanded API capabilities  
- Notification systems  
- Scheduled task management  