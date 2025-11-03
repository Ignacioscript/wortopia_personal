# Little of Alipine js

Perfect, Ignacio 🌿 — that’s a **great example** to understand how **Alpine.js** integrates with Blade and adds interactivity without needing a full JavaScript framework like React or Vue.

Let’s go step by step, explain that snippet, and then I’ll give you a **short, clear manual** of the **most used and useful Alpine.js features** (something like your personal Alpine.js cheat sheet 💪).

---

## 🧩 Your Blade + Alpine.js Code Explained

```php
@props(['type', 'message'])

@if(session()->has($type))
    <div x-data="{show: true}" 
         x-init="setTimeout(() => show = false, 5000)" 
         x-show="show"
         class="p-4 mb-4 text-sm text-white rounded {{$type == 'success' ? 'bg-green-600' : 'bg-red-600'}}">
        {{$message}}
    </div>
@endif
```

### 🔍 Breakdown

#### `@props(['type', 'message'])`

This defines **props** for a Blade component.

* You’re telling Laravel: “This component expects `type` and `message` when it’s used.”
  Example usage:

```php
<x-alert type="success" message="Saved successfully!" />
```

---

#### `@if(session()->has($type))`

This checks if the **session** contains a key like `'success'` or `'error'`.
If yes, it renders the alert box.

---

#### `x-data="{ show: true }"`

This is **Alpine’s reactive data**.
It declares a small reactive state local to that `<div>`.

Here, we start with:

```js
show = true
```

Think of `x-data` like `data()` in Vue — it defines reactive variables inside this element.

---

#### `x-init="setTimeout(() => show = false, 5000)"`

This is **Alpine’s lifecycle hook** (runs when the element is initialized).
It tells Alpine:

> “After 5 seconds (5000 ms), set `show` to false.”

That means: after 5 seconds, `show` changes → triggers Alpine reactivity → hides the element.

---

#### `x-show="show"`

This controls **visibility**.
If `show` is `true`, the element is visible.
If `show` becomes `false`, Alpine hides it (by setting `display: none`).

So effectively, this alert:
✅ Appears when the session has a message.
⏱️ Automatically disappears after 5 seconds.

---

#### `{{$type == 'success' ? 'bg-green-600' : 'bg-red-600'}}`

Classic Blade conditional.
It chooses the background color based on the alert type:

* success → green
* anything else → red

---

### 💡 Result

You get a **temporary flash message** that:

* Appears when you set a session message in Laravel (`session()->flash('success', 'Done!')`)
* Fades away after 5 seconds
* Looks dynamic — all powered by AlpineJS ✨

---

## 📘 Mini Manual: Most Useful Alpine.js Features

Here’s a **quick Alpine.js cheat sheet** for practical use in Laravel Blade:

---

### 🧠 1. `x-data`

Defines local component data (reactive variables).

```html
<div x-data="{ open: false }">
    <button @click="open = !open">Toggle</button>
    <div x-show="open">Now you see me!</div>
</div>
```

---

### ⚙️ 2. `x-init`

Runs JS when the component is initialized.

```html
<div x-data="{ count: 0 }" x-init="count = 5">
    <span x-text="count"></span>
</div>
```

---

### 👁️ 3. `x-show`

Conditionally show or hide elements (`display: none`).

```html
<div x-show="isVisible">Hello!</div>
```

Optionally, use transitions:

```html
<div x-show="open" x-transition>Animated!</div>
```

---

### 🔄 4. `x-text` and `x-html`

Render dynamic text or HTML.

```html
<span x-text="username"></span>
<div x-html="htmlContent"></div>
```

---

### 🧩 5. `@click`, `@input`, `@change`, etc.

Event listeners (just like Vue or React).

```html
<button @click="count++">Increase</button>
<input @input="name = $event.target.value">
```

---

### 🕒 6. `x-bind` or shorthand `:`

Bind attributes dynamically.

```html
<img :src="imageUrl" :alt="description">
<button :class="isActive ? 'bg-blue-500' : 'bg-gray-500'">Click</button>
```

---

### 🧭 7. `x-model`

Two-way data binding (like `v-model` in Vue).

```html
<div x-data="{ name: '' }">
    <input x-model="name" placeholder="Type your name">
    <p>Hello <span x-text="name"></span></p>
</div>
```

---

### 🔁 8. `x-for`

Loop through lists.

```html
<ul x-data="{ users: ['Ignacio', 'Brianne', 'Lia'] }">
    <template x-for="user in users" :key="user">
        <li x-text="user"></li>
    </template>
</ul>
```

---

### 🧱 9. `x-if`

Completely adds/removes elements from the DOM (unlike `x-show`, which hides them).

```html
<template x-if="isAdmin">
    <button>Delete</button>
</template>
```

---

### 🔒 10. `$refs`

Access DOM elements directly.

```html
<div x-data="{ focusInput() { $refs.myInput.focus() } }">
    <input x-ref="myInput">
    <button @click="focusInput()">Focus Input</button>
</div>
```

---

### ⚡ 11. `$watch`

Watch a variable for changes.

```html
<div x-data="{ count: 0 }" x-init="$watch('count', value => console.log(value))">
    <button @click="count++">Increment</button>
</div>
```

---

### 🔑 12. `$store` (for shared state)

You can define a global store accessible across components.

```html
<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('user', { name: 'Ignacio', loggedIn: false })
})
</script>

<div x-data>
    <span x-text="$store.user.name"></span>
</div>
```

---

## 🧰 Summary

| Concept        | Description       | Example                         |
| -------------- | ----------------- | ------------------------------- |
| `x-data`       | Defines state     | `{ open: true }`                |
| `x-show`       | Toggle visibility | `x-show="open"`                 |
| `x-init`       | Run code on load  | `x-init="console.log('Hi')"`    |
| `x-text`       | Insert text       | `x-text="msg"`                  |
| `x-model`      | Two-way bind      | `x-model="name"`                |
| `@click`       | Listen to events  | `@click="toggle()"`             |
| `x-transition` | Animate           | `x-show="visible" x-transition` |

---

Would you like me to make you a **small example Laravel component** (like `alert.blade.php`) using Alpine.js with **fade animation + close button** (a realistic one you can use in your project)?
