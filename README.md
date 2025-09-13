# Task Management System By Ibrahim Tantawy

A comprehensive task management application built with Laravel that allows users to create, assign, and track tasks with role-based permissions.

## Features

- 🔐 **User Authentication** - Registration, login, and role-based access control
- 📋 **Task Management** - Create, read, update, and delete tasks
- 👥 **Task Assignment** - Assign tasks to different users
- 📊 **Dashboard** - Overview of task statistics and recent activities
- 🔒 **Authorization** - Users can only view/edit their assigned tasks (except Admins)
- 🎨 **Responsive UI** - Bootstrap-powered interface that works on all devices
- ✅ **Validation** - Comprehensive form validation with user-friendly error messages
- 🧪 **Testing** - Unit tests following TDD principles

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL
- Laravel 12.x

## Installation

### 1. Download the Repository

```bash
cd task-management-system
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node.js Dependencies

```bash
npm install
```

### 4. Environment Setup

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Database Configuration

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Create Database

Create a new database named `task_management` (or whatever you specified in DB_DATABASE):

```sql
CREATE DATABASE task_management;
```

### 7. Run Migrations

```bash
# Run database migrations
php artisan migrate
```

### 8. Install Spatie Permission Package

```bash
# Install the package
composer require spatie/laravel-permission

# Publish and run the migrations
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### 9. Seed Roles and Demo Data

Create a seeder for roles:

```bash
php artisan make:seeder RoleSeeder
```

Run the seeder:

```bash
php artisan db:seed --class=RoleSeeder

### Build Assets

```bash
# Build frontend assets
npm run build

# Or for development with file watching
npm run dev
```

### Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Usage

### Demo Accounts

After seeding, you can login with:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Regular User Account:**
- Email: `user@example.com`
- Password: `password`

### Creating Tasks

1. Login to your account
2. Navigate to the dashboard
3. Click "Create New Task" or go to `/tasks/create`
4. Fill in the task details and assign it to a user
5. Click "Create Task"

### Managing Tasks

- **View Tasks**: Go to `/tasks` to see all your assigned tasks
- **Edit Tasks**: Click the edit button on any task you own
- **Delete Tasks**: Click the delete button (with confirmation)
- **View Details**: Click the view button to see full task details

## Testing

### Run Tests

```bash
# Run all tests
php artisan test

# Run specific test class
php artisan test --filter TaskTest

# Run with coverage (requires Xdebug)
php artisan test --coverage
```

### Test Database

For testing, you might want to use a separate database. Add this to your `.env.testing`:

```env
DB_DATABASE=task_management_testing
```

Create the test database:

```sql
CREATE DATABASE task_management_testing;
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── TaskController.php
│   └── Requests/
│       └── TaskRequest.php
├── Models/
│   ├── Task.php
│   └── User.php
├── Repositories/
│   ├── TaskRepository.php
│   └── TaskRepositoryInterface.php
└── Services/
    └── TaskService.php

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── tasks/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── dashboard.blade.php

tests/
└── Unit/
    └── TaskTest.php
```

## API Endpoints

| Method | URI | Name | Action |
|--------|-----|------|--------|
| GET | /tasks | tasks.index | List all user tasks |
| GET | /tasks/create | tasks.create | Show create form |
| POST | /tasks | tasks.store | Store new task |
| GET | /tasks/{id} | tasks.show | Show single task |
| GET | /tasks/{id}/edit | tasks.edit | Show edit form |
| PUT | /tasks/{id} | tasks.update | Update task |
| DELETE | /tasks/{id} | tasks.destroy | Delete task |

## Validation Rules

### Task Creation/Update
- **Title**: Required, unique, max 255 characters
- **Description**: Required
- **Status**: Required, must be one of: Pending, In Progress, Completed
- **Assigned To**: Required, must be existing user ID

## Authorization Rules

- Users can only view/edit tasks assigned to them
- Admins can view/edit all tasks
- Task creators can assign tasks to any user
- Users cannot access tasks they don't own (403 error)

## Troubleshooting

### Common Issues

1. **Permission denied errors**: Make sure your web server has write permissions to `storage/` and `bootstrap/cache/`
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

2. **Class not found errors**: Clear the cache
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan route:clear
   ```

3. **Database connection errors**: Verify your database credentials in `.env`

4. **Assets not loading**: Make sure to run `npm run build` or `npm run dev`

---

**Created By Ibrahim Tantawy! 🚀**