# 📰 NewsHub - Dynamic News Website

A fully functional **News Website** built using **PHP, MySQL, HTML, CSS, and JavaScript**.
This project provides a complete platform for reading, searching, saving, and managing news articles through both **user-side pages** and an **admin dashboard**.

---

# 📌 Project Overview

**NewsHub** is a dynamic web-based news platform where users can browse articles by category, search for news, read full articles, register/login, comment on posts, and save their favorite articles.
The project also includes a **dedicated admin panel** to manage categories and news articles efficiently.

This project was created to strengthen practical understanding of:

* frontend + backend integration
* database-driven websites
* authentication systems
* CRUD operations in PHP & MySQL
* admin panel development
* responsive UI redesign

---

# ✨ Features

## 👤 User Side Features

* Browse latest news on homepage
* View **featured news**
* Explore news by **category**
* Read complete news article on **news details page**
* **Search** news articles by keyword
* **User registration and login**
* **Bookmark / save articles**
* **Comment system** on news articles
* Responsive and redesigned UI

## 🛠️ Admin Panel Features

* Secure **admin login**
* Admin **dashboard** with website statistics
* **Add categories**
* **Delete categories** with safety protection
* **Add news articles**
* **Manage news articles**
* **Edit news articles**
* Delete news with image removal support
* Featured article management
* Redesigned admin interface with sidebar layout

---

# 🧰 Tech Stack

## Frontend

* HTML5
* CSS3
* JavaScript

## Backend

* PHP

## Database

* MySQL

## Local Server

* XAMPP / Apache

---

# 📂 Project Structure

```bash
News_Website/
│
├── admin/
│   ├── index.php
│   ├── dashboard.php
│   ├── categories.php
│   ├── add-news.php
│   ├── manage-news.php
│   ├── edit-news.php
│   ├── logout.php
│   │
│   ├── includes/
│   │   ├── admin-header.php
│   │   └── admin-footer.php
│   │
│   └── assets/
│       └── admin-style.css
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
│
├── includes/
│   ├── db.php
│   ├── header.php
│   └── footer.php
│
├── index.php
├── category.php
├── news-details.php
├── search.php
├── bookmark.php
├── bookmarks.php
├── login.php
├── register.php
└── logout.php
```

---

# 🗄️ Database Structure

This project mainly uses the following database tables:

## 1. `admins`

Stores admin login details.

| Column   | Type    |
| -------- | ------- |
| id       | INT     |
| username | VARCHAR |
| password | VARCHAR |

---

## 2. `users`

Stores registered users.

| Column   | Type    |
| -------- | ------- |
| id       | INT     |
| name     | VARCHAR |
| email    | VARCHAR |
| password | VARCHAR |

---

## 3. `categories`

Stores news categories.

| Column        | Type    |
| ------------- | ------- |
| id            | INT     |
| category_name | VARCHAR |

---

## 4. `news`

Stores news articles.

| Column            | Type            |
| ----------------- | --------------- |
| id                | INT             |
| category_id       | INT             |
| title             | VARCHAR         |
| short_description | TEXT            |
| full_content      | LONGTEXT / TEXT |
| image             | VARCHAR         |
| author            | VARCHAR         |
| featured          | TINYINT(1)      |
| created_at        | DATETIME        |

---

## 5. `comments`

Stores comments on news articles.

| Column     | Type     |
| ---------- | -------- |
| id         | INT      |
| news_id    | INT      |
| user_id    | INT      |
| comment    | TEXT     |
| created_at | DATETIME |

---

## 6. `bookmarks`

Stores saved articles for logged-in users.

| Column  | Type |
| ------- | ---- |
| id      | INT  |
| user_id | INT  |
| news_id | INT  |

---

# 🚀 Installation & Setup

## 1. Clone the repository

```bash
git clone https://github.com/yourusername/news-website.git
```

## 2. Move project to XAMPP htdocs

Place the project folder inside:

```bash
C:\xampp\htdocs\
```

Example:

```bash
C:\xampp\htdocs\News_Website
```

## 3. Start XAMPP

Start:

* **Apache**
* **MySQL**

