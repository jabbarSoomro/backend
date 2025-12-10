# Task Management Backend (Laravel)

## Overview
REST API backend for task management application built with Laravel, implementing Repository pattern, TDD, and comprehensive test coverage.

## Tech Stack
- **Framework**: Laravel 12
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **Testing**: PHPUnit
- **PHP**: 8.3+

## Project Structure
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── ProjectController.php
│   │   │   └── TaskController.php
│   │   └── Requests/
│   │       ├── StoreTaskRequest.php
│   │       └── UpdateTaskRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Project.php
│   │   ├── Task.php
│   │   └── Tag.php
│   ├── Repositories/
│   │   ├── Contracts/
│   │   │   ├── TaskRepositoryInterface.php
│   │   │   └── ProjectRepositoryInterface.php
│   │   ├── TaskRepository.php
│   │   └── ProjectRepository.php
│   └── Providers/
│       └── RepositoryServiceProvider.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DemoDataSeeder.php
├── tests/
│   ├── Feature/
│   │   └── TaskApiTest.php
│   └── Unit/
│       └── TaskModelTest.php
└── routes/
    └── api.php
```

## Database Schema

### Tables
- **users**: id, name, email, password
- **projects**: id, user_id, name, description
- **tasks**: id, user_id, project_id, title, description, due_date, status
- **tags**: id, user_id, name, color
- **task_tag**: task_id, tag_id (pivot table)

### Relationships
- User → hasMany Projects, Tasks, Tags
- Project → belongsTo User, hasMany Tasks
- Task → belongsTo User, Project; belongsToMany Tags
- Tag → belongsTo User, belongsToMany Tasks

## API Endpoints

### Projects
- `GET /api/projects` - List all projects for authenticated user

### Tasks
- `GET /api/tasks` - List all tasks (with filters: project_id, status, tag_ids)
- `POST /api/tasks` - Create new task
- `GET /api/tasks/{id}` - Get single task
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task

### Authentication
All endpoints require Sanctum token authentication via `Authorization: Bearer {token}` header.

## Design Patterns

### Repository Pattern
Abstracts database access logic from controllers:
- `TaskRepositoryInterface` defines contract
- `TaskRepository` implements business logic
- Bound via `RepositoryServiceProvider`

**Benefits:**
- Separation of concerns
- Easier testing through dependency injection
- Flexibility to change data sources

### Form Request Pattern
- `StoreTaskRequest` and `UpdateTaskRequest` handle validation
- Keeps controllers thin
- Reusable validation rules

## Setup Instructions

### Prerequisites
- PHP 8.3+
- MySQL 5.7+
- Composer

### Installation

1. **Install Dependencies**
```bash
composer install
```

2. **Configure Environment**
Update `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

3. **Generate Application Key**
```bash
php artisan key:generate
```

4. **Create Database**
Create MySQL database manually or ensure it exists

5. **Run Migrations**
```bash
php artisan migrate
```

6. **Seed Demo Data **
```bash
php artisan db:seed --class=DemoDataSeeder
```

Demo credentials:
- Email: `demo@example.com`
- Password: `password`

7. **Start Development Server**
```bash
php artisan serve
```

API will be available at `http://localhost:8000`

## Testing

### Run All Tests
```bash
php artisan test
```

### Run with Coverage
```bash
php artisan test --coverage
```

### Test Structure
- **Feature Tests**: Test complete API endpoints (`tests/Feature/TaskApiTest.php`)
- **Unit Tests**: Test model relationships and business logic (`tests/Unit/TaskModelTest.php`)

### Current Coverage
All critical paths tested including:
- Task CRUD operations
- Model relationships
- Request validation
- Filtering and sorting

## Assumptions
1. Single-user demo environment 
2. Authentication handled by frontend 
3. MySQL database available on standard port
4. Tags and Projects created via seeders or manually
5. Using Laragon on Windows for local development

## Notes
- Sanctum API tokens used for stateless authentication
- Tasks sorted by due_date ascending by default
