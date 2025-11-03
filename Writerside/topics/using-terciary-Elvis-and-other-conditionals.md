# Using terciary, Elvis and other conditionals

Summary
- `cond ? a : b` — full ternary: returns `a` if `cond` is truthy, otherwise `b`.
- `expr ?: b` — Elvis (short) operator: returns `expr` if truthy, otherwise `b`.
- `expr ?? b` — null coalescing: returns `expr` if it exists and is not `null`, otherwise `b`.
- In Blade you can use any of the above inside `{{ ... }}`. `{{ $variable ? 'x' }}` is invalid (missing `: expr`).

PHP examples — brief explanation: full ternary, Elvis, null coalescing and invalid use.
```php
<?php
// full ternary: condition evaluated, one of both branches returned
$cond = true;
echo $cond ? 'option 1' : 'option 2'; // prints "option 1"

// Elvis operator: returns left if truthy, otherwise right
$value = '';
echo $value ?: 'default'; // prints "default" because empty string is falsy

// Null coalescing: returns left if set and not null, otherwise right
$maybeNull = null;
echo $maybeNull ?? 'fallback'; // prints "fallback"

// chaining ?? (common for request data)
$username = $_GET['user'] ?? $_POST['user'] ?? 'guest';

// invalid: missing : part — causes parse error
// echo $cond ? 'option 1'; // parse error
```

Blade examples — brief explanation: use the same PHP operators inside Blade echoes or use directives for clarity.
```php
{{-- full ternary --}}
{{ $isAdmin ? 'Admin' : 'User' }}

{{-- Elvis: show value or fallback --}}
{{ $title ?: 'Default title' }}

{{-- null coalescing: only falls back when null / not set --}}
{{ $title ?? 'Default title' }}

{{-- safe conditional rendering (no parse error) --}}
@if($variable)
    {{ 'option 1' }}
@endif

{{-- avoid this: {{ $variable ? 'option 1' }} — invalid in PHP/Blade --}}
```

Notes
- Use `?:` when you want to treat falsy values (empty string, 0, false) as needing the fallback.
- Use `??` when you only want to fall back if the variable is `null` or not set.
- Blade `{{ }}` auto-escapes output; use `{!! !!}` only for trusted HTML.
