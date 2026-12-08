# CargoTrace

CargoTrace is a web-based shipment tracking and logistics management system built with Laravel. It helps administrators, logistics operators, and customers monitor shipment information, tracking progress, estimated arrival times, and shipment exceptions.

## Features

- User authentication and role-based access control.
- Dashboard with shipment statistics and monitoring.
- Shipment creation, listing, searching, filtering, and details.
- Shipment tracking with sequential status validation.
- Shipment origin, tracking, and destination map visualization.
- Estimated Time of Arrival (ETA) management.
- Configurable delay rules.
- Shipment exception reporting and resolution.
- REST API protected with Laravel Sanctum.
- Automated feature and unit tests.

## Technology Stack

- PHP 8.2+
- Laravel 12
- MySQL
- Blade Templates
- Eloquent ORM
- Laravel Sanctum
- Leaflet and OpenStreetMap
- PHPUnit

## User Roles

| Role | Access |
|---|---|
| Admin | Manage shipments, tracking, ETA, delay rules, and exceptions |
| Logistics Operator | Manage operational shipment activities |
| Customer | Access shipment information according to assigned permissions |

## Requirements

- PHP 8.2 or newer
- Composer
- MySQL
- Node.js and npm (if frontend assets need to be compiled)
- Git

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/vutrirahayu23102006-create/CargoTrace.git
cd CargoTrace
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Update the database configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace_db
DB_USERNAME=root
DB_PASSWORD=
```

Use the database credentials configured on your own machine.

### 4. Create the database

Create a MySQL database named `cargotrace_db`, or update `DB_DATABASE` to use another database.

### 5. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 6. Start the application

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Live Deployment

- **Production URL:** https://vutri-ct.up.railway.app

## Demo Accounts

The following accounts are created by `CargoTraceSeeder`:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@cargotrace.test` | `vutri123` |
| Operator | `operator@cargotrace.test` | `vutri123` |
| Customer | `vutri@cargotrace.test` | `vutri123` |

Change demo credentials before using the application in any public or production environment.

## Documentation (ERD, Architecture & API)

- **System Architecture:** [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md)
- **Database & ERD:** [`docs/DATABASE.md`](docs/DATABASE.md)
- **API Documentation:** [`docs/API.md`](docs/API.md)

### Available Endpoints

| Method | Endpoint | Authentication |
|---|---|---|
| POST | `/api/login` | Not required |
| GET | `/api/user` | Bearer Token |
| GET | `/api/shipments` | Bearer Token |
| POST | `/api/logout` | Bearer Token |

The API uses Laravel Sanctum personal access tokens.

## Automated Tests

Run the test suite using:

```bash
php artisan test
```

The tests cover authentication, API access, shipment creation and validation, tracking status transitions, and delay rule permissions.

## Project Structure

```text
CargoTrace/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
│   └── API.md
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
└── README.md
```

## Security Notes

- Passwords are stored using Laravel password hashing.
- Protected web routes require authentication.
- API endpoints use Sanctum Bearer Token authentication.
- Shipment operations include role-based authorization.
- Input data is validated before processing.
- Environment secrets must remain outside version control.
- Never publish `.env` files or personal API tokens.

## Known Limitations

- The application is intended for academic demonstration and development.
- Production deployment requires server configuration, HTTPS, secure credentials, and production database settings.
- Map visualization depends on available location coordinates and external map services.

## License

This project was developed for academic purposes.
