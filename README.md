# Employee Management System

A Flutter and Laravel-based Employee Management System that displays employee records and highlights eligible employees based on employment status and completed years of service.

## Features

- Employee directory with employee details.
- Dashboard showing total, active and inactive employees.
- Search employees by name or designation.
- Green highlighting for active employees with more than five completed years of service.
- Loading, error and empty states.
- Pull-to-refresh functionality.
- REST API integration.

## Technology Stack

| Layer | Technology |
|---|---|
| Frontend | Flutter / Dart |
| Backend | PHP / Laravel |
| Database | MySQL |
| API | REST / JSON |

## Project Structure

```text
ZyluAssignment/
├── backend/
├── frontend/
├── documentation/
│   └── spec.md
└── README.md
```

## Database Setup

Create a MySQL database named:

`zylu_employee_management`

Configure the database credentials in `backend/.env`.

Run migrations:

```bash
cd backend
php artisan migrate
```

Insert sample employee records:

```bash
php artisan db:seed --class=EmployeeSeeder
```

## Run the Backend

```bash
cd backend
php artisan serve
```

Backend API:

`http://127.0.0.1:8000/api/employees`

## Run the Flutter Application

Open another terminal:

```bash
cd frontend
flutter pub get
flutter run -d chrome
```

The Flutter application connects to the local Laravel API.

## Employee Highlighting Rule

An employee is highlighted in green only if:

1. Employment status is Active.
2. Completed years of service are strictly greater than five.

Employees with exactly five years of service and inactive employees are not highlighted.

## Documentation

Refer to `documentation/spec.md` for the project specification, functional requirements, API details and acceptance criteria.

## Assignment Scope

This implementation focuses on employee listing, searching, dashboard summaries and eligibility-based highlighting. Authentication and employee CRUD operations are outside the assignment scope.