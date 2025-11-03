# Tinker

Save as `docs/TINKER.md`

Laravel Tinker — basic to advanced (quick reference)
=================================

Prerequisites
- Ensure tinker is installed: run the composer package if needed and clear config cache.
  Brief explanation: installs Laravel Tinker package.
```bash
composer require laravel/tinker --dev
php artisan config:clear
```

Start Tinker
- Run an interactive REPL for your app.
```bash
php artisan tinker
```

Basic commands
- Retrieve models, inspect variables, dump data.
  Brief explanation: get all users and inspect.
```php
>>> $users = App\Models\User::all();
>>> $users->count();
>>> dump($users->first());
>>> dd($users->first()); // exits after dumping
```

Create / update / delete (Eloquent)
- Create a model instance.
```php
>>> $u = App\Models\User::create(['name'=>'Test','email'=>'test@example.com','password'=>bcrypt('secret')]);
```
- Update and delete:
```php
>>> $u->update(['name'=>'New Name']);
>>> $u->delete();
```

Factories & seeding
- Create sample records with factories (Laravel 8+).
```php
>>> App\Models\User::factory()->count(5)->create();
```

Raw SQL & prepared statements
- Run raw selects and parameterized queries.
```php
>>> DB::select('SELECT * FROM users WHERE id = ?', [1]);
>>> DB::statement('UPDATE users SET name = ? WHERE id = ?', ['x', 1]);
```

Check DB connection (inside Tinker)
- Quick PDO test (recommended to wrap in try/catch).
  Brief explanation: tries to get the underlying PDO; failure throws an exception.
```php
>>> try { DB::connection()->getPdo(); echo 'Connected: ' . DB::connection()->getDatabaseName(); } catch (\Exception $e) { echo 'Not connected: '.$e->getMessage(); }
```
- Simple version query (works for many drivers).
  Brief explanation: asks the DB server for its version.
```php
>>> DB::select('SELECT version()'); // MySQL / PostgreSQL
```
- Driver-specific version queries:
  Brief explanation: use the driver-specific SQL where needed.
```sql
-- MySQL / MariaDB / Postgres
SELECT version();

-- SQLite
SELECT sqlite_version();

-- Oracle (may require privileges)
SELECT * FROM v$version;
```

Check DB connection (without interactive Tinker)
- One-liner executed via Artisan (no interactive session).
```bash
php artisan tinker --execute="try{DB::connection()->getPdo(); echo 'ok';}catch(\Exception \$e){echo 'err:'.\$e->getMessage();}"
```
- Using Artisan commands that touch DB (will fail if not connected).
```bash
php artisan migrate:status
php artisan migrate --pretend
```

Debugging queries
- Enable query log and inspect.
  Brief explanation: records queries executed after enabling.
```php
>>> DB::enableQueryLog();
// run some queries...
>>> DB::getQueryLog();
```
- Live listener to dump queries as they run.
```php
>>> DB::listen(function($query){ dump($query->sql, $query->bindings, $query->time); });
```

Transactions
- Run and test transactional logic safely in Tinker.
```php
>>> DB::transaction(function(){ /* create/update models */ });
>>> DB::beginTransaction();
>>> DB::rollBack();
```

Inspecting relationships & eager loading
- Load relations to debug lazy/eager loading.
```php
>>> $user = App\Models\User::with('posts.comments')->find(1);
>>> $user->load('roles');
```

Using service container / resolving classes
- Resolve repositories, DB managers, etc.
```php
>>> $repo = app(App\Repositories\UserRepository::class);
>>> $cache = app('cache');
```

Advanced: custom Tinker commands & helpers
- Register custom tinker commands or helpers in a service provider using `\Psy\Shell::addCommand()` or by publishing tinker config.
  Brief explanation: add shortcuts for repetitive debug actions (refer to PsySH docs for details).

Tips & safety
- Do not run destructive commands on production via Tinker.
- Use factories, transactions, and temporary data for experiments.
- If environment config seems wrong, run `php artisan config:clear` and check `env('DB_CONNECTION')`.
- If classes are not autoloading, run `composer dump-autoload` and then re-open Tinker.

Common one-liners summary
- Check connection:
```bash
php artisan tinker --execute="try{DB::connection()->getPdo(); echo 'OK';}catch(Exception \$e){echo 'ERR:'.\$e->getMessage();}"
```
- Get DB server version (MySQL/Postgres):
```bash
php artisan tinker --execute="print_r(DB::select('SELECT version()'));"
```

Security & final note
- Tinker runs code with full app privileges. Use it only on local/staging and never expose it to untrusted users.

End of document.
