# Createing Symlinks to storage

Perfect — let’s do this like I’m your **Laravel teacher** 👨‍🏫.
We’ll go step by step, starting with **what symlinks are**, then **why Laravel uses them**, and finally **how** and **when** you create them with `php artisan storage:link`.

---

## 🧩 1. What is a symlink (symbolic link)?

A **symlink** (short for **symbolic link**) is a *shortcut* or *pointer* to another folder or file on your system.

Think of it like:

> “This folder looks like it’s here, but really it’s somewhere else.”

For example:

```
public/storage  →  storage/app/public
```

So when your browser or Laravel app looks in `public/storage`, it’s actually reading files from `storage/app/public`.

---

## 🧠 2. How it works (conceptually)

When Laravel (or any app) wants to show an uploaded image in your browser — say `http://yourapp.com/storage/avatar.png` —
the web server only has access to the **`public`** directory.

But Laravel stores user files safely **outside** of that directory:

```
storage/app/public/avatar.png
```

That’s for security — so that other sensitive files in `storage/app` (like logs, backups, etc.) aren’t exposed to the web.

A **symlink** connects the two:

```
public/storage  →  storage/app/public
```

That way:

* The file physically lives in `storage/app/public/avatar.png`
* But your browser can reach it at `/storage/avatar.png`
* Laravel and the web server both stay happy ✅

---

## ⚙️ 3. The command: `php artisan storage:link`

When you run:

```bash
php artisan storage:link
```

Laravel automatically creates that symlink for you.

### It does:

```
ln -s /path-to-your-project/storage/app/public /path-to-your-project/public/storage
```

So inside your project’s `public/` folder, a new “virtual” folder called `storage` appears — but it’s just a **link** to your real `storage/app/public` folder.

---

## 🌟 4. Advantages of using symlinks

| Advantage        | Description                                                                                                                                |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| **Security**     | Files are stored in a non-public folder (`storage/app/public`), away from direct web access. Only files you explicitly link become public. |
| **Organization** | Keeps your project’s file structure clean — uploaded files go in `storage`, code and assets in `public`.                                   |
| **Convenience**  | You can serve uploaded images and files directly with public URLs like `/storage/...` without copying or moving files manually.            |
| **Performance**  | The web server reads directly from the linked folder — no need for Laravel to “stream” files.                                              |

---

## 📸 5. Example in a real Laravel project

### Upload flow:

1. A user uploads an image.

2. Laravel stores it using the `public` disk:

   ```php
   $path = $request->file('avatar')->store('avatars', 'public');
   ```

   → File saved in:
   `storage/app/public/avatars/somefile.jpg`

3. You can display it in a Blade view:

   ```php
   <img src="{{ asset('storage/' . $path) }}" alt="User Avatar">
   ```

4. That works **only** because `public/storage` points to `storage/app/public`.

Without the symlink, the browser would show **404 Not Found**, because it can’t reach `storage/app`.

---

## 💡 6. When should you create symlinks?

You should run `php artisan storage:link` **after**:

* A fresh Laravel install.
* Deploying your project to a new server.
* Clearing or rebuilding your storage folders.
* Setting up Docker or Homestead environments.

You only need to run it **once per environment**, unless the `public/storage` link is deleted.

---

## ⚠️ 7. Common issues

* **Permission denied:**
  You might need to fix folder permissions:

  ```bash
  chmod -R 775 storage
  chmod -R 775 public
  ```

* **Existing folder:**
  If `public/storage` already exists (not a link), remove it first:

  ```bash
  rm -rf public/storage
  php artisan storage:link
  ```

---

## 🧩 8. Quick recap

| Concept         | Explanation                                                                                |
| --------------- | ------------------------------------------------------------------------------------------ |
| Symlink         | A shortcut (link) from one folder to another.                                              |
| Laravel command | `php artisan storage:link` creates a symlink from `public/storage` → `storage/app/public`. |
| Purpose         | Allows the web to access uploaded files safely.                                            |
| Benefit         | Secure, organized, and efficient file serving.                                             |

---

Would you like me to include a **small visual diagram** (like boxes and arrows showing how `storage` and `public` connect)? It really helps to *see* the flow.
