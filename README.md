# AEvent — Event Ticketing & Venue Booking System

AEvent is a web-based Event Ticketing and Venue Booking System developed for the SWC3633/SWC4443 Web API Development course. The system provides separate workspaces for administrators, event organisers, and customers to manage events, venues, bookings, and user information.

## Project Overview

AEvent aims to centralise event and venue management in one application. It provides role-specific pages and supports event discovery, booking management, venue management, and user administration.

### Main Modules

**Administrator**
- Access the administrator workspace.
- Manage events, including creating, viewing, updating, and deleting event records.
- Manage venue records.
- View and manage bookings.
- Manage user records.

**Organiser / Staff**
- Access the organiser dashboard.
- Manage events through the event management interface.
- Access organiser venue pages.
- Access organiser booking and profile pages.

**Customer**
- Access the customer dashboard.
- Browse available events and venues.
- View bookings and manage booking-related actions.
- Save events.
- Access booking payment and receipt pages.

**Users API**
- User login and logout endpoints.
- Retrieve user records.
- Create user records.
- Retrieve an individual user.
- Update user records.
- Delete user records.

The available functionality depends on the application's current implementation, authentication rules, and database configuration.

## Technology Stack

| Component | Technology |
|---|---|
| Backend and web framework | Laravel 13 |
| Programming language | PHP 8.4 |
| Database | MySQL |
| API authentication package | Laravel Sanctum |
| Frontend | Laravel Blade, HTML, CSS and JavaScript |
| Dependency management | Composer and npm |
| Local development environment | XAMPP |
| API testing | Postman |

## Requirements

Before running AEvent, ensure the following software is installed:

- PHP 8.3 or later, with the required PHP extensions.
- Composer.
- Node.js and npm.
- MySQL, available through XAMPP or another compatible installation.
- Git.

## Installation and Setup

### 1. Clone the Repository

Clone the project repository and enter the project directory.

```bash
git clone https://github.com/4lyaf1rz4n4/SWC-3633_GROUP-PROJECT-BACKEND.git
cd SWC-3633_GROUP-PROJECT-BACKEND
```

If you already have the AEvent project folder, open a terminal in that folder instead.

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure the Environment

Create the environment file if it does not exist.

```bash
copy .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Open `.env` and configure the database connection to match your local MySQL setup.

Example:

```dotenv
APP_NAME=AEvent
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aevent_db
DB_USERNAME=root
DB_PASSWORD=
```

The database credentials above are examples for a local development environment. Use the credentials configured on your own computer. Do not commit passwords or other secrets to GitHub.

### 4. Create the Database

1. Start Apache and MySQL from XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a database named `aevent_db` if it does not already exist.
4. Confirm that the database settings in `.env` match your MySQL configuration.

**Important:** Back up any existing database before importing, migrating, or resetting data.

### 5. Prepare the Database

Inspect the project's migrations and existing database setup before running migrations.

```bash
php artisan migrate:status
```

If the migrations are ready and the database is configured correctly, run:

```bash
php artisan migrate
```

Do not use database-reset commands on an existing database unless you intend to delete its data.

### 6. Install Frontend Dependencies

```bash
npm install
npm run build
```

### 7. Start the Application

```bash
php artisan serve
```

Open the local application at:

`http://127.0.0.1:8000`

## API Endpoints

The following Users API endpoints are registered in the application.

| Method | Endpoint | Purpose |
|---|---|---|
| POST | `/api/login` | Log in through the API |
| POST | `/api/logout` | Log out through the API |
| GET | `/api/users` | Retrieve users |
| POST | `/api/users` | Create a user |
| GET | `/api/users/{user}` | Retrieve an individual user |
| PUT/PATCH | `/api/users/{user}` | Update a user |
| DELETE | `/api/users/{user}` | Delete a user |

The actual response format, required fields, and authentication requirements should be checked against the current controllers and middleware.

### Example API Requests

Retrieve users:

```http
GET /api/users
```

Create a user:

```http
POST /api/users
Content-Type: application/json
```

Update a user:

```http
PUT /api/users/1
Content-Type: application/json
```

Delete a user:

```http
DELETE /api/users/1
```

Use Postman or another API client to test the endpoints. Supply the required request body and authentication credentials according to the API implementation.

## Web Routes

The application includes routes for the following areas:

- Administrator event, venue, booking, and user management.
- Organiser dashboard, event management, venues, bookings, and profile.
- Customer dashboard, event browsing, venues, bookings, saved events, payment pages, and receipts.
- Web login and logout.

To inspect the current routes, run:

```bash
php artisan route:list
```

## Development Notes

- Keep database credentials and application secrets in `.env`.
- Do not commit `.env` to the repository.
- Use migrations to manage database structure where applicable.
- Test API validation, authentication, authorisation, and error responses.
- Coordinate changes to shared backend files with other group members.
- Update this README whenever installation steps or project functionality change.

## Troubleshooting

**Database connection error**

- Ensure MySQL is running.
- Verify `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
- Confirm that `aevent_db` exists.
- Run `php artisan config:clear` after changing environment configuration.

**Missing frontend build files**

```bash
npm install
npm run build
```

**Route changes not appearing**

```bash
php artisan route:clear
php artisan route:list
```

## Project Repository

GitHub: https://github.com/4lyaf1rz4n4/SWC-3633_GROUP-PROJECT-BACKEND

## License

This project was developed for academic purposes as part of the SWC3633/SWC4443 Web API Development course.