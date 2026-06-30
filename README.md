# Ticket Tier CRUD API

This repository is a fresh Laravel 10 application with a working Ticket Tier CRUD API slice.

## What is included

- `TicketTier` model with `sales_channels` JSON, soft deletes, publish state, and event relation
- `CreateTicketTierData` / `UpdateTicketTierData` for request validation using Spatie Data
- Action classes for create, update, delete, and publish operations
- `TicketTierResource` and `ApiResponseResource` for consistent API responses
- `spatie/laravel-query-builder` for index filtering
- `spatie/laravel-permission` for policy-backed permissions
- Sanctum-authenticated API routes and policy authorization
- Feature tests covering create, uniqueness, channel filtering, publish, and soft delete

## Setup

1. Copy the environment file:

   ```bash
   cp .env.example .env
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Generate the application key:

   ```bash
   php artisan key:generate
   ```

4. Run migrations:

   ```bash
   php artisan migrate
   ```

## Testing

Run the Ticket Tier feature tests:

```bash
php artisan test --filter TicketTierTest
```

All current Ticket Tier tests pass.

## API Endpoints

These routes are registered under `/api` and require `auth:sanctum`:

- `GET /api/ticket-tiers`
- `POST /api/ticket-tiers`
- `GET /api/ticket-tiers/{ticket_tier}`
- `PUT /api/ticket-tiers/{ticket_tier}`
- `DELETE /api/ticket-tiers/{ticket_tier}`
- `POST /api/ticket-tiers/{ticket_tier}/publish`

### Example create payload

```json
{
  "event_id": 1,
  "name": "Early Bird",
  "price": "25.00",
  "quantity": 100,
  "sales_channels": ["web", "box_office"]
}
```

### Example publish action

```bash
curl -X POST \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json" \
  https://your-app.test/api/ticket-tiers/1/publish
```

## Permissions

The `TicketTierPolicy` uses Spatie permissions with the following names:

- `ticket_tier.view_any`
- `ticket_tier.view`
- `ticket_tier.create`
- `ticket_tier.update`
- `ticket_tier.delete`
- `ticket_tier.publish`

## Assumptions

- Sanctum is used for API authentication
- The `web` guard is configured for Spatie permissions
- `Event` records exist before creating ticket tiers
- `sales_channels` can be `null` for all-channel availability

## Notes

- The controller uses `alwaysValidate()` from Spatie Data to validate payloads.
- Index filtering supports `filter[channel]=web` for channel availability.
- Soft deleted ticket tiers are excluded from the index.
