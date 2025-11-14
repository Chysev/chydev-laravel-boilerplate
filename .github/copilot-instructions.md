# Copilot Instructions - ChyDev Laravel Boilerplate

## Architecture Overview

This is a **dual-authentication API boilerplate** with separate user and admin systems using Laravel Sanctum. The project uses a **custom unique identifier pattern** (`user_id`/`admin_id`) alongside auto-incrementing primary keys.

### Key Architectural Patterns

**Dual Authentication System:**

-   Users: `/api/v1/user/*` with `auth:api` guard (UserAccount model)
-   Admins: `/api/v1/admin/*` with `auth:admin` guard (AdminAccount model)
-   Both use Sanctum tokens with 30-day expiration
-   Custom route organization in `RouteServiceProvider.php`

**API Response Pattern:**
Always use `App\Utils\Api` class for consistent responses:

```php
// Success responses
return Api::success('message', $data, 200);
// Error responses
return Api::error('error message', $errors, 403);
```

**Authentication Controllers Structure:**

-   `*AuthController`: handles login/logout/validation
-   `*AccountController`: handles registration/account management
-   Token management includes `remember_token` updates for tracking

## Development Workflow

**Local Development:**

```bash
# Start all services (server + queue + vite)
composer run dev

# Run tests with config clearing
composer run test
```

**Docker Development:**

```bash
cd deployment
docker compose up --build -d
# API available at http://localhost:8080
# Database at localhost:36457
```

**Testing API Endpoints:**
Use `api.rest` file with VS Code REST Client extension. Contains ready-to-use requests for all authentication flows.

## Database & Migrations

**Custom ID Pattern:**

-   Users table: `user_id` (string, unique) + `id` (auto-increment)
-   Admins table: `admin_id` (string, unique) + `id` (auto-increment)
-   Always use the string IDs in API responses, not the auto-increment IDs

**Migration Naming Convention:**
Migrations use date prefixes: `2025_11_14_000000_create_*_table.php`

## Project Structure

**Strict File Organization:**

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php           # Base controller
│   │   └── Auth/                    # Authentication controllers only
│   │       ├── UserAuthController.php
│   │       ├── UserAccountController.php
│   │       ├── AuthAdminController.php
│   │       └── AdminAccountController.php
│   └── Middleware/                  # Custom middleware
├── Models/
│   └── Auth/                        # Authentication models only
│       ├── UserAccount.php
│       └── AdminAccount.php
├── Providers/
│   ├── AppServiceProvider.php
│   └── RouteServiceProvider.php     # Custom route registration
└── Utils/
    └── Api.php                      # Standardized API responses

routes/
├── api.php                          # General API routes (health checks)
├── api_user.php                     # User routes (/api/v1/user/*)
└── api_admin.php                    # Admin routes (/api/v1/admin/*)

database/
├── migrations/
│   └── 2025_11_14_000000_*.php     # Date-prefixed migrations
├── factories/
│   └── UserFactory.php             # Model factories
└── seeders/
    └── DatabaseSeeder.php          # Database seeders

deployment/
├── docker-compose.yml              # Docker services configuration
├── Dockerfile                      # Production container setup
└── deploy.sh                       # Deployment scripts

tests/
├── Feature/                        # Integration tests
└── Unit/                          # Unit tests

.github/
└── copilot-instructions.md         # AI agent guidelines
```

## Coding Principles & Patterns

**Controller Design Pattern:**

-   Always return `JsonResponse` type hints for API methods
-   Use strict validation with comprehensive rules
-   Implement database transactions for data integrity
-   Follow consistent error handling with try-catch blocks
-   Use specific guard authentication (`Auth::guard('api')` vs `Auth::guard('admin')`)

**Error Handling & Logging:**

```php
try {
    DB::beginTransaction();
    // Database operations
    DB::commit();
    return Api::success('Success message');
} catch (Throwable $ex) {
    DB::rollBack();
    Log::critical($ex);
    return Api::error('User-friendly error message');
}
```

**ID Generation Pattern:**

-   Users: `'user_id' => 'u' . uniqId()`
-   Admins: `'admin_id' => 'a' . uniqid()`
-   Always use prefixed unique IDs for external references

**Validation Standards:**

```php
// Comprehensive validation with specific rules
$validate = Validator::make($request->all(), [
    'email' => 'required|email:rfc,dns|max:255|unique:users,email',
    'name' => 'required|string|max:20',
    'password' => 'required|string|min:8',
]);

// Custom field names for better error messages
$validation = Validator::make($request->all(), [
    'email' => 'required',
    'password' => 'required',
], [], [
    'email' => 'email',     // Custom field name
    'password' => 'password', // Custom field name
]);
```

**Authentication Token Management:**

```php
// 30-day token expiration
$token = $user->createToken($user->email, ['*'], now()->addDays(30))->plainTextToken;

// Always update remember_token for tracking
$user->update(['remember_token' => Str::random(60)]);

// Proper logout with token cleanup
$user->tokens()->delete();
$user->update(['remember_token' => null]);
```

**Response Data Structure:**

```php
// Consistent field naming with underscores
return Api::success('Success', [
    'id_' => $user->id,
    'user_id' => $user->user_id,  // Custom string ID
    'n_' => $user->name,           // Abbreviated field names
    'e_' => $user->email,
    'access_token' => $token,
    'token_type' => 'Bearer ',
]);
```

## Project-Specific Conventions

**Model Structure:**

-   Auth models in `App\Models\Auth\` namespace
-   Use `HasApiTokens`, `HasFactory`, `Notifiable` traits
-   Hide `password` and `remember_token` in responses
-   Set custom `$table` property to match migration names

**Route Organization:**

-   `routes/api.php`: General API routes (health checks)
-   `routes/api_user.php`: User-specific routes with `/api/v1/user` prefix
-   `routes/api_admin.php`: Admin-specific routes with `/api/v1/admin` prefix

**Database Operations:**

-   Always use transactions for multi-step operations
-   Check for existing records before creation
-   Use array format for model creation data
-   Log critical errors but return user-friendly messages

## Deployment

**CI/CD Setup:**

-   GitHub Actions workflow in `deploy-scripts-samples/deploy.yml`
-   Automated Docker deployment with health checks
-   Uses SSH deployment to production servers
-   Includes Laravel optimization commands (config:cache, route:cache)

**Docker Configuration:**

-   PHP 8.3 with Apache
-   MariaDB 11.3 backend
-   Custom network: `dev_network`
-   Optimized for production with caching enabled

## Security Notes

-   Sanctum tokens expire in 30 days
-   Password hashing uses Laravel's default (bcrypt)
-   CORS and API middleware configured
-   Remember tokens used for session tracking
-   Separate authentication guards prevent cross-contamination

## Testing

Basic test structure in place with `ExampleTest`. When adding tests, follow Laravel's testing patterns and use the `Api` utility class for consistent response assertions.
