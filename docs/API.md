# CargoTrace API Documentation

## Base URL

http://127.0.0.1:8000/api

## Authentication

Laravel Sanctum Bearer Token is used for protected endpoints.

Authorization: Bearer YOUR_API_TOKEN

## 1. Login

Method: POST

Endpoint: /api/login

Login with email and password to receive an API token.

## 2. Get Authenticated User

Method: GET

Endpoint: /api/user

Requires a valid Bearer Token. Returns the authenticated user information.

## 3. Get Shipments

Method: GET

Endpoint: /api/shipments

Requires a valid Bearer Token. Returns shipments in JSON format with pagination.

## 4. Logout

Method: POST

Endpoint: /api/logout

Requires a valid Bearer Token. Revokes the current API token.

## Error Responses

401 Unauthorized: The token is missing, invalid, or revoked.

422 Unprocessable Entity: The login data is invalid.

## Notes

- Login does not require a Bearer Token.
- User, shipments, and logout endpoints require a Bearer Token.
- Do not share your API token.
