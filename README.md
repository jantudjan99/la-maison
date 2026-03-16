# La Maison Restaurant Reservation System

---

## Project Description

This is a **restaurant reservation system** for **La Maison**. Guests can book tables online through a **public reservation page**, and staff can manage reservations via an **admin dashboard**.

**Features include:**
- Regular reservations (1–10 guests)
- Private dining reservations (6–12 guests, Fridays & Saturdays, 18:00–22:00)
- Capacity limits per time slot (20 for regular, 12 for private dining)
- Reservation status management: **Pending, Confirmed, Cancelled, Completed**
- Dynamic time slot selection based on availability

**Technology stack:**
- **Backend:** PHP 8.2+ with Symfony 6/7  
- **Frontend:** Twig templates, HTML/CSS  
- **Database:** PostgreSQL 15+ (MySQL also possible)  
- **Environment:** Docker + docker-compose  

---

## Prerequisites

- Docker ≥ 20.x  
- Docker Compose ≥ 2.x  
- PHP ≥ 8.2 (inside container)  
- Composer (optional, for local development)  

---

## Setup Instructions

1. **Clone the repository:**
```bash
git clone <repo-url>
cd <repo-folder>
```

2. **Copy .env file and configure database URL:**
```bash
cp .env.example .env
# Ensure DATABASE_URL is set correctly:
# DATABASE_URL="postgresql://postgres:postgres@database:5432/la_maison?serverVersion=15&charset=utf8"
```

3. **Build and run Docker containers:**
```bash
docker compose up --build
```
This starts:
- **Database container** (PostgreSQL)  
- **PHP/Symfony container** (runs the app)

No extra commands are needed; the database initializes automatically.

4. **Access the application in your browser:**
- **Public reservation page:** [http://localhost:8005/reservation](http://localhost:8005/reservation)  
- **Admin dashboard:** [http://localhost:8005/admin](http://localhost:8005/admin)  

---

## Public Reservation Page

The reservation form collects:
- **Full Name** (required)  
- **Email** (required, validated)  
- **Phone Number** (required)  
- **Date** (future dates within next 30 days)  
- **Time Slot** (available slots based on capacity)  
- **Party Size** (1–10 for regular, 6–12 for private dining)  
- **Special Requests** (optional, max 500 characters)  
- **Private Dining Option** (only for Fridays/Saturdays)  

**Rules:**
- Operating hours: **12:00–22:00**, with **30-minute intervals**  
- Last reservation slot: **21:00**  
- Maximum guests per slot: **20** (regular), **12** (private dining)  
- Private dining: only **Fridays & Saturdays, 18:00–22:00**, one booking per slot  
- Confirmation page shows reservation details with a unique reference code: `LM-XXXXX`  

---

## Admin Dashboard

Accessible at `/admin`.  

**Features:**
- **Reservation List:** sortable by date, filterable by date/status, shows expected guest total per day  
- **Reservation Detail:** full information including special requests and timestamps  
- **Status Management:** change status to Pending, Confirmed, Cancelled, or Completed  
- **Visual cues:** fully booked time slots highlighted  

---

## Private Dining Rules

- Minimum 6, maximum 12 guests  
- Only Fridays & Saturdays, **18:00–22:00**  
- One private dining reservation per slot  
- Separate capacity from regular reservations  
- Time slots update dynamically based on private dining availability  

---

## Validation

- **Client-side:** basic UX validation  
- **Server-side:** authoritative checks (source of truth)  
  - Party size limits  
  - Private dining day & time restrictions  
  - Capacity enforcement  
- Errors are displayed next to the relevant field while preserving user input  

---

## Unit Tests

Tests are located in `tests/ReservationTest.php` and use **PHPUnit**.

**Examples:**
- `testRegularReservationLimit` — ensures 1–10 guests for regular reservations  
- `testPrivateDiningPartySizeValid / Invalid` — ensures private dining party size 6–12  
- `testReferenceCodeFormat` — ensures reference code format `LM-XXXXX`  
- `testPrivateDiningDay` — ensures private dining only on Fridays or Saturdays  

**Run tests:**
```bash
docker compose exec php ./vendor/bin/phpunit
```

---

## Routes Overview

| Route | Method | Description |
|-------|--------|------------|
| `/reservation` | GET/POST | Public reservation form |
| `/admin` | GET | Admin dashboard (list/filter reservations) |
| `/admin/reservation/{id}` | GET | Reservation detail |
| `/admin/reservation/{id}/status/{status}` | GET | Change reservation status |

---

## Assumptions & Decisions

- No authentication required for admin (per task instructions)  
- Time slots generated dynamically based on date & capacity  
- Reference codes generated randomly: `LM-` + 6-character hex  
- Form styling is **clean and simple**, focused on UX  
- Default database: PostgreSQL (MySQL possible via `.env`)  

---

## Known Limitations

- Admin dashboard does not paginate if reservations > 100  
- Minimal frontend JS; private dining selection updates are server-rendered  
- Not fully mobile-responsive (bonus if desired)  

---

## CSS / Styling

- Gradient background  
- Form with rounded corners, shadows, spacing  
- Tables use Bootstrap classes for striped & danger rows  
- Hover effects for buttons  

---

## How to Verify

1. Open **public page** `/reservation`  
2. Create **regular and private dining reservations**  
3. Open `/admin` and verify:
   - Reservation list and filters  
   - Status changes  
   - Guest count totals  
4. Run PHPUnit tests to verify validation rules  
```  