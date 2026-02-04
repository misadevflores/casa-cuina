# API Guide for Event Services, Event Checklists, and Buffet Services

This guide documents the read-only APIs created for the three tables: event_services_api, event_checklist_api, and buffet_services_api.

All APIs are read-only, providing only GET endpoints for listing all records and retrieving individual records by ID.

## Base URL
All API endpoints are prefixed with `/api/`. Assuming the application is running on `http://localhost:8000`, the full URLs would be:
- `http://localhost:8000/api/event-services`
- etc.

## 1. Event Services API

### Routes
- **GET** `/api/event-services` - List all event services
- **GET** `/api/event-services/{id}` - Get a specific event service by ID

### Example JSON Responses

#### GET /api/event-services (Index)
```json
[
  {
    "id": 1,
    "type": "Catering Service",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  },
  {
    "id": 2,
    "type": "Decoration Service",
    "created_at": "2023-01-02T00:00:00.000000Z",
    "updated_at": "2023-01-02T00:00:00.000000Z"
  }
]
```

#### GET /api/event-services/{id} (Show)
```json
{
  "id": 1,
  "type": "Catering Service",
  "created_at": "2023-01-01T00:00:00.000000Z",
  "updated_at": "2023-01-01T00:00:00.000000Z"
}
```

## 2. Event Checklists API

### Routes
- **GET** `/api/event-checklists` - List all event checklists
- **GET** `/api/event-checklists/{id}` - Get a specific event checklist by ID

### Example JSON Responses

#### GET /api/event-checklists (Index)
```json
[
  {
    "id": 1,
    "name": "Wedding Checklist",
    "cantidad": 100,
    "service_description": "Complete wedding planning checklist",
    "price": 1500.00,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  },
  {
    "id": 2,
    "name": "Corporate Event Checklist",
    "cantidad": 50,
    "service_description": "Checklist for corporate events",
    "price": 800.00,
    "created_at": "2023-01-02T00:00:00.000000Z",
    "updated_at": "2023-01-02T00:00:00.000000Z"
  }
]
```

#### GET /api/event-checklists/{id} (Show)
```json
{
  "id": 1,
  "name": "Wedding Checklist",
  "cantidad": 100,
  "service_description": "Complete wedding planning checklist",
  "price": 1500.00,
  "created_at": "2023-01-01T00:00:00.000000Z",
  "updated_at": "2023-01-01T00:00:00.000000Z"
}
```

## 3. Buffet Services API

### Routes
- **GET** `/api/buffet-services` - List all buffet services
- **GET** `/api/buffet-services/{id}` - Get a specific buffet service by ID

### Example JSON Responses

#### GET /api/buffet-services (Index)
```json
[
  {
    "id": 1,
    "type": "Italian Buffet",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  },
  {
    "id": 2,
    "type": "Mexican Buffet",
    "created_at": "2023-01-02T00:00:00.000000Z",
    "updated_at": "2023-01-02T00:00:00.000000Z"
  }
]
```

#### GET /api/buffet-services/{id} (Show)
```json
{
  "id": 1,
  "type": "Italian Buffet",
  "created_at": "2023-01-01T00:00:00.000000Z",
  "updated_at": "2023-01-01T00:00:00.000000Z"
}
```

## Error Handling
If a record is not found (e.g., invalid ID), the API will return a 404 Not Found response with an error message.

## Notes
- All responses are in JSON format
- Timestamps are in ISO 8601 format
- The `cantidad` field in event_checklist_api is nullable and represents quantity
- The `price` field in event_checklist_api is nullable and represents the price as a decimal
- The `service_description` field in event_checklist_api is nullable and can contain text descriptions
