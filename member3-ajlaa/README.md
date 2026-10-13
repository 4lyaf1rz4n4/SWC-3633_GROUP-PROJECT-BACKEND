# Member 3 — Venue & Schedule Management

SWC 3633 Web API Development — Group Project

## Overview

This folder contains Member 3's contribution to the shared Event Ticketing 
system:

- **Backend:** `/api/venues` RESTful API with CRUD, search, filter, sort, 
and pagination
- **Middleware:** Request logging middleware
- **Frontend:** 4-page application covering Customer, Organiser, and 
Administrator roles
- **Database:** DDL, DML, and ERD files
- **Evidence:** Postman collection + screenshots

## Folder Structure

member3-ajlaa/
├── backend-venue-module/
├── database/
├── frontend/
├── postman/
└── README.md

## API Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | /api/venues | List all venues |
| GET | /api/venues/{id} | Get single venue |
| POST | /api/venues | Create a new venue |
| PUT | /api/venues/{id} | Update venue |
| DELETE | /api/venues/{id} | Delete venue |

## Query Parameters

- search — search in venue_name or address
- status — available | unavailable | maintenance
- min_capacity / max_capacity — capacity range
- sort — venue_name | capacity | created_at
- order — asc | desc
- page / limit — pagination

## Features

### Backend
- Full CRUD on /api/venues
- Search, filter, sort, pagination
- Request validation with JSON errors
- Logging middleware — logs requests to storage/logs/laravel.log

### Frontend (All 3 Roles)
- Customer: Browse venues, search, view details
- Organiser: Find venues, submit venue requests
- Admin: Add/edit/delete venues

## Author

Member 3 — Ajlaa Halim
