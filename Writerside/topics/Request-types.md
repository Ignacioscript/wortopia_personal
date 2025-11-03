# Request-types

Brief explanation: A concise Laravel `Request` reference covering request types, common retrieval methods, a focused section on `request->query()` with examples, and the most-used helper methods (`all`, `only`, `has`, etc.) with short code samples you can paste into `routes/web.php` or controllers.


# Laravel Request Quick Reference

## Request types & where it comes from
- The primary request object is `Illuminate\Http\Request`.
- In route closures and controllers you typically type-hint it:
  - `use Illuminate\Http\Request;`
  - `function (Request $request) { ... }`

## Getting data from the request
- Query string (URL) parameters: `->query()`
- Body / input (POST, JSON, form): `->input()`
- All input (query + body): `->all()`
- Subset helpers: `->only([...])`, `->except([...])`
- Existence checks: `->has('key')`, `->filled('key')`, `->missing('key')`

### `request->query` (focused)
- `request()->query()` — returns all query-string parameters as an array.
- `request()->query('page')` — returns the `page` query value or `null`.
- `request()->query('page', 1)` — returns `page` or default `1`.
- `request()->query(['a', 'b'])` — returns only the requested query keys.

Example (route):
```php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/search', function (Request $request) {
    // ?q=laravel&page=2
    $allQuery = $request->query();              // ['q' => 'laravel', 'page' => '2']
    $page = $request->query('page', 1);         // '2'
    $q = $request->query('q');                  // 'laravel'
    $subset = $request->query(['q']);           // ['q' => 'laravel']

    return compact('allQuery', 'page', 'q', 'subset');
});
```

## `all`, `only`, `except`, `has` examples
```php
Route::post('/users', function (Request $request) {
    $all = $request->all();                      // all input (query + post/json)
    $only = $request->only(['name', 'email']);   // ['name' => ..., 'email' => ...]
    $except = $request->except(['password']);    // all except password
    $hasName = $request->has('name');            // true if present (non-null)
    $isFilled = $request->filled('name');        // true if present and not empty string

    return compact('all', 'only', 'except', 'hasName', 'isFilled');
});
```

## Most used `Request` methods (short)
- `->all()` — all input data.
- `->input('key', $default = null)` — body or query input.
- `->query('key', $default = null)` — query string only.
- `->only([...])` / `->except([...])` — subset helpers.
- `->has('key')` / `->filled('key')` / `->missing('key')` — existence checks.
- `->method()` / `->isMethod('post')` — HTTP method.
- `->path()` / `->url()` / `->fullUrl()` — path and URL helpers.
- `->ip()` — client IP.
- `->header('X-Header')` — get header(s).
- `->bearerToken()` — Authorization Bearer token.
- `->ajax()` / `->wantsJson()` / `->expectsJson()` — AJAX / JSON preferences.
- `->route('param')` — get route parameter value.
- `->user()` — current authenticated user (if using auth).
- `->validate([...])` — quick validation shortcut in controllers / routes.
- `->merge([...])` / `->replace([...])` — modify request input programmatically.
- `->cookie('name')` — cookie value.
- `->session()` — session store instance.

## Best practices
- Use `->query()` when you only want URL query parameters (pagination, filters).
- Use `->input()` / `->all()` for body data (forms, JSON).
- Prefer `->only()` before mass-creating models to whitelist allowed fields.
- Use `->has()` vs `->filled()` depending on whether empty strings are acceptable.
- Validate inputs with `->validate()` or dedicated Form Request classes instead of manual checks.

## Quick reference examples
```php
// Defaulting query parameter
$page = request()->query('page', 1);

// Checking existence
if (request()->has('token')) { ... }

// Getting subset
$data = request()->only(['title', 'body']);

// Validate inline
$data = request()->validate([
    'title' => 'required|string|max:255',
    'body' => 'nullable|string'
]);
```
