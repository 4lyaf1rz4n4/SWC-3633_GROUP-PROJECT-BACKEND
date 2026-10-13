# AEvent — Event Ticketing & Venue Booking System

AEvent is a web-based Event Ticketing and Venue Booking System developed for the SWC3633/SWC4443 Web API Development course. The system provides separate workspaces for administrators, event organisers, and customers to manage events, venues, bookings, and user information.

## Project Overview

AEvent aims to centralise event and venue management in one application. It provides role-specific pages and supports event discovery, booking management, venue management, and user administration.

### Main Modules

**Administrator**
- Access the administrator workspace.
- Manage events, including creating, viewing, updating, and deleting event records.
- Manage venue records.
- Manage venue schedules and availability.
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
- View venue time slots and availability.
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

**Venues API**
- Retrieve venues with search, filtering, sorting, and pagination.
- Retrieve a single venue.
- Create a new venue.
- Update an existing venue.
- Delete a venue.

**Schedules API**
- Retrieve schedules for a specific venue.
- Filter schedules by date and status.
- Create, update, and delete schedules (administrator only).

**Authentication API**
- Register new user accounts (assigned the customer role).
- Login with email and password.
- Logout.
- Retrieve the currently authenticated user.

## Technology Stack

| Component | Technology |
|---|---|
| Backend and web framework | Laravel 13 |
| Programming language | PHP 8.4 |
| Database | MySQL |
| API authentication package | Laravel Sanctum |
| Frontend | HTML, CSS, and vanilla JavaScript |
| Dependency management | Composer and npm |
| Local development environment | XAMPP / Laravel Herd |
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

```bash
git clone https://github.com/4lyaf1rz4n4/SWC-3633_GROUP-PROJECT-BACKEND.git
cd SWC-3633_GROUP-PROJECT-BACKEND