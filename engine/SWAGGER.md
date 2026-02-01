# Swagger API Documentation

## Overview

The CPRAS API documentation is powered by L5-Swagger (darkaonline/l5-swagger), which provides an interactive API documentation interface using OpenAPI 3.0 specification.

## Access Documentation

Once the engine is running, access the Swagger UI at:

**URL:** `http://cpras.engine.com:8000/api/docs`

## Generating Documentation

To regenerate the API documentation after making changes to controller annotations:

```bash
# Via Docker
docker-compose exec engine php artisan l5-swagger:generate

# Or via Make command (if you're inside the container)
php artisan l5-swagger:generate
```

## Authentication in Swagger UI

The API uses Laravel Sanctum for authentication. To test authenticated endpoints in Swagger:

1. First, use the `/api/login` endpoint to get an authentication token
   - Example credentials: `admin_1@cpras.com` / `test123`
   - The response will include a token like: `3|d9fxfUyYGse6zX4bAJZsm9F0LvrsrPgZY5rL1lII1da0a102`

2. Click the "Authorize" button (lock icon) at the top right of the Swagger UI

3. **IMPORTANT**: Enter ONLY the token value (without "Bearer" prefix)
   - ✅ Correct: `3|d9fxfUyYGse6zX4bAJZsm9F0LvrsrPgZY5rL1lII1da0a102`
   - ❌ Wrong: `Bearer 3|d9fxfUyYGse6zX4bAJZsm9F0LvrsrPgZY5rL1lII1da0a102`

4. Click "Authorize" and "Close"

5. All subsequent requests will automatically include the authentication header as: `Authorization: Bearer <your-token>`

### Testing with cURL or Postman

If using cURL or Postman, you MUST include the "Bearer" prefix:

```bash
curl -H "Authorization: Bearer 3|d9fxfUyYGse6zX4bAJZsm9F0LvrsrPgZY5rL1lII1da0a102" \
     http://cpras.engine.com:8000/api/invoices
```

## Adding Documentation to Controllers

To document your API endpoints, add OpenAPI annotations to your controller methods:

```php
/**
 * @OA\Get(
 *     path="/api/your-endpoint",
 *     tags={"Your Tag"},
 *     summary="Brief description",
 *     description="Detailed description",
 *     security={{"sanctum":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Success response",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object")
 *         )
 *     )
 * )
 */
public function yourMethod(): JsonResponse
{
    // Your code
}
```

## Configuration

The Swagger configuration is located at:
- `config/l5-swagger.php`

Key settings:
- **Documentation URL:** `/api/docs`
- **API Host:** `http://cpras.engine.com:8000`
- **Scan Directory:** `app/` (all controllers and models)
- **Security:** Sanctum Bearer Token authentication

## Tags

The following tags are configured for organizing endpoints:
- **Authentication** - Login, logout, and user session endpoints
- **Vendors** - Vendor management endpoints (CRUD + search)
- **Invoices** - Invoice management endpoints (CRUD with status filtering)

Add more tags in `app/Http/Controllers/Controller.php` as needed.

## Available Endpoints

### Authentication
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user
- `GET /api/me` - Get current user

### Vendors
- `GET /api/vendors` - List all vendors (paginated, with search)
- `GET /api/vendors/search` - Quick search for dropdowns
- `POST /api/vendors` - Create new vendor (Admin only)
- `GET /api/vendors/{id}` - Get vendor by ID
- `PUT /api/vendors/{id}` - Update vendor (Admin only)
- `DELETE /api/vendors/{id}` - Delete vendor (Admin only)

### Invoices
- `GET /api/invoices` - List all invoices (paginated, with filters)
- `POST /api/invoices` - Create new invoice (Admin only)
- `GET /api/invoices/{id}` - Get invoice by ID
- `PUT /api/invoices/{id}` - Update invoice (Admin only)
- `DELETE /api/invoices/{id}` - Delete invoice (Admin only)

**Invoice Status Values**: `pending`, `paid`, `cancelled`

## Best Practices

1. Always document new endpoints with proper OpenAPI annotations
2. Include request/response examples
3. Document all possible response codes (200, 401, 404, 422, etc.)
4. Use consistent tag names across related endpoints
5. Regenerate documentation after making changes
6. Keep security annotations (`security={{"sanctum":{}}}`) on protected endpoints
