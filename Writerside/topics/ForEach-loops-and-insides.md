# ForEach loops and insides

Here is a documentation section for your Writerside docs, covering `@forelse` with `@if`, `@break`, `@continue`, and the `$loop` variable.

---

## Blade: Looping with `@forelse`, `@break`, `@continue`, and `$loop`

### Using `@forelse`

The `@forelse` directive is used to loop over a collection. If the collection is empty, the `@empty` block is executed.

#### Example: Using `@break` inside `@forelse`

```php
@forelse($jobs as $job)
    @if($job == 'Software Engineer')
        @break
    @endif
    <li>{{ $job }}</li>
@empty
    <li>No Jobs Available</li>
@endforelse
```
- **@break**: Stops the loop when the condition is met.

#### Example: Using `@continue` inside `@forelse`

```php
@forelse($jobs as $job)
    @if($job == 'Software Engineer')
        @continue
    @endif
    <li>{{ $job }}</li>
@empty
    <li>No Jobs Available</li>
@endforelse
```
- **@continue**: Skips the current iteration when the condition is met.

### The `$loop` Variable

Inside any Blade loop (`@foreach`, `@for`, `@forelse`), the `$loop` variable provides useful information about the current iteration.

#### Example: Using `$loop->index`

```php
@forelse($jobs as $job)
    <li>{{ $loop->index }} {{ $job }}</li>
@empty
    <li>No Jobs Available</li>
@endforelse
```
- **$loop->index**: The current loop index (starts at 0).
- Other properties: `$loop->iteration`, `$loop->first`, `$loop->last`, etc.

---



The `$loop` variable in Blade is **not global**; it is automatically available inside loop directives like `@foreach`, `@for`, and `@forelse`.  
Properties such as `index`, `iteration`, `first`, and `last` are **public properties** of the `$loop` object, not methods—so you access them as `$loop->index`, not `$loop->index()`.

---

### Example: Using `$loop` Properties

```php
@foreach($jobs as $job)
    <li>
        Index: {{ $loop->index }},
        Iteration: {{ $loop->iteration }},
        First: {{ $loop->first ? 'Yes' : 'No' }},
        Last: {{ $loop->last ? 'Yes' : 'No' }},
        Depth: {{ $loop->depth }}
        {{ $job }}
    </li>
@endforeach
```

#### Common `$loop` Properties

- `$loop->index` — Current index (starts at 0)
- `$loop->iteration` — Current iteration (starts at 1)
- `$loop->remaining` — Number of iterations left
- `$loop->count` — Total number of items
- `$loop->first` — `true` if first iteration
- `$loop->last` — `true` if last iteration
- `$loop->depth` — Nesting level of the loop
- `$loop->parent` — Reference to parent loop (for nested loops)

These are **properties**, not methods, so you do not use parentheses.

# PS
The `$loop` variable in Blade is only available inside loop directives like `@foreach`, `@for`, and `@forelse`.  
It does **not** work with `@if`, `@while`, or outside of these loops.  
It is specifically for providing metadata about the current loop iteration.
