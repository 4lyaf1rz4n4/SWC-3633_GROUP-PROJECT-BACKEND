# SWC3633/SWC4443 — Event Ticketing & Venue Booking System

A RESTful Web API project for an Event Ticketing and Venue Booking System — developed as part of the Web API Development course (SWC3633/SWC4443).

---

## 📋 Project Overview

The system allows:
- **Customers** to browse events, book tickets, and manage their bookings
- **Organisers** to create and manage events, venues, and bookings
- **Admins** to manage users, venues, and view all system data

Built with **Laravel 11 REST API** (backend) + **Vanilla JavaScript + Bootstrap 5** (frontend).

---

## 👥 Group Members

| # | Name | Student ID | Role |
|---|------|-----------|------|
| 1 | Alya Firzana | AM2412018016 | User Module |
| 2 | Amalia Qistina | AM2412018307 | Customer Frontend + Event Module Backend |
| 3 | Ajlaa Halim | [ID] | [Role] |
| 4 | [Name] | [ID] | [Role] |
| 5 | [Name] | [ID] | [Role] |


---

## Team Contributions

### 1. Alya Firzana — Users Module
**Responsibilities:**
- Develop the Users API for user management.
- Implement user CRUD operations.
- Handle request validation and API responses.
- Test API endpoints using Postman.
- Integrate the Users API with the AEvent frontend.

**Module Status:** Developed and undergoing integration and testing.

### 2. Ajla — Events Module
**Responsibilities:**
- Develop the Events module.
- Implement event-related CRUD operations.
- Manage event information through the API.
- Integrate event functionality with the system.
- Support QR code functionality for event references where applicable.

**Module Status:** Under development.

### 3. Amalia — Venues Module
**Responsibilities:**
- Develop the Venues module.
- Implement venue management functionality.
- Manage venue information and availability where implemented.
- Integrate venue functionality with the backend and frontend.

**Module Status:** Under development.

### Collaborative Development
All team members contribute to integrating their respective modules into the Eventora system. Integration includes API testing, database connectivity, frontend-backend communication, debugging, and project documentation.

-----

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11, PHP 8.4, Composer, Node,js, npm, Git, REST API routes |
| **Database** | MySQL (6 tables) |
| **Frontend** | Laravel 13, HTML5, CSS3 (Bootstrap 5), Vanilla JavaScript |
| **API Testing** | Postman |
| **Auth** |  Sanctum  |

---

## 📁 Repository Structure

```text
SWC-3633_GROUP-PROJECT-BACKEND/
├── app/                         
├── routes/                      
├── database/                    
├── frontend-amalia/             
│   ├── index.html                
│   ├── login.html                
│   ├── register.html             
│   ├── events.html              
│   ├── event-detail.html         
│   ├── my-bookings.html          
│   ├── admin/                    
│   ├── organiser/               
│   ├── postman/                  
│   ├── postman-screenshots/     
│   ├── README.md                 
│   └── API-DOCUMENTATION.md      
├── backend-event-module/         
│   ├── Event.php
│   ├── EventController.php
│   └── api-routes.php
└── database/
    ├── event_ticketing.sql      
    ├── ERD.png                   
    └── README.md                 

### Backend Setup

```bash
# 1. Clone repo
git clone https://github.com/4lyaf1rz4n4/SWC-3633_GROUP-PROJECT-BACKEND.git
cd SWC-3633_GROUP-PROJECT-BACKEND

# 2. Install dependencies
composer install
...
php artisan serve
```  

API runs at: `http://localhost:8000/api`

### Frontend Setup
```bash                                
# From project root
cd frontend-amalia

# Run static server
python3 -m http.server 3000
``


 Users API — Alya Firzana

This module focuses on user management and API integration developed by Alya Firzana.

### Responsibilities
- Develop the Users API endpoints.
- Implement user-related CRUD operations.
- Handle request validation and API responses.
- Test API requests and responses using Postman.
- Integrate the Users API with the AEvent frontend.

### Users API Endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/users` | Retrieve users, with pagination support |
| POST | `/api/users` | Create a new user |
| GET | `/api/users/{user}` | Retrieve a specific user |
| PUT/PATCH | `/api/users/{user}` | Update user information |
| DELETE | `/api/users/{user}` | Delete a user |

*These endpoints should be verified against the current `routes/api.php` before submission.*

## API Rate Limiting

The AEvent system uses API rate limiting to help prevent excessive requests, reduce server overload, and improve API reliability.

The Events API currently defines separate rate-limiting middleware groups for read and write operations:

- **Read Operations:** `throttle:api`
- **Write Operations:** `throttle:writes`

The Users and Venues modules will follow the appropriate rate-limiting configuration during integration.

Rate limiting helps protect API endpoints by restricting the number of requests allowed within a specified period. When the configured limit is exceeded, the server may return an HTTP `429 Too Many Requests` response.


##  AEvent Frontend Interface

The AEvent frontend provides interfaces for different user roles.

### Admin
- Access the administration interface.
- Manage the available administrative functions.

### Organiser
- Access the organiser dashboard.
- Manage event-related information through the available interface.

### Customer
- Browse events and venues.
- Access customer-related pages, including bookings where implemented.

### Interface Design
- White and navy-blue colour theme.
- Consistent navigation and page layouts.
- Laravel Blade templates, CSS, JavaScript, and Vite asset tooling.

The frontend is designed to work with the backend API and database according to the implemented features.

Frontend opens at: `http://localhost:3000` 

---
