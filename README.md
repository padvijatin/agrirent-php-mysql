# AgriRent - Agricultural Equipment Rental Platform

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP](https://img.shields.io/badge/PHP-5.6+-blue.svg)](https://www.php.net/)

## 🚜 Overview
AgriRent is a full-stack PHP/MySQL web application designed for farmers and agricultural businesses to easily rent modern farming equipment. From tractors and harvesters to sensors and irrigation systems, discover, search, and book equipment affordably.

**Live Demo:** [Deployed Site](https://your-deployed-url.com) (host locally or deploy)

## ✨ Features
- **Equipment Catalog**: Browse 100+ farming tools with images, descriptions, daily prices.
- **Live Search**: Real-time AJAX search without page reload.
- **User Authentication**: Register, login, book equipment.
- **Admin Panel**: Add, edit, delete equipment (`admin.php`).
- **Booking System**: Book equipment (`book_equipment.php`), view success.
- **Responsive Design**: Mobile-friendly with Bootstrap & custom CSS.
- **Secure DB**: MySQL backend for equipment & bookings.

## 📋 Tech Stack
- **Backend**: PHP 7+, MySQL 5.7+
- **Frontend**: HTML5, CSS3, Bootstrap 5, vanilla JS (AJAX search)
- **Database**: Single `agrirent` DB with `equipment` & `bookings` tables.

## 🛠️ Local Setup (XAMPP/WAMP/MAMP)
1. **Prerequisites**:
   - PHP 7+ with MySQL extension.
   - Apache server (XAMPP recommended).

2. **Clone/Download**:
   ```
   git clone https://github.com/padvijatin/agrirent-php-mysql.git
   cd agrirent-php-mysql
   ```

3. **Database Setup**:
   - Create DB `agrirent` in phpMyAdmin.
   - Run schema (equipment table):

```sql
CREATE DATABASE agrirent;
USE agrirent;

CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL
);

-- Sample data
INSERT INTO equipment (name, description, image, price_per_day) VALUES
('Roller', 'Heavy duty soil roller', '1762706495_Roller.jpg', 1500.00);
-- Add more from e_img/
```

4. **Configure**:
   - Edit `db.php` if needed (localhost/root/''/agrirent).

5. **Run**:
   ```
   # Start XAMPP Apache + MySQL
   # Open http://localhost/Agrirent/
   ```

6. **Admin Access**: Use `admin.php` (add default admin if needed).

## 📁 Project Structure
```
Agrirent/
├── index.php          # Home & catalog
├── search_equipment.php # AJAX search
├── admin.php          # Admin CRUD
├── book_equipment.php # Booking
├── db.php            # DB connection
├── style.css         # Styles
├── e_img/            # Equipment images (100+)
├── uploads/          # User uploads
└── header.php, footer.php
```

## 🖼️ Screenshots
| Home Catalog | Search & Book |
|--------------|---------------|
| ![Home](screenshots/home.png) | ![Search](screenshots/search.png) |

*(Add screenshots by placing in /screenshots/ and updating links)*

## 🔧 Deployment
- Shared Hosting/cPanel: Upload files, import DB.
- Heroku/Vercel: Use ClearDB MySQL addon.
- Dockerize: See `docker-compose.yml` (future).

## 🤝 Contributing
1. Fork repo.
2. Create feature branch `feat/your-feature`.
3. PR to `main`.

## 📄 License
MIT License - free to use/modify.

## 🙏 Credits
Built with ❤️ for farmers. Stars & forks appreciated!

**Questions?** Open an issue.

