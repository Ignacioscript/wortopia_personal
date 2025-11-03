# Redirect helper method

Excellent — these are **really good Laravel questions**, and they show you’re digging into how Laravel’s redirect system *actually works* (especially `redirect()->intended()` vs `redirect()->route()` or `redirect()->to()`).

Let’s unpack everything slowly, **piece by piece**, so it all clicks clearly.

---

## 🧩 1. `redirect()` Helper

### ➤ When you write:

```php
redirect();
```

That’s Laravel’s **global helper** that returns an instance of
`Illuminate\Routing\Redirector`.

You can chain methods on it — for example:

```php
return redirect()->route('home');
return redirect()->to('/dashboard');
return redirect()->intended();
```

If you **don’t** pass anything to `redirect()`, it doesn’t immediately redirect anywhere —
it just gives you a `Redirector` instance to keep chaining.

So:

```php
redirect();  // returns a Redirector, no redirect yet
redirect('/home');  // redirects to /home
```

---

## 🧭 2. `redirect()->intended()`

### Purpose:

This is special. It’s used **after authentication** to send users back to the page
they originally *intended* to visit before they got redirected to the login page.

---

### 🔁 How “intended” works

1. Suppose a user who isn’t logged in tries to access `/dashboard`.
2. The `auth` middleware stops them and **stores that URL** (`/dashboard`) in the session as:

   ```php
   session(['url.intended' => '/dashboard']);
   ```
3. The user gets redirected to `/login`.
4. After login, in your controller:

   ```php
   return redirect()->intended(route('home'));
   ```

   Laravel checks:

    * Is there a saved `url.intended` in the session?

        * ✅ Yes → redirect there (e.g. `/dashboard`)
        * ❌ No → redirect to the default you pass (`route('home')`)

---

### ✅ Example

```php
return redirect()->intended(route('home'));
```

* If the user was intercepted trying to go to `/profile`, they’ll go there.
* If they just logged in directly (no intended URL saved), they’ll go to `/home`.

That’s how `intended()` **uses the “default” you provide**.

---

### 💡 What if you call it empty?

```php
return redirect()->intended();
```

If you omit the argument, and there’s **no intended URL** saved,
Laravel defaults to **`/` (the site root)**.

So yes — it has a default fallback (the homepage `/`) if you pass nothing.

---

## 🏠 3. `redirect()->route('home')`

This **ignores any “intended” logic.**
It just redirects directly to the **named route** `'home'`.

For example:

```php
return redirect()->route('home');
```

is equivalent to:

```php
return redirect()->to(route('home'));
```

It’s a **direct redirect**, no session memory or middleware involvement.

---

## 🚦 4. `redirect()->to('url')`

This simply redirects to an explicit **URL string** you provide:

```php
return redirect()->to('/dashboard');
```

No named route resolution — it just uses the literal URL.

---

## 🔍 Summary Comparison

| Method                                | Description                                   | Uses “intended” session? | Needs a name/URL? | Default behavior             |
| :------------------------------------ | :-------------------------------------------- | :----------------------- | :---------------- | :--------------------------- |
| `redirect()`                          | Returns Redirector for chaining               | No                       | No                | N/A                          |
| `redirect('/path')`                   | Redirects to given path                       | No                       | URL               | Goes to `/path`              |
| `redirect()->to('/path')`             | Same as above (explicit)                      | No                       | URL               | Goes to `/path`              |
| `redirect()->route('home')`           | Redirects to named route                      | No                       | Route name        | Resolves to that route’s URL |
| `redirect()->intended(route('home'))` | Redirects to saved “intended” URL or fallback | ✅ Yes                    | Optional fallback | Uses saved URL or fallback   |
| `redirect()->intended()`              | Same but fallback defaults to `/`             | ✅ Yes                    | Optional          | Fallback = `/`               |

---

## ⚙️ 5. How to “set” the default for `intended()`

You don’t configure this in a config file — you just **pass it** as an argument:

```php
redirect()->intended(route('home')); // default = home route
redirect()->intended('/dashboard');  // default = /dashboard
redirect()->intended();              // default = /
```

Laravel checks for the `url.intended` session key internally.
If not present, it uses whatever you pass — or `/` if you didn’t pass anything.

---

## 🧠 Think of it like this metaphor

> **`redirect()->intended()`** = “Go where the user originally wanted — if I don’t know, go here instead.”
> **`redirect()->route()`** = “Forget what they wanted — I’ll decide exactly where they go.”
> **`redirect()->to()`** = “Go straight to this URL — no fancy logic.”

---

## ✅ Quick Study Note

```
redirect()             → Helper returning Redirector (for chaining)
redirect('/home')      → Redirects directly to URL '/home'
redirect()->route('r') → Redirects to named route 'r'
redirect()->to('/url') → Redirects to literal URL '/url'
redirect()->intended('fallback')
                       → Redirects to stored intended URL or fallback (or '/' if omitted)
```

---

Would you like me to show a **real flow example** (middleware + login controller + routes) showing how `url.intended` gets set and then used? It makes the concept of “intended redirect” super clear.
