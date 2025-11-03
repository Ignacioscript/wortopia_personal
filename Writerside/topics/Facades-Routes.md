# Facades Routes

Overview
A compact, study-ready reference for Laravel routing (Route class and common approaches). Focuses on `routes/web.php` usage, route declaration styles, URL generation, parameters, grouping, model binding, resource routes, middleware, caching, and best practices.

1) Basic route types
   Examples of common declarations: HTTP verb routes, `any`, and `match`. Closures vs controller actions.

Brief explanation: defines routes for different HTTP verbs and shows `any` and `match`.
```php
php
// GET route returning a view or string
Route::get('/', function () {
    return view('welcome');
});

// POST route
Route::post('/submit', [SubmitController::class, 'store']);

// Route responding to any HTTP verb
Route::any('/webhook', function () {
    return 'Received';
});

// Route matching specific verbs
Route::match(['get', 'post'], '/search', [SearchController::class, 'handle']);
```

2) Named routes and URL generation
   Use `->name()` to name a route and `route('name')` or `url()`/`action()` to generate URLs.

Brief explanation: naming and generating a link.
```php
php
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

// Generate URL in code or views:
$url = route('jobs.index');            // absolute URL
$path = url('/jobs');                  // absolute URL via path
$actionUrl = action([JobController::class, 'index']);
```

3) Route parameters, optional params, and constraints
   Parameters are declared with `{param}`. Use `?` for optional and `where` or helper methods for constraints.

Brief explanation: required, optional parameter and regex/typed constraints.
```php
php
// Required parameter
Route::get('/posts/{id}', [PostController::class, 'show'])->where('id', '[0-9]+');

// Optional parameter
Route::get('/users/{name?}', function ($name = 'Guest') {
    return $name;
});

// Using typed constraints (Laravel helper)
Route::get('/items/{uuid}', [ItemController::class, 'show'])->whereUuid('uuid');
```

4) Route groups: prefix, middleware, name prefix
   Group routes to apply shared middleware, prefixes, and name prefixes.

Brief explanation: group admin routes with prefix, middleware, and name prefix.
```php
php
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', Admin\UserController::class); // routes: admin.users.index, etc.
});
```

5) Resource and API resource routes
   Resource routes map many routes to a controller with conventional methods.

Brief explanation: creates RESTful routes for posts.
```php
php
// full CRUD routes
Route::resource('posts', PostController::class);

// API-only (no create/edit web routes)
Route::apiResource('comments', CommentController::class);
```

6) Route model binding
   Implicit: type-hint a model in route callback/controller. Explicit: bind parameter to a resolver.

Brief explanation: implicit binding loads User by {user} id/slug; explicit binding example.
```php
php
// Implicit binding (User model resolved automatically)
Route::get('/users/{user}', function (App\Models\User $user) {
    return $user;
});

// Explicit binding (in RouteServiceProvider::boot())
Route::model('user', App\Models\User::class);
// or custom resolver
Route::bind('post', function ($value) {
    return App\Models\Post::where('slug', $value)->firstOrFail();
});
```

7) Responses from routes
   Return view, array (auto JSON), redirect, or use `response()` helper.

Brief explanation: common response types.
```php
php
Route::get('/profile', function () {
    return view('profile', ['user' => auth()->user()]);
});

Route::get('/api/users', function () {
    return ['name' => 'Alan Harper', 'email' => 'alan@mail.com']; // auto JSON
});

Route::get('/go', function () {
    return redirect()->route('jobs.index');
});
```

8) CSRF & form method spoofing
   Non-GET HTTP requests from forms require CSRF token. Use method spoofing for PUT/PATCH/DELETE.

Brief explanation: include token and spoofed method in HTML forms.
```php
php
// Blade form example
<form method="POST" action="{{ route('posts.update', $post) }}">
    @csrf
    @method('PUT')   <!-- method spoofing -->
    <!-- inputs -->
</form>
```

9) Route caching & performance
   Use `php artisan route:cache` in production to speed routing. Closures are not cacheable — avoid closures for production routes.

Brief explanation: command to cache routes and a caution.
```bash
bash
php artisan route:cache   # caches routes
php artisan route:clear   # clears cache
# Note: routes using Closures will break route:cache
```

10) Useful Artisan commands
- `php artisan route:list` — list all routes with names, middleware, methods, URIs.
- `php artisan route:cache` / `route:clear` — cache/clear routes.

11) Best practices
1. Prefer controller actions over closures for production (makes `route:cache` usable).
2. Name routes consistently (`resource.action` style).
3. Group routes for shared middleware/prefixes.
4. Use route model binding to simplify controllers.
5. Use route constraints to validate parameters early.
6. Keep API routes in `routes/api.php` and web routes in `routes/web.php`.
7. Avoid heavy logic inside routes; keep controllers/services thin and testable.

This provides a compact study guide to Laravel routing and the Route class. Use `routes/web.php` to experiment and `php artisan route:list` to inspect the result.

# Constraints
Added a concise documentation block about route parameter constraints, explaining global patterns in `app/Providers/AppServiceProvider.php` and the `whereAlpha` / `whereNumber` helpers with examples.

```php
## Route Parameter Constraints

This section explains how to constrain route parameters in Laravel, how to define global patterns in `app/Providers/AppServiceProvider.php`, and how to use the `whereAlpha` and `whereNumber` helpers in `routes/web.php`.

### Global constraints (Route::pattern)
- Use `Route::pattern('name', 'regex')` inside the `boot` method of `app/Providers/AppServiceProvider.php` to apply a regex constraint to every route parameter with that name across the whole application.
- Global patterns run for every route that contains a parameter with the same name, unless a route defines a more specific constraint using `where(...)` or helper methods.

Example (in `app/Providers/AppServiceProvider.php`):
```php
// Applies to every route parameter named "id"
Route::pattern('id', '[0-9]+');
```

Notes:
- Global patterns are useful for enforcing common constraints (IDs, slugs, UUIDs) without repeating them in each route.
- A route-local constraint (using `where`, `whereNumber`, or `whereAlpha`) overrides the global pattern for that parameter.

## Route-local constraints: where, whereNumber, whereAlpha
- ``` ->where('param', 'regex')``` — specify a custom regex for a single route parameter.
- ```->whereNumber('param')``` — shorthand that restricts the parameter to digits (`[0-9]+`).
- ```->whereAlpha('param')``` — shorthand that restricts the parameter to alphabetic characters (`[A-Za-z]+`).
- 
Examples (in `routes/web.php`):
```php
// Uses global constraint if set in AppServiceProvider
Route::get('/posts/{id}', function (string $id) {
    return "Post $id";
});

// Explicit numeric constraint on this route (overrides global)
Route::get('/posts/{id}', function (string $id) {
    return "Post $id";
})->whereNumber('id');

// Alphabetic-only parameter
Route::get('/tags/{slug}', function (string $slug) {
    return "Tag $slug";
})->whereAlpha('slug');

// Multiple parameter constraints
Route::get('/posts/{id}/comments/{comment}', function (string $id, string $comment) {
    return "Post $id and Comment $comment";
})->whereNumber('id')->whereAlpha('comment');
```

### Behavior and best practices
- Define global patterns for parameters that consistently follow the same shape (e.g., `id`, `uuid`, `slug`).
- Use route-local constraints when a parameter needs a different rule for a specific route.
- Keep regexes simple and readable; prefer `whereNumber`/`whereAlpha` when they match the need.
- Route order matters: more specific routes should be declared before generic ones to avoid accidental matches.

This block can be appended to existing route documentation for quick reference and examples.

