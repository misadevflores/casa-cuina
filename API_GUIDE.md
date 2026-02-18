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

## 4. Events API

### Routes
- **GET** `/api/events` - List all events
- **POST** `/api/events` - Create a new event

### Example JSON Responses

#### GET /api/events (Index)
```json
[
  {
    "id": 1,
    "name": "Nombre del Evento",
    "phone": "1234567890",
    "amount": 10,
    "event": "Tipo de Evento",
    "date": "2023-12-31",
    "check_list": "Lista de verificación",
    "amount_guests": 20,
    "start_time": "10:00:00",
    "end_time": "12:00:00",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
]
```

#### POST /api/events (Store)
Request Body:
```json
{
 {
    "name": "Nombre cliente",
  "phone": "1234567890",
  "amount": 10,
  "event": "15 años",
  "date": "2023-12-31",
  "check_list": 
  {
    "decoracion": 1,
    "luces inteligentes": 4,
    "humo artificial": 1,
    "sistema de sonido": 1
  },
  "amount_guests": 20,
  "start_time": "10:00:00",
  "end_time": "12:00:00"

  }
}
```

Response:
```json
{
  "message": "Evento creado con éxito",
  "data": {
    "id": 1,
    "name": "Nombre del Evento",
    "phone": "1234567890",
    "amount": 10,
    "event": "Tipo de Evento",
    "date": "2023-12-31",
    "check_list": "Lista de verificación",
    "amount_guests": 20,
    "start_time": "10:00:00",
    "end_time": "12:00:00",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

## 5. Brunch API

### Routes
- **GET** `/api/brunches` - List all brunches
- **POST** `/api/brunches` - Create a new brunch

### Example JSON Responses

#### GET /api/brunches (Index)
```json
[
  {
    "id": 1,
    "name": "Nombre del Brunch",
    "phone": "1234567890",
    "amount": 5,
    "type": "Tipo de Brunch",
    "date_branch": "2023-12-31",
    "time_branch": "12:00:00",
    "price": 50.00,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
]
```
vvv
#### POST /api/brunches (Store)
Request Body:
```json
{
    "id": 1,
    "name": "Maria Hurtado Garcia",
    "phone": "59162153126",
    "amount": 7,
    "service_type": "Brunch Sabatino",
    "date_branch": "2026-02-21",
    "start_time": "12:00:00",
    "end_time": "16:00:00",
    "price": "875.00",
    "note": "Cliente frecuente, prefiere mesa cerca de la ventana",
    "Whatsapp_text":"",
    "created_at": "2026-02-18T18:11:55.000000Z",
    "updated_at": "2026-02-18T18:11:56.000000Z"
  }
```

Response:
```json
{
  "message": "Brunch creado con éxito",
  "data": {
    "id": 1,
    "name": "Nombre del Brunch",
    "phone": "1234567890",
    "amount": 5,
    "type": "Tipo de Brunch",
    "date_branch": "2023-12-31",
    "time_branch": "12:00:00",
    "price": 50.00,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

## 6. Booking API

### Routes
- **POST** `/api/bookings` - Create a new booking

### Example JSON Responses

#### POST /api/bookings (Store)
Request Body:
```json
{
  "codigo": "ABC12",
  "guest_count": 4,
  "booking_date": "2023-12-31",
  "booking_time": "19:00",
  "customer_name": "John Doe",
  "phone_number": "1234567890",
  "notes": "Special occasion"
}
```

Response:
```json
{
  "message": "Reserva creada con éxito",
  "data": {
    "id": 1,
    "codigo": "ABC12",
    "guest_count": 4,
    "booking_date": "2023-12-31",
    "booking_time": "19:00",
    "customer_name": "John Doe",
    "phone_number": "1234567890",
    "notes": "Special occasion",
    "status": null,
    "in_person": null,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

## 7. Settings API

### Routes
- **GET** `/api/settings` - List all settings
- **GET** `/api/settings/{id}` - Get a specific setting by ID
- **POST** `/api/settings` - Create a new setting

### Example JSON Responses

#### GET /api/settings (Index)
```json
[
  {
    "id": 1,
    "name": "Casa Cuina",
    "phone": "+1234567890",
    "start_time": "09:00:00",
    "end_time": "18:00:00",
    "whatsapp_notify": true,
    "logo": "logo.png",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
]
```

#### GET /api/settings/{id} (Show)
```json
{
  "id": 1,
  "name": "Casa Cuina",
  "phone": "+1234567890",
  "start_time": "09:00:00",
  "end_time": "18:00:00",
  "whatsapp_notify": true,
  "logo": "logo.png",
  "created_at": "2023-01-01T00:00:00.000000Z",
  "updated_at": "2023-01-01T00:00:00.000000Z"
}
```

#### POST /api/settings (Store)
Request Body:
```json
{
  "name": "Casa Cuina",
  "phone": "+1234567890",
  "start_time": "09:00:00",
  "end_time": "18:00:00",
  "whatsapp_notify": true,
  "logo": "logo.png"
}
```

Response:
```json
{
  "message": "Setting created successfully",
  "data": {
    "id": 1,
    "name": "Casa Cuina",
    "phone": "+1234567890",
    "start_time": "09:00:00",
    "end_time": "18:00:00",
    "whatsapp_notify": true,
    "logo": "logo.png",
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

## Notes
- All responses are in JSON format
- Timestamps are in ISO 8601 format
- The `cantidad` field in event_checklist_api is nullable and represents quantity
- The `price` field in event_checklist_api is nullable and represents the price as a decimal
- The `service_description` field in event_checklist_api is nullable and can contain text descriptions
- For Events and Brunch APIs, all fields except `nombre` in Brunch are nullable
- For Booking API, all fields except `notes` are required
- Validation is applied on POST requests for Events, Brunch, and Booking APIs
