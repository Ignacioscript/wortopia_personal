# Reponse

Documentation: Laravel responses (quick reference)

Summary: concise reference for creating HTTP responses in Laravel, common helpers and methods, headers, cookies, status codes, and short examples. At the end: explanation of the response logic used in `routes/web.php`.

1. Purpose
1. The response layer returns an HTTP response object to the client. Laravel builds on Symfony’s HTTP foundation and provides helpers to easily create different response types (HTML view, JSON, file download, redirect, stream).

2. Common response creators
1. `response()` — global helper that returns an `Illuminate\Http\Response` (or factory) instance.
1. `response()->json($data, $status = 200, $headers = [])` — JSON response with proper `Content-Type`.
1. `response()->view('view.name', $data = [], $status = 200, $headers = [])` — render a view into a response.
1. `response()->download($pathToFile, $name = null, $headers = [])` — send a file as download (adds `Content-Disposition`).
1. `response()->file($pathToFile, $headers = [])` — display file inline when supported.
1. `response()->stream($callback, $status = 200, $headers = [])` and `response()->streamDownload($callback, $name, $headers = [])` — stream large downloads.
1. `redirect()->route(...)` / `redirect()->to(...)` — create redirect responses.

3. Headers, status codes and cookies
1. `->header('Name', 'value')` — add a single header.
1. `->withHeaders([...])` — add multiple headers.
1. `->setStatusCode(int)` or pass status as second argument to creator.
1. `->cookie('name', 'value', $minutes = 0, $path = '/', $domain = null, $secure = false, $httpOnly = true)` — attach a cookie to the response.
1. You can chain: `response('body', 201)->header('X-My', '1')->cookie(...)`

4. Response objects & type hints
1. Controllers can return arrays or Eloquent models — Laravel auto-converts to JSON when appropriate.
1. You can also return `Illuminate\Http\Response` or `Symfony\Component\HttpFoundation\Response` instances for finer control.

5. Best practices
1. Use `response()->json()` for API responses to ensure consistent headers and encoding.
1. Use `response()->download()` / `streamDownload()` for large files to avoid memory issues.
1. Prefer returning view/redirect/JSON directly from controllers; use response helper only when you need headers, status or cookies.
1. Avoid embedding HTML in JSON responses; keep content types consistent.

6. Short example (explanation then code)
1. Explanation: the example shows creating a JSON response, setting a custom header, attaching a cookie, and returning a file download response.
```php
<?php
// Example: create JSON with header and cookie, and a download response
use Illuminate\Support\Facades\Response;

// JSON + header + cookie
return response()->json(['success' => true, 'user' => $user], 200)
    ->header('X-App-Version', '1.0')
    ->cookie('session_id', 'abc123', 60);

// File download
return response()->download(storage_path('exports/report.pdf'), 'report.pdf');
```

7. Explanation of the responses used in `routes/web.php` (logic and what each route returns)
1. `GET /`
    - Returns a rendered view via the `view('welcome')` helper. This produces a standard HTML response with `200` status and `text/html` content type.
1. `GET /testing`
    - Returns a raw text response created with `response('Hello ignacio', 404)`. That sends the string body and explicitly sets the HTTP status code to `404`. Useful to control both body and status.
1. `GET /test`
    - Returns a response with an HTML string body (`<h1>Hello Ignacio</h1>`), sets status `200`, and then sets the `Content-Type` header to `application/json`. This mismatches body and content type (HTML body with JSON content-type) — the logic demonstrates custom headers but should normally keep body and `Content-Type` consistent.
1. `GET /user`
    - Returns a JSON response via `response()->json(...)` and attaches a cookie named `name`. The JSON response sets `Content-Type: application/json` automatically, and the cookie is included in the `Set-Cookie` response header.
1. `GET /download`
    - Uses `response()->download(public_path('favicon.ico'))` to force the browser to download the specified file. Response sets `Content-Disposition: attachment; filename=...` and appropriate headers for file transfer.
1. `GET /read-cookie`
    - Receives an `Illuminate\Http\Request` instance, reads the cookie via `$request->cookie('name')` (this reads cookies the client sent), and returns that value inside a JSON response. This demonstrates reading cookies from the request and returning them in a response.

End of documentation.
