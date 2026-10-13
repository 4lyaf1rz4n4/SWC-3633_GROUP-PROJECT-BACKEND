# Amalia Qistina — Customer Frontend & Event Module

## 👤 Student Information
- **Name:** Amalia Qistina
- **Student ID:** AM2412018307
- **Role:** Frontend Developer (Customer Flow) + Event Module Backend
- **GitHub:** [amaliaqistina936-sketch](https://github.com/amaliaqistina936-sketch)

---

## 📋 Overview

This folder contains my individual contributions to the EventTix project — an event ticketing and venue booking system. My work covers three main areas:

1. **Customer Frontend** — Full UI for customers to browse and book events
2. **Admin Frontend** — Dashboard, user management, and venue management
3. **Organiser Frontend** — Dashboard, event creation, and booking management
4. **Database Design** — 5 tables with sample data
5. **Backend Event Module** — Event API with full CRUD operations

---

## 🎨 Frontend Pages

### Customer Pages (Main Flow)

| Page | File | Description |
|------|------|-------------|
| **Landing Page** | `index.html` | Hero section, categories, featured events |
| **Login** | `login.html` | Customer login with JWT token handling |
| **Register** | `register.html` | Customer registration form |
| **Events** | `events.html` | Browse all events with search & filter |
| **Event Detail** | `event-detail.html` | View single event + booking form |
| **My Bookings** | `my-bookings.html` | View & cancel own bookings |

### Admin Pages

| Page | File | Description |
|------|------|-------------|
| **Dashboard** | `admin/dashboard.html` | System statistics overview |
| **Users** | `admin/users.html` | Manage users (add/edit/delete) |
| **Venues** | `admin/venues.html` | Manage venues (add/edit) |

### Organiser Pages

| Page | File | Description |
|------|------|-------------|
| **Dashboard** | `organiser/dashboard.html` | Event & booking statistics |
| **Create Event** | `organiser/create-event.html` | Form to create new events |
| **Manage Bookings** | `organiser/manage-bookings.html` | View & update booking status |
| **Venues** | `organiser/venues.html` | Add & manage venues |

---

## 🛠️ Technology Stack

- **HTML5** — Semantic markup
- **CSS3** — Custom styling with CSS variables
- **Bootstrap 5** — Responsive framework
- **Bootstrap Icons** — Icon library
- **JavaScript (Vanilla)** — Pure JS
- **Fetch API** — For API calls (mock data currently)
- **LocalStorage** — For JWT token & user session

---

## 🎨 Design System

**Theme:** Soft Pink & Grey

| Role | Color | Hex |
|------|-------|-----|
| Primary (Pink) | Accent, buttons | `#d88a9b` |
| Pink Dark | Hover states | `#b96b7d` |
| Pink Light | Highlights | `#f4d5dc` |
| Grey Dark | Navbar, footer | `#333333` |
| Grey Light | Background | `#f5f5f7` |

---

## 🗄️ Database Design

Located in: `/database/`

**5 Tables:**
1. `users` — Admin, Organiser, Customer
2. `venues` — Event venues
3. `events` — Events with FK
4. `bookings` — Customer bookings
5. `payments` — Payment records

---

## 🔧 Backend Event Module

Located in: `/backend-event-module/`

**Files:**
- `Event.php` — Model
- `EventController.php` — Controller
- `api-routes.php` — Routes

**API Endpoints:**

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/events` | List events |
| GET | `/api/events/{id}` | Single event |
| POST | `/api/events` | Create |
| PUT | `/api/events/{id}` | Update |
| DELETE | `/api/events/{id}` | Delete |

---

## 📸 Postman Testing

Located in: `/postman/` and `/postman-screenshots/`

**7 API Tests Documented**

---

## 🔐 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Customer | `test@example.com` | `password123` |
| Admin | `admin@example.com` | `admin123` |
| Organiser | `organiser@example.com` | `organiser123` |

---

## 🚀 How to Run

### Frontend (Static Server)

From this folder:

```bash
python3 -m http.server 3000
```  

### Backend API (Laravel)
The full Laravel app runs from the group repo root:

```bash
cd ..
composer install
php artisan serve
```

API runs at: `http://localhost:8000/api/events`

**Note:** Ensure database `event_ticketing` is imported via phpMyAdmin before starting.

---

## 📌 Notes

- Frontend currently uses **mock data** — will connect to real API when backend deployed
- JWT authentication is simulated in the frontend using localStorage
- API base URL can be changed in `js/api.js`
- Ensure both frontend (port 3000) and backend (port 8000) are running

---

## ✅ Contribution Summary

| Area | Deliverables |
|------|--------------|
| **Frontend** | 13 HTML pages + shared CSS/JS |
| **Design** | Custom soft pink + grey theme |
| **Database** | 5 tables, 28 sample records, SQL scripts, ERD |
| **Backend** | Event model, controller, API routes |
| **Documentation** | README, API Documentation, Postman collection |

---

**Last Updated:** October 2026