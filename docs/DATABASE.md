# CargoTrace Database Documentation

## 1. Overview

CargoTrace uses a relational MySQL database managed through Laravel
Eloquent ORM and database migrations.

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "owns (customer_id)"
    USERS ||--o{ SHIPMENTS : "creates (created_by)"
    USERS ||--o{ TRACKING_EVENTS : "records"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports/resolves"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "performs"
    CARRIERS ||--o{ SHIPMENTS : "carries"
    LOCATIONS ||--o{ SHIPMENTS : "origin"
    LOCATIONS ||--o{ SHIPMENTS : "destination"
    LOCATIONS ||--o{ TRACKING_EVENTS : "checkpoint"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "has_history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "has_exceptions"
    SHIPMENTS ||--o{ NOTIFICATIONS : "triggers"
```

The database stores user accounts, shipment information, carriers,
locations, shipment items, tracking events, shipment exceptions,
delay rules, notifications, and audit logs.

## 2. Main Database Tables

| Table | Description |
|---|---|
| users | Stores user accounts and roles |
| carriers | Stores logistics carrier information |
| locations | Stores shipment locations and coordinates |
| shipments | Stores the main shipment records |
| shipment_items | Stores items belonging to a shipment |
| tracking_events | Stores shipment tracking history |
| shipment_exceptions | Stores reported shipment problems |
| delay_rules | Stores configurable delay thresholds |
| notifications | Stores user notifications |
| audit_logs | Stores records of application activities |
| personal_access_tokens | Stores Laravel Sanctum API tokens |

## 3. Table Details

### users

Stores application users.

| Column | Description |
|---|---|
| id | Primary key |
| name | User name |
| email | Unique email address |
| password | Hashed password |
| role | User role: admin, operator, or customer |
| email_verified_at | Email verification timestamp |
| remember_token | Remember-me token |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### carriers

Stores logistics carrier information.

| Column | Description |
|---|---|
| id | Primary key |
| name | Carrier name |
| code | Unique carrier code, nullable |
| contact_email | Carrier contact email |
| phone | Carrier phone number |
| website | Carrier website |
| country | Carrier country |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### locations

Stores origin, destination, and tracking locations.

| Column | Description |
|---|---|
| id | Primary key |
| country | Country name |
| city | City name |
| address | Street address, nullable |
| postal_code | Postal code, nullable |
| latitude | Geographic latitude, nullable |
| longitude | Geographic longitude, nullable |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### shipments

Stores the main shipment information.

| Column | Description |
|---|---|
| id | Primary key |
| shipment_number | Unique shipment reference |
| customer_id | Foreign key to users |
| created_by | User who created the shipment |
| carrier_id | Foreign key to carriers |
| origin_location_id | Foreign key to locations |
| destination_location_id | Foreign key to locations |
| cargo_type | Type of cargo |
| total_weight_kg | Total weight in kilograms |
| total_volume_m3 | Total volume in cubic meters |
| status | Current shipment status |
| expected_departure_at | Expected departure date and time |
| expected_arrival_at | Expected arrival date and time |
| estimated_arrival_at | Updated estimated arrival |
| actual_delivered_at | Actual delivery date and time |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### shipment_items

Stores individual items belonging to a shipment.

| Column | Description |
|---|---|
| id | Primary key |
| shipment_id | Foreign key to shipments |
| item_name | Item name |
| quantity | Item quantity |
| weight_kg | Item weight in kilograms |
| description | Item description |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### tracking_events

Stores shipment tracking history.

| Column | Description |
|---|---|
| id | Primary key |
| shipment_id | Foreign key to shipments |
| location_id | Tracking location, nullable |
| created_by | User who recorded the event |
| status | Tracking status |
| event_time | Date and time of the event |
| description | Event description |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### shipment_exceptions

Stores shipment problems and their resolution details.

| Column | Description |
|---|---|
| id | Primary key |
| shipment_id | Foreign key to shipments |
| reported_by | User who reported the exception |
| resolved_by | User who resolved the exception |
| exception_type | Type of shipment exception |
| severity | Exception severity |
| status | Exception status |
| description | Exception description |
| detected_at | Detection date and time |
| resolved_at | Resolution date and time |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### delay_rules

Stores configurable shipment delay thresholds.

| Column | Description |
|---|---|
| id | Primary key |
| low_max_hours | Maximum hours for LOW delay |
| medium_max_hours | Maximum hours for MEDIUM delay |
| updated_by | User who last updated the rules |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### notifications

Stores notifications for users.

| Column | Description |
|---|---|
| id | Primary key |
| user_id | Foreign key to users |
| shipment_id | Related shipment, nullable |
| title | Notification title |
| message | Notification message |
| type | Notification type |
| read_at | Date and time notification was read |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### audit_logs

Stores application activity records.

| Column | Description |
|---|---|
| id | Primary key |
| user_id | User who performed the activity |
| action | Activity action |
| entity_type | Type of affected record |
| entity_id | ID of affected record |
| description | Activity description |
| old_values | Previous values in JSON format |
| new_values | New values in JSON format |
| ip_address | User IP address |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

## 4. Main Relationships

- One user can own many shipments through `customer_id`.
- One user can create many shipments through `created_by`.
- One carrier can be associated with many shipments.
- One location can be used as the origin or destination of many shipments.
- One shipment can contain many shipment items.
- One shipment can have many tracking events.
- One shipment can have many shipment exceptions.
- One user can receive many notifications.
- One shipment can be associated with many notifications.
- One user can update delay rules.
- One user can create many audit log records.

## 5. Referential Integrity

The database uses foreign keys to maintain relationships.

- Deleting a shipment cascades to its shipment items, tracking events, and exceptions.
- Deleting a user referenced by optional creator, reporter, resolver, or updater fields sets those references to NULL.
- Deleting a carrier or origin/destination location referenced by a shipment is restricted.
- Deleting a user who owns a shipment is restricted.
- Deleting a user cascades to their notifications.

## 6. Database Design Notes

- Primary keys use auto-incrementing IDs.
- Email addresses and shipment numbers are unique.
- Shipment status and exception status are stored as strings.
- Shipment weight and volume use decimal data types.
- Location coordinates use decimal data types.
- Timestamps are used to record creation and modification times.
- Laravel migrations define and maintain the database structure.

## 7. Related Documentation

See `README.md` for installation and application instructions.

See `docs/API.md` for REST API endpoints and authentication details.
