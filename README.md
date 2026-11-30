# Cargo Go — Global Logistics & Shipment Management Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel_Sanctum-blue?style=flat)](https://laravel.com/docs/sanctum)
[![Leaflet](https://img.shields.io/badge/Maps-Leaflet.js_%2B_OSM-199900?style=flat&logo=leaflet&logoColor=white)](https://leafletjs.com/)
[![Tests](https://img.shields.io/badge/Tests-40%20Passed%20(100%25)-emerald?style=flat)](#testing--verification)

> **Enterprise Global Logistics Tracking & Operations Management System** built with **Laravel 12**, **Service Layer Pattern**, **Role-Based Access Control (Policies/Gates)**, **Deterministic Delay & ETA Engine**, **Append-Only Tracking History**, **Leaflet.js + OpenStreetMap**, and a **RESTful API powered by Laravel Sanctum**.

Designed following the timeless, clean 2D aesthetic of modern Scandinavian / Swiss design systems (inspired by Linear and Flexport): crisp off-white `#F8FAFC`, 1px borders `#E2E8F0`, deep slate/navy `#0F172A` brand palette, Inter typography, and JetBrains Mono for telemetry.

---

## Table of Contents

1. [Architecture & Design Principles](#1-architecture--design-principles)
2. [Shipment Lifecycle State Machine](#2-shipment-lifecycle-state-machine)
3. [Deterministic ETA & Delay Engine](#3-deterministic-eta--delay-engine)
4. [Entity Relationship Diagram (ERD) & Data Dictionary](#4-entity-relationship-diagram-erd--data-dictionary)
5. [Role-Based Access Control (RBAC) Matrix](#5-role-based-access-control-rbac-matrix)
6. [Interactive Maps & External Weather API](#6-interactive-maps--external-weather-api)
7. [REST API Documentation & Postman Collection](#7-rest-api-documentation--postman-collection)
8. [Demo Accounts](#8-demo-accounts)
9. [Installation & Setup Guide](#9-installation--setup-guide)
10. [Testing & Verification](#10-testing--verification)
11. [Third-Party Libraries & Attribution](#11-third-party-libraries--attribution)
12. [Known Limitations & Future Roadmap](#12-known-limitations--future-roadmap)
13. [Code Ownership & Architecture Defense Guide](#13-code-ownership--architecture-defense-guide)

---

## 1. Architecture & Design Principles

Cargo Go enforces strict separation of concerns through a layered architectural pattern:

```
[ HTTP Layer / Web Request / REST Client ]
                    │
                    ▼
[ Form Request Validation ] ──► (Strict rules, prevents invalid input early)
                    │
                    ▼
[ Policies & Gates ] ─────────► (Multi-tenant customer isolation & RBAC)
                    │
                    ▼
[ Thin Controller ] ──────────► (HTTP response orchestration only, NO business logic)
                    │
                    ▼
[ Service Layer ]
  ├── ShipmentService  ───────► (CRUD, filtering, multi-model transactions)
  ├── TrackingService  ───────► (Append-only event log, lifecycle state validator)
  ├── EtaService       ───────► (Deterministic delay calculation & threshold engine)
  ├── ExceptionService ───────► (Incident lifecycle: Open -> Investigating -> Resolved)
  ├── WeatherService   ───────► (Resilient Open-Meteo API consumer with cache fallback)
  └── AuditService     ───────► (Immutable audit logging with JSON diffs)
                    │
                    ▼
[ Eloquent Models & DB ] ─────► (Strict Enums, DB Transactions, Foreign Keys)
```

### Key Software Engineering Decisions:
- **Thin Controllers, Rich Services:** Controllers never execute queries or mutate business state directly.
- **Strict Database Transactions (`DB::transaction`):** Status transitions, tracking events, and item manifests execute atomically.
- **Append-Only Historical Telemetry:** Old tracking events are never overwritten or updated; all milestones are permanently recorded.
- **Post-Delivery Immutability:** Once a shipment enters `DELIVERED` status, the service layer rejects all mutations, edits, tracking additions, and deletions.

---

## 2. Shipment Lifecycle State Machine

Shipment progression is governed by a strict, forward-only deterministic state machine defined in `config/logistics.php`:

```mermaid
stateDiagram-v2
    [*] --> CREATED: Initial Booking Registration
    CREATED --> BOOKED: Vessel / Carrier Slot Confirmed
    BOOKED --> PICKED_UP: Cargo Dispatched / Departed Origin
    PICKED_UP --> IN_TRANSIT: In Voyage / Checkpoints Logged
    IN_TRANSIT --> DELIVERED: Discharged & Consignee Custody
    DELIVERED --> [*]: Final (Immutable - Edits Blocked)
```

- Backward transitions (e.g. `IN_TRANSIT` $\to$ `CREATED`) are blocked at both Service and Policy layers.
- Skip transitions (e.g. `CREATED` $\to$ `DELIVERED`) throw `InvalidArgumentException` and return HTTP 422 in the API.

---

## 3. Deterministic ETA & Delay Engine

### Configurable Thresholds (`config/logistics.php`)
Delay rules are decoupled from business code and read from configuration:

$$\Delta t = \text{estimated\_arrival} - \text{expected\_arrival}$$

If $\Delta t > 0$, the shipment is automatically marked as delayed (`is_delayed = true`) with delay severity classified as:

| Delay Duration ($\Delta t$) | Severity Class | Visual Badge Color |
|-----------------------------|----------------|--------------------|
| $0 < \Delta t \le 6\text{ hours}$ | `LOW` | Muted Amber (`amber-100`) |
| $6 < \Delta t \le 24\text{ hours}$ | `MEDIUM` | Warm Orange (`orange-100`) |
| $\Delta t > 24\text{ hours}$ | `HIGH` | Deep Rose / Red (`rose-100`) |

> **Note on Weather Context:** Real-time Open-Meteo weather data is retrieved for destination coordinates purely to provide operational situational awareness for logistics operators. It is **never** presented as automated proof or an AI prediction of delay.

---

## 4. Entity Relationship Diagram (ERD) & Data Dictionary

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "customer_id"
    USERS ||--o{ TRACKING_EVENTS : "created_by"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "created_by"
    USERS ||--o{ AUDIT_LOGS : "user_id"
    CARRIERS ||--o{ SHIPMENTS : "carrier_id"
    LOCATIONS ||--o{ SHIPMENTS : "origin_id"
    LOCATIONS ||--o{ SHIPMENTS : "destination_id"
    LOCATIONS ||--o{ TRACKING_EVENTS : "location_id"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "shipment_id"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "shipment_id"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "shipment_id"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, operator, customer"
        datetime email_verified_at
        timestamps created_at_updated_at
    }

    CARRIERS {
        bigint id PK
        string name
        string code UK
        enum type "SEA, AIR, LAND"
        string contact_email
        string contact_phone
        text description
        boolean is_active
        timestamps created_at_updated_at
    }

    LOCATIONS {
        bigint id PK
        string name
        string code UK
        string city
        string country
        decimal latitude
        decimal longitude
        string type "PORT, AIRPORT, WAREHOUSE, TERMINAL"
        boolean is_active
        timestamps created_at_updated_at
    }

    SHIPMENTS {
        bigint id PK
        string shipment_number UK
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        enum current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED"
        string cargo_type
        decimal weight_kg
        decimal volume_cbm
        datetime expected_departure
        datetime expected_arrival
        datetime estimated_arrival
        datetime actual_departure
        datetime actual_arrival
        boolean is_delayed
        decimal delay_hours
        enum delay_severity "LOW, MEDIUM, HIGH"
        text notes
        timestamps created_at_updated_at
    }

    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string description
        int quantity
        string unit
        decimal weight_kg
        timestamps created_at_updated_at
    }

    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        bigint created_by FK
        enum status
        bigint location_id FK
        string custom_location_name
        decimal latitude
        decimal longitude
        text description
        datetime occurred_at
        timestamps created_at_updated_at
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        bigint created_by FK
        enum type "CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE"
        enum severity "LOW, MEDIUM, HIGH"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        text notes
        datetime detected_at
        datetime resolved_at
        timestamps created_at_updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action "created, updated, deleted, status_changed"
        string auditable_type
        bigint auditable_id
        json old_values
        json new_values
        string ip_address
        timestamp created_at
    }
```

---

## 5. Role-Based Access Control (RBAC) Matrix

Server-side authorization is strictly enforced via Laravel Policies (`ShipmentPolicy`, `CarrierPolicy`, `LocationPolicy`, etc.) and the `EnsureRole` middleware.

| Action / Capability | Customer | Logistics Operator | Administrator |
|---|:---:|:---:|:---:|
| View Dashboard Metrics & Charts | Own Data Only | Full Fleet Data | Full Fleet Data |
| View Shipments List & Details | Own Shipments Only | All Shipments | All Shipments |
| Filter & Search Shipments | Own Scope | All Scope | All Scope |
| Create New Shipment | ❌ (403) | ✅ | ✅ |
| Update Shipment Details | ❌ (403) | ✅ (unless Delivered) | ✅ (unless Delivered) |
| Delete Shipment | ❌ (403) | ❌ (403) | ✅ (unless Delivered) |
| Append Tracking Events | ❌ (403) | ✅ | ✅ |
| Report & Resolve Exceptions | ❌ (Read Only) | ✅ | ✅ |
| Manage Carriers & Locations | ❌ (403) | ❌ (403) | ✅ |
| Manage System Users | ❌ (403) | ❌ (403) | ✅ |
| Access Immutable Audit Ledger | ❌ (403) | ❌ (403) | ✅ |

---

## 6. Interactive Maps & External Weather API

### Leaflet.js + OpenStreetMap (OSM)
- **Origin Waypoint:** Highlighted with an emerald green pulse marker.
- **Destination Waypoint:** Marked with a red terminal beacon marker.
- **Checkpoint Events:** Intermediate tracking events with chronological timestamps, waypoint names, and status popups.
- **Route Polyline:** Dashed navy geodesic path connecting all nodes with automatic viewport bounding (`map.fitBounds`).
- **Attribution:** Fully compliant OpenStreetMap contributors credit.

### Open-Meteo Weather Integration (`WeatherService.php`)
- Queries Open-Meteo's free REST endpoint at destination coordinates (`latitude`, `longitude`).
- **Resilience:** Guaranteed 5-second connection timeout, `try/catch` fallback returning `null`, and 30-minute caching via Laravel `Cache::remember`.
- External API network outages **never** crash or stall page rendering.

---

## 7. REST API Documentation & Postman Collection

All REST API endpoints are authenticated using **Laravel Sanctum Bearer Tokens** and return standard HTTP status codes (`200 OK`, `201 Created`, `401 Unauthorized`, `403 Forbidden`, `404 Not Found`, `422 Unprocessable Content`).

### Ready-to-Import Postman Collection
A complete Postman file is included in the project root:
[`cargotrace_postman_collection.json`](file:///C:/Users/USER/.gemini/antigravity/scratch/cargotrace/cargotrace_postman_collection.json)

### Core Endpoints Reference

| Method | Endpoint | Description | Auth Required |
|---|---|---|:---:|
| `POST` | `/api/register` | Register new customer account | No |
| `POST` | `/api/login` | Obtain Sanctum API bearer token | No |
| `POST` | `/api/logout` | Revoke active access token | Yes (Sanctum) |
| `GET` | `/api/user` | Fetch authenticated user profile | Yes (Sanctum) |
| `GET` | `/api/shipments` | List shipments (scoped by role, filters supported) | Yes (Sanctum) |
| `POST` | `/api/shipments` | Create new shipment with items manifest | Yes (Operator/Admin) |
| `GET` | `/api/shipments/{id}` | Retrieve shipment details, timeline & exceptions | Yes (Sanctum) |
| `PUT` | `/api/shipments/{id}` | Update shipment attributes | Yes (Operator/Admin) |
| `DELETE` | `/api/shipments/{id}` | Delete shipment | Yes (Admin) |
| `GET` | `/api/shipments/{id}/tracking` | Retrieve tracking event timeline | Yes (Sanctum) |
| `POST` | `/api/shipments/{id}/tracking` | Append new tracking milestone (validates state transition) | Yes (Operator/Admin) |
| `GET` | `/api/shipments/{id}/exceptions` | List exceptions for a shipment | Yes (Sanctum) |
| `POST` | `/api/shipments/{id}/exceptions` | Report new cargo exception incident | Yes (Operator/Admin) |
| `PATCH` | `/api/exceptions/{id}` | Update or resolve exception status | Yes (Operator/Admin) |
| `GET` | `/api/carriers` | List active carriers | Yes (Sanctum) |
| `POST` | `/api/carriers` | Register carrier | Yes (Admin) |
| `GET` | `/api/locations` | List global ports and terminals | Yes (Sanctum) |
| `POST` | `/api/locations` | Add location node | Yes (Admin) |

---

## 8. Demo Accounts

All accounts share the default development password: `password`.

| Role | Email Address | Password | Intended Use Case |
|---|---|---|---|
| **Administrator** | `admin@cargotrace.com` | `password` | Master configuration, carrier/location management, audit logs, all shipments |
| **Logistics Operator** | `operator@cargotrace.com` | `password` | Daily operations: create shipments, log tracking events, report exceptions |
| **Customer #1** | `customer@cargotrace.com` | `password` | Acme Global Imports: tracks transpacific & European container consignments |
| **Customer #2** | `customer2@cargotrace.com` | `password` | Nordic Pacific Trading: used to verify customer isolation and multi-tenancy |

---

## 9. Installation & Setup Guide

### Prerequisites
- PHP 8.2 or 8.3+ with `pdo_sqlite` / `pdo_mysql`, `curl`, `mbstring`, `openssl`
- Composer 2.x

### Steps

```bash
# 1. Clone or navigate to the project directory
cd cargotrace

# 2. Install dependencies (already included in repository environment)
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Run migrations and realistic demo seeders
php artisan migrate:fresh --seed

# 5. Run the automated test suite
php artisan test

# 6. Launch the local development server
php artisan serve
```

Visit the application at: **`http://localhost:8000`**

---

## 10. Testing & Verification

The test suite includes **40 automated tests with 118 assertions (100% passing)** covering:
- **Public Home Page & Privacy Guard:** International hubs/carriers rendering on `/` and sanitized public waybill lookup without exposing customer identity or manifest notes.
- **Web & API Auth:** Login, invalid credentials, register customer, logout, Sanctum token generation, 401 guard.
- **Multi-Tenant Customer Isolation:** Customer A is blocked (HTTP 403) from inspecting Customer B's shipment in both Web and API.
- **State Machine Verification:** Full forward lifecycle flow (`CREATED` $\to$ `DELIVERED`), rejection of backwards transitions, rejection of illegal skips, and delivered shipment immutability.
- **Deterministic Delay & ETA Engine & Group Presets:** On-time verification, Low/Medium/High severity rules, dynamic preset switching, and progress percentage metrics.
- **External Geocoding Service & REST API:** Geocoding timeout/fallback resilience, JSON structure tests, input validation errors (422), and CRUD operations.

Run the test suite anytime with:
```bash
php artisan test
```

---

## 11. Third-Party Libraries & Attribution

| Library / Resource | Purpose | License / Source |
|---|---|---|
| **Laravel Framework 12** | Core MVC, Service container, Eloquent ORM, Routing | MIT License |
| **Laravel Sanctum** | Lightweight token authentication for SPAs and mobile/REST APIs | MIT License |
| **Tailwind CSS (CDN)** | Utility-first Scandinavian 2D design system styling | MIT License |
| **Leaflet.js (v1.9.4)** | Interactive route and waypoint map rendering | BSD 2-Clause |
| **OpenStreetMap** | Map tile provider & cartographic data | © OpenStreetMap contributors (ODbL) |
| **Chart.js (v4.x)** | Clean SVG/Canvas dashboard visualizations | MIT License |
| **Open-Meteo API** | Free open-source non-commercial weather data API | Open-Meteo Terms (CC-BY 4.0) |
| **Inter & JetBrains Mono** | Primary UI and telemetry typography | SIL Open Font License |

---

## 12. Known Limitations & Future Roadmap

### Current Limitations:
1. **Weather Forecasts:** Only current atmospheric readings at destination nodes are displayed; real-time maritime mid-ocean weather requires commercial satellite AIS feeds (e.g., MarineTraffic / Spire API).
2. **File Attachments:** Customs documentation and Bill of Lading PDF uploads are currently tracked via reference numbers rather than S3 storage.

### Future Roadmap:
- **Webhook Subscriptions:** Dispatch signed HMAC payloads on status changes for enterprise customer TMS integration.
- **Automated Geofencing:** Auto-trigger `IN_TRANSIT` waypoint events when GPS coordinates enter a 5-nautical-mile radius of a port node.
- **Multi-Currency Freight Invoicing:** Automated billing and demurrage computation based on delay severity.

---

## 13. Code Ownership & Architecture Defense Guide

*(Prepared for the UAS Web Programming 2 Technical Code Defense & Interview)*

### 1. Where does the business logic live?
> **Answer:** All business logic is encapsulated in the **Service Layer** (`app/Services/ShipmentService.php`, `TrackingService.php`, `EtaService.php`, `ExceptionService.php`, `WeatherService.php`). Controllers remain strictly thin, only handling request acceptance and response rendering.

### 2. How is multi-tenant customer isolation enforced?
> **Answer:** Authorization is checked at the server level via **Laravel Policies** (`ShipmentPolicy.php`). In addition, `ShipmentService::list()` automatically applies the query scope `forCustomer($user->id)` whenever a customer issues a request. Even if a customer attempts to query ID #2 directly, the policy throws a 403 Forbidden exception.

### 3. How do you prevent invalid status jumps?
> **Answer:** `ShipmentStatus` enum provides a `canTransitionTo()` method backed by `config/logistics.php`. Whenever `TrackingService::addEvent()` or `ShipmentService::transitionStatus()` is invoked, the transition is validated against the whitelist. Any illegal transition throws an `InvalidArgumentException`, aborting the database transaction and returning a clean HTTP 422.

### 4. How does the ETA delay rule work?
> **Answer:** `EtaService::recalculateDelay()` compares `estimated_arrival` against `expected_arrival`. If estimated is greater, it calculates the delay in hours and classifies the severity (`LOW`, `MEDIUM`, `HIGH`) by comparing against configurable parameters in `config/logistics.php`.