## 4. Create database

Open **phpMyAdmin** and create a database named:

```sql
news_website
```

## 5. Import database

Import your SQL file into the `news_website` database.

If you haven’t exported it yet, export your database from phpMyAdmin and include it in the repository as:

```bash
database/news_website.sql
```

## 6. Configure database connection

Open:

```php
includes/db.php
```

Make sure your connection details are correct:

```php
<?php
$conn = mysqli_connect("localhost", "root", "", "news_website");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
```

## 7. Run the project

Open in browser:

```bash
http://localhost/News_Website/
```

Admin panel:

```bash
http://localhost/News_Website/admin/
```

---

# 🔐 Admin Login

Use your admin credentials created in the `admins` table.

Example:

```text
Username: admin
Password: admin123
```

> If you are using hashed passwords, login credentials will depend on the values stored in the database.

---

# 📸 Main Pages

## User Side

* **Home Page** → `index.php`
* **Category Page** → `category.php`
* **News Details Page** → `news-details.php`
* **Search Page** → `search.php`
* **Login** → `login.php`
* **Register** → `register.php`
* **Bookmarks** → `bookmarks.php`

## Admin Side

* **Admin Login** → `admin/index.php`
* **Dashboard** → `admin/dashboard.php`
* **Categories** → `admin/categories.php`
* **Add News** → `admin/add-news.php`
* **Manage News** → `admin/manage-news.php`
* **Edit News** → `admin/edit-news.php`

---

# 🧪 Functional Modules Implemented

## 1. Authentication System

* User registration
* User login/logout
* Admin login/logout
* Session handling

## 2. News Management

* Add article
* Edit article
* Delete article
* Category-based article listing
* Featured article support

## 3. Search System

* Search articles by title / keywords

## 4. Bookmark System

* Save articles for logged-in users
* View saved articles

## 5. Comment System

* Post comments on news articles
* Display article comments

## 6. Admin Dashboard

* Total news count
* Category count
* User count
* Comment count
* Latest published articles

---

# 🎨 UI / Redesign Highlights

This project includes a redesigned interface for both **frontend** and **admin panel**.

## Frontend redesign includes:

* cleaner homepage layout
* improved category/news cards
* better login/register styling
* enhanced article detail page layout

## Admin redesign includes:

* premium login page
* sidebar dashboard layout
* stat cards
* styled category management page
* modern add/edit/manage news forms
* responsive admin UI

---

# 📈 Learning Outcomes

While building this project, I learned and practiced:

* PHP + MySQL integration
* session-based authentication
* CRUD operations with database
* image upload handling
* form validation
* category-based filtering
* bookmarks and comment system implementation
* building and redesigning admin dashboards
* improving website structure and UI consistency

---

# ⚠️ Important Notes

* Make sure the **`assets/images/`** folder exists because uploaded news images are stored there.
* If image upload is not working, check:

  * folder path
  * file permissions
  * XAMPP PHP upload settings
* Ensure your database table column names match the code, especially:

  * `full_content`
  * `featured`
  * `created_at`

---

# 🔮 Future Improvements

Possible improvements for future versions:

* Rich text editor for full article content
* Admin profile management
* News article pagination in admin panel
* Like/reaction system
* Trending news section
* Dark mode UI
* Email verification for users
* Forgot password feature
* News API integration for live articles
* Role-based admin permissions

---

# 🤝 Contribution

Suggestions and improvements are always welcome.
If you want to improve this project:

1. Fork the repository
2. Create a new branch
3. Make changes
4. Commit your changes
5. Open a pull request

---

# 📬 Contact

If you want to connect regarding this project:

* **Name:** Shreya Dubey
* **GitHub:** [Add your GitHub profile link]
* **LinkedIn:** [Add your LinkedIn profile link]

---

# ⭐ Final Note

This News Website project was built as a practical web development project to understand how a real content-based platform works using **PHP and MySQL**.
It combines **frontend design**, **backend logic**, **database management**, **user authentication**, and **admin operations** into one complete application.

If you found this project useful, consider giving it a ⭐ on GitHub.

---

## Thank you for visiting this repository!
