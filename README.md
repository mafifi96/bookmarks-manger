# 📚 Bookmark Manager with Tags (Laravel 11)

A small REST API built with **Laravel 11** to manage user bookmarks with tags and public, read-only share links.

---

## 🚀 Features

- 🔐 **Authentication** — Secure API endpoints using **Laravel Breeze** and **Sanctum**.  
- 📑 **Bookmarks CRUD** — Create, read, update, and delete bookmarks.  
- 🏷️ **Tags** — Each bookmark can have multiple tags (many-to-many).  
- 🔍 **Filtering & Search** — Filter by tag or search by title/notes.  
- 📄 **Pagination** — Supports `per_page` and `page` query params.  
- 🌍 **Public Share** — Generate a read-only public link for bookmarks.  
- 🧰 **Validation & Security** — URL validation, policies, and rate limiting.  
- ⚡ **Bonus:** Queue job to auto-fetch title + cache for public share (60s).  

---

## ⚙️ Installation (Clone & Setup)

```bash
# 1️⃣ Clone the repository
git clone https://github.com/mafifi96/bookmarks-manger.git
cd bookmarks-manager

# 2️⃣ Install dependencies
composer install

# 3️⃣ Copy environment file
cp .env.example .env

# 4️⃣ Generate app key
php artisan key:generate

# 5️⃣ Configure your database in .env
# Example for MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=bookmark_manager
# DB_USERNAME=root
# DB_PASSWORD=

# 6️⃣ Run migrations
php artisan migrate

# 7️⃣ (Optional) Install api
php artisan breeze:install

# 8️⃣ Serve the app
php artisan serve
