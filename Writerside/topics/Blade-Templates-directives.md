Here is a clear, concise documentation for basic Blade template directives, formatted for Writerside. Each section includes a short explanation and example.

# Blade Templates: Basic Directives

## Purpose
Quick reference for Blade syntax: variables, conditionals, loops, layouts, includes, and comments. Place Blade files in `resources/views/`.

## Variables (Escaped and Raw Output)
- `{{ $var }}` — Escaped output (safe for HTML)
- `{!! $html !!}` — Raw HTML output (use with caution)

```php
<h1>{{ $title }}</h1>
<div>{!! $htmlMessage !!}</div>
```

## Conditionals
- `@if`, `@elseif`, `@else`, `@endif` — Standard if/else
- `@isset`, `@empty` — Check if variable is set or empty

```php
@if($isActive)
    <p>Active</p>
@elseif($isPending)
    <p>Pending</p>
@else
    <p>Inactive</p>
@endif

@isset($subtitle)
    <h2>{{ $subtitle }}</h2>
@endisset

@empty($items)
    <p>No items</p>
@endempty
```

## Loops
- `@foreach`, `@for`, `@while` — Loop over data
- `@break`, `@continue` — Control loop flow

```php
@foreach($items as $index => $item)
    @if($index === 0) @continue @endif
    <li>{{ $item }}</li>
    @if($index > 10) @break @endif
@endforeach
```

## Layouts and Sections
- `@extends('layout')` — Inherit a layout
- `@section('name')`, `@yield('name')` — Define and display sections
- `@include('partial')` — Insert reusable partials

```php
{{-- resources/views/layouts/app.blade.php --}}
<html>
  <body>
    @yield('content')
    @include('partials.footer')
  </body>
</html>

{{-- Child view --}}
@extends('layouts.app')

@section('content')
  <h1>{{ $title }}</h1>
@endsection
```

## Comments
- Blade comments: `{{-- comment --}}` (not rendered in HTML)

```php
{{-- This is a Blade comment --}}
```

## Common Helpers
- `{{ $var ?? 'default' }}` — Default value if variable is missing
- `@csrf` — CSRF token for forms
- `@method('PUT')` — Spoof HTTP verbs in forms

```php
<form method="POST" action="/items/1">
    @csrf
    @method('PUT')
    <input name="name" value="{{ old('name', $item->name ?? '') }}">
</form>
```

## Quick Reference
- Echo: `{{ }}` / `{!! !!}`
- Conditionals: `@if` / `@elseif` / `@else` / `@endif`
- Loops: `@foreach` / `@for` / `@while`
- Layouts: `@extends` / `@section` / `@yield` / `@include`
- Comments: `{{-- --}}`

# ForElse
Here’s an additional section for your Writerside documentation, focusing on `@forelse` and related directives:

## The `@forelse` Directive

- Use `@forelse($items as $item)` to loop through a collection.
- If the collection is empty, the `@empty` block is rendered.
- End the block with `@endforelse`.

**Example:**

```php
<ul>
    @forelse($jobs as $job)
        <li>{{ $job }}</li>
    @empty
        <li>No Jobs Available</li>
    @endforelse
</ul>
```

**Directives you can use inside `@forelse`:**
- `@empty` — defines what to show if the collection is empty.
- `@break` and `@continue` — control loop flow.
- `@php ... @endphp` — run raw PHP if needed.
- Any other Blade or PHP code as needed.

**Summary:**  
`@forelse` is ideal for lists where you want to handle both non-empty and empty cases in one block.
