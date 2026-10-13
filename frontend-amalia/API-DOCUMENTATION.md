# EventTix — Event Module API Documentation

## Overview

RESTful API untuk Event Module — dibangunkan oleh Amalia Qistina.

**Base URL:** `http://localhost:8000/api`

**Response Format:** JSON

**Author:** Amalia Qistina (amaliaqistina936-sketch)

---

## Authentication

Untuk sekarang, endpoint POST/PUT/DELETE belum di-protect dengan authentication. Group akan tambah JWT/Sanctum middleware.

| Endpoint | Auth Required |
|----------|---------------|
| GET | Public |
| POST/PUT/DELETE | Akan datang |

---

## Endpoints

### 1. GET /api/events

**Purpose:** Retrieve all events with pagination, filter, search, and sort.

**Method:** GET

**URL:** http://localhost:8000/api/events

**Query Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| status | string | Filter by status |
| category | string | Filter by category |
| search | string | Search by event name |
| sort_by | string | Sort field |
| per_page | integer | Items per page |

**Sample Request:**
GET http://localhost:8000/api/events


**Sample Response (200 OK):**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "event_name": "Tech Conference 2026",
      "category": "Conference",
      "ticket_price": "150.00",
      "status": "published"
    }
  ]
}
 ```  
 
---

### 2. GET /api/events/{id}          
**Purpose:** Retrieve a single event by ID.

**Method:** GET

**URL:** `http://localhost:8000/api/events/{id}`

**Sample Request:**

```
GET http://localhost:8000/api/events/1
```

**Sample Response (200 OK):**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "event_name": "Tech Conference 2026",
    "venue": { "id": 1, "venue_name": "KLCC Hall A" },
    "organiser": { "id": 2, "name": "Amalia Qistina" }
  }
}
 ```  

**Sample Response (404 Not Found):**

```json
{
  "success": false,
  "message": "Event not found"
}
 ```  

### 3. POST /api/events
**Purpose:** Create a new event.

**Method:** POST

**URL:** http://localhost:8000/api/events

**Sample Request:**

```json

{
  "event_name": "Postman Test Event",
  "description": "Test event description",
  "category": "Workshop",
  "event_date": "2026-12-25",
  "venue_id": 1,
  "organiser_id": 2,
  "ticket_price": 100,
  "total_tickets": 100,
  "available_tickets": 100,
  "status": "published"
}
```  

**Sample Response (201 Created):**

```json

{
  "success": true,
  "message": "Event created successfully",
  "data": { "id": 7, "event_name": "Postman Test Event" }
}
```  

**Sample Response (422 Validation Error):**

```json

{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "event_name": ["The event name field must be at least 3 characters."]
  }
}
```  

### 4. PUT /api/events/{id}
**Purpose:** Update an existing event.

**Method:** PUT

**URL:** http://localhost:8000/api/events/{id}

**Sample Request:**

```json

{
  "event_name": "Postman Test Event - UPDATED",
  "ticket_price": 150
}
```  

**Sample Response (200 OK):**

```json

{
  "success": true,
  "message": "Event updated successfully",
  "data": { "id": 7, "event_name": "Postman Test Event - UPDATED" }
}
 ```  

### 5. DELETE /api/events/{id}
**Purpose:** Delete an event.

**Method:** DELETE

**URL:** http://localhost:8000/api/events/{id}

**Sample Response (200 OK):**

```json

{
  "success": true,
  "message": "Event deleted successfully"
}
 ```  