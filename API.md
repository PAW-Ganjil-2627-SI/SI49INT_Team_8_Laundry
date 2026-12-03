# Don N Done REST API

Base URL (local): `http://127.0.0.1:8000/api`
Always send `Accept: application/json`. Bodies are JSON (`Content-Type: application/json`).

## 1. Get a token
`POST /api/login`
```json
{ "email": "admin@dondone.test", "password": "password" }
```
Response: `{ "token": "...", "token_type": "Bearer", "user": { ... } }`
Inactive accounts get 403, wrong credentials get 401.

Send the token on every other request: `Authorization: Bearer <token>`

## 2. Endpoints

| Method | URL | admin | staff |
|---|---|---|---|
| GET | /me | yes | yes |
| POST | /logout | yes | yes |
| GET | /machines, /machines/{id} | yes | yes |
| PUT | /machines/{id} | all fields | `status` only |
| POST, DELETE | /machines | yes | 403 |
| GET | /services, /services/{id} | yes | yes |
| POST, PUT, DELETE | /services | yes | 403 |
| GET | /materials, /materials/{id} | yes | yes |
| PUT | /materials/{id} (`stock`, `status`) | yes | yes |
| POST, DELETE | /materials | yes | 403 |
| GET | /customers, /customers/{id} | yes | yes |
| POST, PUT | /customers | yes | yes |
| DELETE | /customers/{id} | yes | 403 |

Status codes: 200 OK, 201 Created, 204 No Content (delete), 401 no/invalid token,
403 role not allowed or account inactive, 404 not found, 422 validation error.

## 3. Example (curl)
```
curl -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"admin@dondone.test\",\"password\":\"password\"}"

curl http://127.0.0.1:8000/api/machines -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN"
```

## 4. Request bodies
- machines: `machinetype` (Washer|Dryer), `brand`, `capacity` (int), `status` (0|1)
- services: `package_type`, `price`, `time_estimate` (serial number is generated)
- materials: `brand`, `category` (Fragrance|Detergent|Softener), `supplier`, `unit`, `stock`, `status` (Still Available|Need Order)
- customers: `nama`, `telepon`, `alamat` (optional), `catatan` (optional)
