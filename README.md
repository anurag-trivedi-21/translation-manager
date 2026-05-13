# Translation Management API

A high-performance Laravel API for managing translations across multiple locales with tagging support.

## Features

- Multi-locale translation management (English, French, Spanish, German, Italian)
- Tag-based organization (mobile, desktop, web, admin, api)
- Token-based authentication using Laravel Sanctum
- High-performance caching for fast response times
- RESTful API with comprehensive endpoints
- OpenAPI/Swagger documentation
- Repository pattern for clean architecture
- Full test coverage

## Requirements

- PHP 8.3+
- Composer
- **MySQL 5.7+**
- MySQL running on localhost:3306 (default configuration)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd translation-management
```

2. Install dependencies:
```bash
composer install
```

3. Set up environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database in `.env`:
```env
# MySQL Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=translation_management
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations:
```bash
php artisan migrate
```

6. Seed the database with initial data:
```bash
# Seed with sample translations (75 translations across 5 languages)
php artisan db:seed

# Optional: seed large dataset for performance testing (100k+ records)
php artisan db:seed --class=LargeDataSeeder
```

## Database Configuration

This project uses **MySQL** as the primary database. The system is configured to run on:
- **Host**: localhost (127.0.0.1)
- **Port**: 3306
- **Database**: translation_management
- **Username**: root (default XAMPP)

### MySQL Setup

If using XAMPP, ensure MySQL is running:
```bash
# Start XAMPP MySQL service
# Or run migrations after verifying MySQL connection
php artisan migrate
```

The database includes the following tables:
- `users` - User accounts for authentication
- `locales` - Supported language locales (en, fr, es, de, it)
- `translations` - Translation key-value pairs
- `tags` - Tags for categorizing translations (mobile, desktop, web, admin, api)
- `tag_translation` - Pivot table linking translations to tags

## API Documentation

### Authentication

The API uses Bearer token authentication. First, register or login to get an access token.

#### Register
```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Login
```bash
POST /api/login
Content-Type: application/json

{
  "email": "test@example.com",
  "password": "password"
}
```

Response includes `access_token` to use in subsequent requests.

### Using the API

Include the token in the Authorization header:
```bash
Authorization: Bearer {your-token-here}
```

### Main Endpoints

#### Translations
- `GET /api/translations` - List all translations (with filtering)
- `POST /api/translations` - Create a new translation
- `GET /api/translations/{id}` - Get specific translation
- `PUT /api/translations/{id}` - Update a translation
- `DELETE /api/translations/{id}` - Delete a translation
- `GET /api/translations/export` - Export for frontend (Public, no auth required)

#### Locales
- `GET /api/locales` - List all locales
- `POST /api/locales` - Create a new locale
- `GET /api/locales/{id}` - Get specific locale
- `PUT /api/locales/{id}` - Update a locale
- `DELETE /api/locales/{id}` - Delete a locale

#### Tags
- `GET /api/tags` - List all tags
- `POST /api/tags` - Create a new tag
- `GET /api/tags/{id}` - Get specific tag
- `PUT /api/tags/{id}` - Update a tag
- `DELETE /api/tags/{id}` - Delete a tag

### Example: Create a Translation
```bash
POST /api/translations
Authorization: Bearer {token}
Content-Type: application/json

{
  "key": "auth.login",
  "value": "Login",
  "locale_id": 1,
  "tag_ids": [1, 2]
}
```

### Example: Export Translations
```bash
# Get all translations
GET /api/translations/export

# Filter by locale
GET /api/translations/export?locale=en

# Filter by tags
GET /api/translations/export?tags[]=mobile&tags[]=web
```

## OpenAPI Documentation

After starting the app (`php artisan serve`), access Swagger UI in your browser:

- `http://localhost:8000/api/documentation` (main Swagger UI)
- `http://localhost:8000/docs` (Swagger assets/docs route)
- `http://localhost:8000/` (redirects to API documentation)

You can also use `storage/api-docs/api-docs.yaml` or `storage/api-docs/api-docs.json` in external OpenAPI tools (Postman, Swagger Editor, etc.).

## Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## Performance Optimization

The system implements several performance optimizations:

1. **Database Indexing**: All foreign keys and frequently queried columns are indexed
2. **Query Optimization**: Uses eager loading to prevent N+1 queries
3. **Caching**: Export endpoint results are cached for 5 minutes
4. **Batch Operations**: Seeder uses batch inserts for efficiency
5. **Optimized SQL**: All queries are optimized to minimize database load

### Performance Metrics

Expected response times:
- CRUD operations: < 100ms
- Search/Filter operations: < 150ms
- Export endpoint: < 500ms (even with 100k+ records)

## Architecture

### Design Patterns

1. **Repository Pattern**: Separates data access logic from business logic
2. **Dependency Injection**: Controllers depend on interfaces, not concrete implementations
3. **SOLID Principles**: Code follows Single Responsibility, Open/Closed, Liskov Substitution, Interface Segregation, and Dependency Inversion principles

### Database Schema

```
locales
- id, code, name, is_active

translations
- id, key, value, locale_id

tags
- id, name, description

translation_tag (pivot)
- translation_id, tag_id
```

## Security

- PSR-12 coding standards
- Token-based authentication
- Input validation on all endpoints
- Protected routes with Sanctum middleware

## Code Quality

- Follows PSR-12 standards
- Type hints throughout
- Comprehensive PHPDoc comments
- Clean, readable code
- No external CRUD libraries

## License

MIT License

