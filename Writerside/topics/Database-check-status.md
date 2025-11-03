# Database-check status

Here is a concise documentation in Markdown format for checking database connectivity in a Laravel project using simple commands, including `DB::select('SELECT version()')` and previous recommendations.

````markdown
# Laravel Database Connection Checks

This guide shows how to quickly test if your database is connected to your Laravel project using simple commands for different drivers.

## 1. Using Laravel Tinker

Start Tinker:
```bash
php artisan tinker
```

### General Connection Test
```php
try {
    DB::connection()->getPdo();
    echo "Connected: driver=" . DB::getDriverName() . ", database=" . DB::connection()->getDatabaseName() . PHP_EOL;
} catch (PDOException $e) {
    echo "Not connected: " . $e->getMessage() . PHP_EOL;
}
```

### Simple Query Test (All Drivers)
```php
DB::select('SELECT 1 as ok')[0]->ok ?? null;
```

### Get Database Version
- **MySQL/PostgreSQL/SQLite/Oracle:**
```php
DB::select('SELECT version()');
```

### Check if a Table Exists
```php
Schema::hasTable('users'); // returns true/false
```

### SQLite: Check File Existence
```php
DB::connection()->getDatabaseName(); // returns file path or ":memory:"
file_exists(DB::connection()->getDatabaseName());
```

## 2. HTTP Route Health Check

Add to `routes/web.php`:
```php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/db-check', function () {
    try {
        $pdo = DB::connection()->getPdo();
        $version = DB::select('SELECT version()')[0]->version ?? null;
        return response()->json([
            'ok' => true,
            'driver' => DB::getDriverName(),
            'database' => DB::connection()->getDatabaseName(),
            'version' => $version,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'ok' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
});
```

## 3. Artisan Command

Create `app/Console/Commands/CheckDb.php`:
```php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckDb extends Command
{
    protected $signature = 'check:db';
    protected $description = 'Check database connectivity';

    public function handle()
    {
        try {
            DB::connection()->getPdo();
            $version = DB::select('SELECT version()')[0]->version ?? 'unknown';
            $this->info('Connected: driver=' . DB::getDriverName() . ', db=' . DB::connection()->getDatabaseName() . ', version=' . $version);
            return 0;
        } catch (\Exception $e) {
            $this->error('DB connection failed: ' . $e->getMessage());
            return 1;
        }
    }
}
```

## 4. Driver-Specific Notes

- **MySQL:**  
  Use `SELECT 1` or `SELECT version()`. Check `.env` for `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

- **PostgreSQL:**  
  Use `SELECT 1` or `SELECT version()`. Typical errors: `SQLSTATE[08006]`.

- **SQLite:**  
  `DB::connection()->getDatabaseName()` returns file path or `:memory:`. Ensure file exists for file-based DB.

- **Oracle:**  
  Use `SELECT 1 FROM DUAL` or `SELECT version()`. Ensure correct driver/package (e.g., `yajra/laravel-oci8`).

---

**Summary:**  
- Use Tinker for quick checks: `DB::connection()->getPdo()`, `DB::select('SELECT version()')`
- Add a route or artisan command for automated health checks.
- For SQLite, verify the database file exists if not using in-memory.

````
