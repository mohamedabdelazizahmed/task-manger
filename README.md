# Task Management System API

A comprehensive RESTful API for managing projects and tasks, built with Laravel 11, Sanctum authentication, and Docker/Sail.

## API Documentation
![Swagger UI](public/assets/swagger-ui.png)

## Features

- **User Authentication**: Secure registration, login, logout via Laravel Sanctum (bearer token)
- **Project Management**: Create, read, update, delete projects with multiple statuses (active, completed, archived)
- **Task Management**: Nested tasks under projects with filtering by status, priority, and full-text search by title
- **Dashboard**: Real-time aggregated statistics (total projects, active projects, tasks, completed tasks, pending tasks, overdue tasks)
- **API Documentation**: Interactive Swagger/OpenAPI docs at `/api/documentation`
- **Error Handling**: Centralized, consistent JSON error responses with proper HTTP status codes
- **Database Inspection**: phpMyAdmin for direct database access during development

## Tech Stack

- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum (API tokens)
- **Database**: MySQL 8.0
- **Cache/Queue**: Redis
- **Containerization**: Docker & Laravel Sail
- **API Documentation**: L5-Swagger (OpenAPI 3.0)
- **Testing**: Laravel PHPUnit (Feature tests)
- **Architecture**: Repository Pattern + Service Layer

## Prerequisites

- Docker and Docker Compose (latest versions)
- Git
- ~2GB free disk space for images

## Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/mohamedabdelazizahmed/task-manger.git
cd task-manger
```

### Step 2: Copy Environment File

```bash
cp .env.example .env
```

### Step 3: Start Containers

```bash
./vendor/bin/sail up -d
```

This starts all services: Laravel app, MySQL, Redis, phpMyAdmin. Wait ~10 seconds for MySQL to be ready.

### Step 4: Run Migrations & Seed Database

```bash
./vendor/bin/sail artisan migrate --seed
```

This creates all tables and seeds the database with sample data, including the default test user (`test@example.com` / `password`).

### Step 5: Verify Installation (Optional)

```bash
./vendor/bin/sail artisan test
```

All 19+ tests should pass, confirming the installation is correct.

---

## Accessing the Application

### API Base URL
The API base URL is `http://localhost`.

### API Documentation
Swagger UI: `http://localhost/api/documentation`

### Database Inspection
phpMyAdmin: `http://localhost:8081`
Use the following credentials:
- **Server**: `mysql`
- **Username**: `sail`
- **Password**: `password`

---

## Testing

Run the full test suite:
```bash
./vendor/bin/sail artisan test
```
Currently 19+ tests covering auth, projects, tasks, dashboard, and error handling.

## Development Notes

- **Repository Pattern**: Clean data access layer.
- **Service Layer**: Business logic orchestration.
- **API Exception Handling**: Consistent error responses.
- **Soft Deletes**: Implemented on projects and tasks.

## Bonus Features Implemented

- [x] Repository Pattern
- [x] Service Layer
- [x] API Documentation (Swagger/OpenAPI)
- [x] Feature Tests
- [x] Docker (Laravel Sail)
- [x] phpMyAdmin
- [x] Postman Collection (`postman_collection.json`)
- [ ] Queue Job (overdue notifications)

## License

MIT
