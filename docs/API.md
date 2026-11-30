# CargoTrace API Documentation

## Overview

CargoTrace provides a REST API for authentication and shipment information.

The API uses Laravel Sanctum Bearer Token authentication.

## Base URL

Local development:

http://127.0.0.1:8000/api

For production, replace this URL with the deployed application API URL.

## Authentication

Protected endpoints require a valid Sanctum Bearer Token.

Include this HTTP header:

```http
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

Do not share your API token publicly.

---

## 1. API Login

Authenticate a user and generate an API token.

| Property | Value |
|---|---|
| Method | POST |
| Endpoint | `/api/login` |
| Authentication | Not required |

### Request Body

```json
{
    "email": "admin@cargotrace.test",
    "password": "your-password",
    "device_name": "CargoTrace Client"
}
```

`device_name` is optional.

### Successful Response

HTTP Status: `200 OK`

```json
{
    "message": "Login API berhasil.",
    "token": "YOUR_API_TOKEN",
    "token_type": "Bearer",
    "user": {
        "id": 1,
        "name": "CargoTrace Admin",
        "email": "admin@cargotrace.test",
        "role": "admin"
    }
}
```

### Failed Login

HTTP Status: `401 Unauthorized`

```json
{
    "message": "Email atau password salah."
}
```

---

## 2. Get Authenticated User

Retrieve information about the authenticated user.

| Property | Value |
|---|---|
| Method | GET |
| Endpoint | `/api/user` |
| Authentication | Required |

### Successful Response

HTTP Status: `200 OK`

```json
{
    "user": {
        "id": 1,
        "name": "CargoTrace Admin",
        "email": "admin@cargotrace.test",
        "role": "admin"
    }
}
```

---

## 3. Get Shipments

Retrieve shipment records in JSON format.

| Property | Value |
|---|---|
| Method | GET |
| Endpoint | `/api/shipments` |
| Authentication | Required |

### Optional Query Parameters

| Parameter | Description |
|---|---|
| `search` | Search by shipment number |
| `status` | Filter shipments by status |
| `page` | Select pagination page |

Example:

```http
GET /api/shipments?search=CT-2026&status=IN_TRANSIT&page=1
```

### Successful Response

HTTP Status: `200 OK`

```json
{
    "data": [],
    "pagination": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 10,
        "total": 0
    }
}
```

The shipment data includes the available shipment fields and related customer, carrier, origin, and destination information.

### Access Control

- Admin and logistics operators can retrieve shipment records.
- Customers can only retrieve shipments assigned to their own account.

---

## 4. API Logout

Revoke the current API access token.

| Property | Value |
|---|---|
| Method | POST |
| Endpoint | `/api/logout` |
| Authentication | Required |

### Successful Response

HTTP Status: `200 OK`

```json
{
    "message": "Token API berhasil dicabut."
}
```

After logout, the revoked token can no longer be used.

---

## Error Responses

| HTTP Status | Description |
|---|---|
| 401 Unauthorized | Missing, invalid, or revoked token, or incorrect login credentials |
| 422 Unprocessable Entity | Request validation failed |
| 403 Forbidden | Authenticated user does not have permission |
| 500 Internal Server Error | Unexpected server error |

Validation errors may include details about the fields that failed validation.

## Security Notes

- Use HTTPS in production.
- Keep API tokens private.
- Do not commit `.env` files or credentials.
- Protected endpoints require Sanctum authentication.
- Customer shipment access is restricted to the authenticated customer.
- Validate request data before processing.

## Related Documentation

See the root `README.md` file for installation instructions, application features, and testing information.
