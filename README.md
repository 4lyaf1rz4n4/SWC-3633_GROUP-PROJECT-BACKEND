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
| 1 | Alya Firzana | [ID] | [Role] |
| 2 | Amalia Qistina | AM2412018307 | Customer Frontend + Event Module Backend |
| 3 | Ajlaa Halim | [ID] | [Role] |
| 4 | [Name] | [ID] | [Role] |
| 5 | [Name] | [ID] | [Role] |

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11, PHP 8.4 |
| **Database** | MySQL (5 tables) |
| **Frontend** | HTML5, CSS3 (Bootstrap 5), Vanilla JavaScript |
| **API Testing** | Postman |
| **Auth** | JWT / Sanctum (in progress) |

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
Frontend opens at: `http://localhost:3000` 

---