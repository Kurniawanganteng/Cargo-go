# Cargo Go — Global Logistics & Shipment Management Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Sanctum](https://img.shields.io/badge/Auth-Laravel_Sanctum-blue?style=flat)](https://laravel.com/docs/sanctum)
[![3D Globe](https://img.shields.io/badge/3D_Globe-Globe.GL-0EA5E9?style=flat)](https://globe.gl/)
[![Leaflet](https://img.shields.io/badge/Maps-Leaflet.js_%2B_OSM-199900?style=flat&logo=leaflet&logoColor=white)](https://leafletjs.com/)
[![Tests](https://img.shields.io/badge/Tests-46%20Passed%20(156%20Assertions)-emerald?style=flat)](#10-testing--verification)

> **Enterprise Global Logistics Tracking & Operations Management System** built with **Laravel 12**, **Service Layer Pattern**, **Role-Based Access Control (Policies/Gates)**, **Deterministic Delay & ETA Engine**, **Append-Only Tracking History**, **Interactive 3D Network Globe (Globe.GL + Three.js)**, **Leaflet.js + OpenStreetMap**, and a **RESTful API powered by Laravel Sanctum**.

Designed around a clean modern operations architecture: an interactive 3D global freight command globe at `/`, paired with a high-contrast Scandinavian/Swiss workspace palette (`#F8FAFC` off-white, `#E2E8F0` hairlines, `#0F172A` slate/navy brand surfaces, Inter UI typography, and JetBrains Mono telemetry).

Link URL Hosting: https://web-production-a07f0b53.up.railway.app/

---

## Table of Contents

1. [Architecture & Design Principles](#1-architecture--design-principles)
2. [Shipment Lifecycle State Machine](#2-shipment-lifecycle-state-machine)
3. [Deterministic ETA & Delay Engine](#3-deterministic-eta--delay-engine)
4. [Entity Relationship Diagram (ERD) & Data Dictionary](#4-entity-relationship-diagram-erd--data-dictionary)
5. [Role-Based Access Control (RBAC) Matrix](#5-role-based-access-control-rbac-matrix)
6. [Interactive 3D Globe, Maps & External APIs](#6-interactive-3d-globe-maps--external-apis)
7. [REST API Documentation & Postman Collection](#7-rest-api-documentation--postman-collection)
8. [Starter Accounts](#8-starter-accounts)
9. [Installation, GitHub & Cloud Hosting Guide](#9-installation-github--cloud-hosting-guide)
10. [Testing & Verification](#10-testing--verification)
11. [Third-Party Libraries & Attribution](#11-third-party-libraries--attribution)
12. [Known Limitations & Future Roadmap](#12-known-limitations--future-roadmap)
13. [Architecture Reference & Design Summary](#13-architecture-reference--design-summary)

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

## 6. Interactive 3D Globe, Maps & External APIs

### Interactive 3D International Globe (`/` via Globe.GL + Three.js)
- **Dual-Mode Satellite Earth:** Toggle seamlessly between **Daylight Terrain** (Blue Marble + topography) and **Night Ops** textures with atmospheric rim glow.
- **Floating Trade Corridors & Telemetry HUD:** Filter transpacific maritime, Asia–Europe sea lanes, intercontinental air express, and European overland corridors with animated camera fly-to (`pointOfView`), live database hub metrics, and interactive beacon inspection.
- **Public Privacy-Safe Waybill Lookup:** Search active waybill numbers directly from the globe command bar to plot the corridor arc, progress percentage, and recent custody milestones while strictly redacting private customer names and manifest notes.

### Leaflet.js + OpenStreetMap (Operations Dashboard & Route Detail)
- **Antimeridian-Safe Transpacific Rendering:** Longitude unwrapping ensures Pacific routes (e.g., Shanghai `CNSHA` $\to$ Los Angeles `USLAX`) cross the International Date Line naturally without wrapping backwards across Africa.
- **Origin / Checkpoint / Destination Beacons:** Color-coded markers, animated delay indicators, chronological waypoint popups, and automatic viewport fitting.
- **Attribution:** Compliant OpenStreetMap contributors credit.

### Open-Meteo Weather & Geocoding Integration (`WeatherService.php`, `GeocodingService.php`)
- Queries Open-Meteo's free Forecast and Geocoding REST endpoints via Laravel HTTP Client.
- **Resilience:** 5-second timeout, `try/catch` fallback (with port dictionary fallback for geocoding), and response caching (30m weather, 7d geocoding). External API outages never stall page rendering.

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

## 8. Starter Accounts

All seeded accounts share the default development password: `password`.

| Role | Email Address | Password | Intended Use Case |
|---|---|---|---|
| **Administrator** | `admin@cargotrace.com` | `password` | Master configuration, carrier/location management, audit logs, all shipments |
| **Logistics Operator** | `operator@cargotrace.com` | `password` | Daily operations: create shipments, log tracking events, report & resolve exceptions |
| **Customer #1** | `customer@cargotrace.com` | `password` | Acme Global Imports: tracks transpacific & European container consignments |
| **Customer #2** | `customer2@cargotrace.com` | `password` | Nordic Pacific Trading: verifies customer isolation and multi-tenancy |

---

## 9. Installation, GitHub & Cloud Hosting Guide

### Local Development Setup (PHP 8.2 / 8.3 + SQLite or MySQL)

```bash
# 1. Clone the repository
git clone https://github.com/<your-username>/cargo-go.git
cd cargo-go

# 2. Install PHP dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run migrations & seed international hubs, carriers & shipments
php artisan migrate:fresh --seed

# 5. Launch the local server
php artisan serve
```

Visit **`http://localhost:8000`** to explore the 3D International Globe or sign in at **`http://localhost:8000/login`**.

### Docker Compose (Apache + MySQL 8)

```bash
docker compose up -d --build
```
The container entrypoint automatically runs migrations and seeds empty databases, serving the application on **`http://localhost:8000`**.

### Cloud Hosting Deployment (Railway / Render / Fly.io via Docker)

Cargo Go ships with a production-ready `Dockerfile` (`php:8.3-apache`), `docker/entrypoint.sh` (auto-configures `$PORT`, SQLite/MySQL migrations, and initial seeding), `Procfile`, proxy header trust, and automatic production HTTPS URL scheme enforcement:
1. Push this repository to **GitHub** (`.env` and `database/*.sqlite` are safely excluded via `.gitignore`).
2. Create a new project on **Railway** or **Render** (Docker runtime) connected to your GitHub repo.
3. Set environment variables (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY=base64:...`, `APP_URL=https://your-app-domain`, plus `DB_*` if attaching managed MySQL).
4. Deploy — the container boots Apache on `$PORT`, runs `php artisan migrate --force`, seeds starter corridors if empty, and serves the live platform immediately.

---

## 10. Testing & Verification

The test suite includes **46 automated tests with 156 assertions (100% passing)** covering:
- **Public 3D Globe Home Page & Privacy Guard:** 3D globe container, international hubs/carriers rendering on `/`, and sanitized public waybill lookup without exposing customer identity or manifest notes.
- **Web & API Auth:** Login, invalid credentials, customer registration, logout, Sanctum token generation, and 401 guard.
- **Multi-Tenant Customer Isolation:** Customer A is blocked (HTTP 403) from inspecting Customer B's shipment in both Web and API.
- **Full Operational Workflows & Exceptions:** Rendering validation across all 16 authenticated pages, `OPEN` $\to$ `INVESTIGATING` $\to$ `RESOLVED` exception transitions (`PATCH`), and automated in-app database notifications on delays, exceptions, and deliveries.
- **State Machine Verification:** Full forward lifecycle flow (`CREATED` $\to$ `DELIVERED`), rejection of backwards/skip transitions, and post-delivery immutability.
- **Deterministic Delay & ETA Engine & Profiles:** On-time verification, Low/Medium/High severity rules, dynamic corridor profile switching, and progress calculation.
- **External Geocoding Service & REST API:** Geocoding timeout/fallback resilience, JSON API responses, validation (422), and CRUD operations.

Run the full test suite anytime with:
```bash
php artisan test
```

---

## 11. Third-Party Libraries & Attribution

| Library / Resource | Purpose | License / Source |
|---|---|---|
| **Laravel Framework 12** | Core MVC, Service container, Eloquent ORM, Routing | MIT License |
| **Laravel Sanctum** | Bearer token authentication for REST APIs | MIT License |
| **Tailwind CSS (CDN)** | Utility-first UI styling | MIT License |
| **Globe.GL / Three-Globe / Three.js** | Interactive 3D WebGL Earth globe, arcs, hubs & textures | MIT License |
| **Leaflet.js (v1.9.4)** | Interactive route & fleet distribution maps | BSD 2-Clause |
| **OpenStreetMap** | Map tile provider & cartographic data | © OpenStreetMap contributors (ODbL) |
| **Chart.js (v4.x)** | Dashboard status and carrier volume visualizations | MIT License |
| **Open-Meteo APIs** | Destination weather telemetry & port geocoding REST APIs | CC-BY 4.0 |
| **Inter & JetBrains Mono** | UI & telemetry monospace typography | SIL Open Font License |

---

## 12. Known Limitations & Future Roadmap

### Current Limitations:
1. **Weather Telemetry:** Current atmospheric readings are displayed at destination coordinates; mid-ocean vessel meteorological tracking requires commercial maritime AIS feeds.
2. **Document Storage:** Bill of Lading and customs declarations are referenced via shipment/exception metadata rather than external S3 object storage.

### Future Roadmap:
- **Webhook Subscriptions:** Signed HMAC webhooks on shipment status changes for enterprise TMS integration.
- **Automated Geofencing:** Trigger `IN_TRANSIT` checkpoint events automatically when telemetry coordinates enter port radius bounds.
- **Multi-Currency Freight Invoicing:** Automated billing and demurrage calculation aligned with delay severity tiers.

---

## 13. Architecture Reference & Design Summary

For deeper architectural explanations (Service Layer breakdown, state machine guarantees, multi-tenant isolation flow, and exception/notification lifecycle), see [`ARCHITECTURE_GUIDE.md`](file:///C:/Users/USER/.gemini/antigravity/scratch/cargotrace/ARCHITECTURE_GUIDE.md).

### Quick Engineering Summary
1. **Business Logic Encapsulation:** Controllers remain thin HTTP orchestrators; validation lives in Form Requests, authorization in Policies, and domain rules/transactions inside `app/Services/`.
2. **Multi-Tenant Defense in Depth:** Every customer shipment route validates ownership via `ShipmentPolicy` (403 on unauthorized access) and filters queries via `Shipment::scopeForCustomer()`.
3. **Immutable Lifecycle & Auditability:** Status jumps/reversals raise `InvalidArgumentException` (HTTP 422), old milestones are append-only, `DELIVERED` locks records permanently, and state changes write JSON diffs to `audit_logs`.
