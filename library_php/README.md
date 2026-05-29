# 📚 LibraryMS — PHP + MySQL Version

A fully working Library Management System built with **PHP + MySQL**.
Supports two roles: **Admin** and **Student**.

---

## 🛠️ Requirements

- **XAMPP** (recommended) or any PHP server with:
  - PHP 7.4+
  - MySQL / MariaDB
- A web browser

> **XAMPP Download:** https://www.apachefriends.org/

---

## ⚡ Quick Setup (Step by Step)

### Step 1 — Install & Start XAMPP

1. Download and install XAMPP
2. Open **XAMPP Control Panel**
3. Start **Apache** and **MySQL**

---

### Step 2 — Copy Project Files

Copy the `library_php` folder into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\library_php\        ← Windows
/Applications/XAMPP/htdocs/library_php/  ← Mac
/opt/lampp/htdocs/library_php/      ← Linux
```

---

### Step 3 — Create the Database

1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** on the left sidebar
3. Name it `library_db` and click **Create**
4. Click on `library_db`, then go to the **SQL** tab
5. Paste the contents of `database.sql` and click **Go**

---

### Step 4 — Configure Database Credentials

Open `includes/config.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // ← your MySQL username (default: root)
define('DB_PASS', '');       // ← your MySQL password (default: empty in XAMPP)
define('DB_NAME', 'library_db');
```

---

### Step 5 — Create the Admin Account

Open your browser and visit:
```
http://localhost/library_php/setup.php
```

This will create (or reset) the admin account:
- **Email:** admin@library.com
- **Password:** admin123

---

### Step 6 — Open the App!

Go to: **http://localhost/library_php**

| Role    | Email               | Password  |
|---------|---------------------|-----------|
| Admin   | admin@library.com   | admin123  |
| Student | Register at the register page | your choice |

---

## 📁 Project Structure

```
library_php/
│
├── index.php               # Login page (entry point)
├── login.php               # Login POST handler
├── register.php            # Student registration
├── logout.php              # Session destroy
├── setup.php               # Creates admin account (run once)
├── database.sql            # MySQL schema + sample data
│
├── includes/
│   ├── config.php          # DB connection + helper functions
│   ├── header.php          # Shared navbar + HTML head
│   └── footer.php          # Shared footer + scripts
│
├── pages/
│   ├── student/
│   │   ├── dashboard.php   # Student home
│   │   ├── books.php       # Browse & search books
│   │   ├── book_detail.php # Single book + borrow button
│   │   ├── borrow.php      # Borrow action handler
│   │   ├── return.php      # Return action handler
│   │   └── history.php     # Borrowing history
│   │
│   └── admin/
│       ├── dashboard.php   # Admin home + stats
│       ├── books.php       # List all books
│       ├── add_book.php    # Add book form
│       ├── edit_book.php   # Edit book form
│       ├── delete_book.php # Delete book handler
│       ├── borrows.php     # All borrow records
│       ├── mark_returned.php # Mark book returned
│       ├── users.php       # Manage students
│       └── delete_user.php # Delete user handler
│
└── static/
    ├── css/style.css       # Full custom stylesheet
    └── js/main.js          # JavaScript utilities
```

---

## ❓ Troubleshooting

**"Database Connection Failed"**
→ Make sure MySQL is running in XAMPP Control Panel.
→ Check credentials in `includes/config.php`.

**Page not found (404)**
→ Make sure the folder is inside `htdocs` and Apache is running.
→ URL should be: `http://localhost/library_php/`

**Styles not loading**
→ Make sure you're accessing via `http://localhost/...` not by opening the file directly.

**"Access denied for user 'root'"**
→ Try setting `DB_PASS` to your actual MySQL password in `config.php`.
