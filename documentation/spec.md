# Employee Management System — Project Specification

## 1. Project Overview

A simple Employee Management System built using Flutter for the frontend, Laravel for the backend, and MySQL for data storage.

The application displays employee information and identifies employees eligible for green highlighting based on employment status and completed years of service.

## 2. Technology Stack

- **Frontend:** Flutter (Dart)
- **Backend:** PHP / Laravel
- **Database:** MySQL
- **API:** REST API using JSON
- **Testing:** Chrome browser

## 3. Functional Requirements

### Employee Directory
- Retrieve and display all employees from the Laravel API.
- Display employee name, designation, joining date, employment status and completed years of service.
- Allow employees to be searched by name or designation.

### Employee Highlighting Rule

An employee must be highlighted in green only when BOTH conditions are satisfied:

1. Employment status is Active.
2. The employee has completed more than five years with the organization.

Employees with exactly five years of service must not be highlighted.

Inactive employees must never be highlighted, regardless of their years of service.

### Dashboard Summary
Display:
- Total employees.
- Active employees.
- Inactive employees.

### Application States
- Loading indicator while retrieving employee data.
- Error message with retry option when the API request fails.
- Empty state when no matching employees are found.
- Pull-to-refresh support.

## 4. Database Design

### Employees Table

| Field | Type | Description |
|---|---|---|
| id | BIGINT | Primary key |
| name | VARCHAR | Employee name |
| designation | VARCHAR | Job designation |
| joining_date | DATE | Date of joining |
| status | ENUM | Active or inactive |
| created_at | TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | Last update time |

## 5. API Specification

**Endpoint:** `GET /api/employees`

**Response includes:**
- success
- summary
- data

Each employee record includes:
- id
- name
- designation
- joining_date
- status
- completed_years
- highlight_green

The backend calculates eligibility for green highlighting.

## 6. Architecture

1. Flutter requests employee data from the Laravel REST API.
2. Laravel retrieves employee records from MySQL.
3. Laravel calculates completed years of service and highlighting eligibility.
4. Laravel returns structured JSON.
5. Flutter displays the dashboard and applies green highlighting using the API eligibility result.

## 7. Acceptance Criteria

- All employee records are retrieved from MySQL through the API.
- Employee search works by name and designation.
- Dashboard summary counts are correct.
- Only active employees with strictly more than five completed years are highlighted green.
- Exactly five years does not qualify.
- Inactive employees are not highlighted.
- Loading, error and empty states are handled.

## 8. Scope

This assignment focuses on employee listing, search, dashboard summaries and eligibility-based highlighting. Authentication, employee creation, editing and deletion are outside the current scope.
