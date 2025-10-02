# Laravel Backend (JWT ready)
Minimal Laravel-style source files to implement JWT auth and basic inventory/product API.

**Important:** This is a code skeleton. To run:
1. `composer require tymon/jwt-auth`
2. `php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"`
3. Set `JWT_SECRET` in your `.env` (e.g. `php artisan jwt:secret`)
4. Run migrations, seeders, etc.

Files included:
- app/Models/User.php
- app/Models/Product.php
- app/Http/Controllers/AuthController.php
- app/Http/Controllers/ProductController.php
- app/Http/Controllers/InventoryController.php
- routes/api.php
- database/migrations/2025_01_01_000000_create_users_table.php
- database/migrations/2025_01_01_000001_create_products_table.php
- database/migrations/2025_01_01_000002_create_inventories_table.php
- .env.example
- composer.json (minimal)
