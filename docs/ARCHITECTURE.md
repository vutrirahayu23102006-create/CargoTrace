# CargoTrace System Architecture

## 1. High-Level Architecture

CargoTrace follows a modular **Laravel 12 MVC + Service Layer** architecture with Role-Based Access Control (RBAC), REST API (Laravel Sanctum), interactive 3D/2D geospatial mapping, and live weather integration.

```mermaid
flowchart TB
    User["Users: Admin / Operator / Customer"] --> Web["Web Browser (Blade + Chart.js + EN/ID i18n)"]
    User --> Mobile["REST API Client (Sanctum Bearer Token)"]

    Web --> Map["3D Globe (Globe.gl / Three.js) + Hybrid 2D OpenStreetMap (Leaflet)"]
    Web --> Routes["routes/web.php (Auth & Role Middleware)"]
    Mobile --> ApiRoutes["routes/api.php (auth:sanctum)"]

    Routes --> Controllers["Controllers (Dashboard, Shipment, Tracking, Exception, Location, Carrier, User, Profile)"]
    ApiRoutes --> ApiControllers["API Controllers (Auth, Shipment, Tracking, Exception, Dashboard)"]

    Controllers --> Services["Service Layer (EtaService, WeatherService, AuditLogService)"]
    ApiControllers --> Services

    Services --> External["External APIs: Open-Meteo Weather & Nominatim Geocoding"]
    Controllers --> Models["Eloquent Models"]
    Services --> Models
    Models --> DB[("MySQL Database")]
```

## 2. Core Layers

- **Presentation Layer (`resources/views/`, `public/js/`)**:
  - Role-aware Blade layouts & dashboards (`admin`, `operator`, `customer`)
  - Interactive 3D Earth Globe (`public/js/globe3d.js`) with animated route vehicles (Ship, Plane, Truck), zoom tiers, and hybrid OpenStreetMap Leaflet street-level view
  - Client-side EN ↔ ID translator (`public/js/i18n.js`)
  - CSV/Excel & PDF report export
- **Application & Business Logic Layer (`app/Http/Controllers/`, `app/Services/`)**:
  - Sequential shipment lifecycle validation (`CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`)
  - Configurable Delay Rules (`low_max_hours`, `medium_max_hours`) & ETA evaluation (`EtaService`)
  - Exception tracking (`Customs Hold`, `Weather Delay`, `Documentation Issue`)
  - Weather forecasting (`WeatherService` via Open-Meteo) & Activity Auditing (`AuditLogService`)
- **Data Layer (`app/Models/`, `database/migrations/`, `database/seeders/`)**:
  - 11 relational tables managed via migrations and seeded idempotently by `CargoTraceSeeder`.
