# PHP Null Coalescing Assignment Operator

## PHP Null Coalescing Assignment Operator (`??=`) - Learning Note

### What is `??=`?

- The null coalescing assignment operator (`??=`) assigns a value to a variable only if that variable is currently `null`.

### Syntax

```php
$variable ??= $value;
```
Equivalent to:
```php
if ($variable === null) {
    $variable = $value;
}
```

### Use Cases

- Setting default values for variables or properties.
- Caching results to avoid redundant computation.
- Initializing static or global variables only once.

### Example

```php
// Assigns only if $client is null
$client ??= Client::create(['name' => 'Example']);
```

### Difference from `??`

- `$client = Client::find(1) ?? Client::create();`
    - Evaluates both sides; assigns the right side if the left is `null`.
- `$client = Client::find(1); $client ??= Client::create();`
    - Only calls `Client::create()` if `$client` is `null` after the first assignment.

### Real Example in Laravel Factory

```php
'password' => static::$password ??= Hash::make('password'),
```
- Sets a static password only once for all generated users.

### Key Points

- `??=` does not handle exceptions—only checks for `null`.
- It is concise and avoids redundant assignments.
- Useful for defaulting and caching patterns.
