# Event Ticketing Database

## Overview
MySQL database untuk Event Ticketing System. Terdiri daripada 5 tables
yang saling berkaitan untuk manage users, venues, events, bookings, dan payments.

## Tables

### 1. users
Menyimpan semua pengguna sistem.
- **Roles:** admin, organiser, customer
- **Records:** 6

### 2. venues
Tempat event diadakan.
- **Records:** 6

### 3. events
Event yang diorganize oleh organiser.
- **Records:** 6
- **Foreign Keys:** venue_id, organiser_id

### 4. bookings
Booking yang dibuat oleh customer.
- **Records:** 5
- **Foreign Keys:** user_id, event_id

### 5. payments
Payment untuk setiap booking.
- **Records:** 5
- **Foreign Key:** booking_id

## Relationships
- users (1) → (M) events     [organiser creates events]
- users (1) → (M) bookings   [customer makes bookings]
- venues (1) → (M) events    [event held at venue]
- events (1) → (M) bookings  [event has many bookings]
- bookings (1) → (1) payments [booking has one payment]

## Files
- `event_ticketing.sql` — DDL + DML (CREATE + INSERT)
- `ERD.png` — Entity Relationship Diagram

## Setup
1. Buka phpMyAdmin
2. Import `event_ticketing.sql`
3. Database sedia digunakan

## Test Credentials
- Admin: alyafirzana@aevent.com
- Organiser: qistina@aevent.com
- Customer: dindin@aevent.com
(Password: di-hash dalam database)