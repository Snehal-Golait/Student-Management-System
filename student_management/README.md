# 🎓 EduManage — Student Management System

A full-featured, web-based Student Management System built with **CodeIgniter 3**, PHP, MySQL, Bootstrap Icons and Chart.js.

---

## 🚀 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend Framework | CodeIgniter 3 (MVC) |
| Language | PHP 7.4+ |
| Database | MySQL 5.7+ |
| Frontend | HTML5, CSS3, Bootstrap Icons |
| Charts | Chart.js 4 |
| Fonts | Plus Jakarta Sans, Space Grotesk |
| Architecture | MVC + RESTful API |

---

## ✨ Features

- 🔐 **Session-based Authentication** — Secure login/logout with password hashing
- 👨‍🎓 **Student Management** — Full CRUD: add, view, edit, delete students with profile photos
- 📚 **Course Management** — Manage courses with credits, enrollment counts and status
- 📅 **Attendance Tracking** — Mark attendance (Present / Absent / Late) per course per day
- 📊 **Dashboard Analytics** — Live stats, weekly attendance bar chart, course enrollment breakdown
- 📋 **Attendance Reports** — Filter by student, course and date range
- 🔌 **RESTful API** — JSON endpoints for students and dashboard stats
- 🔍 **Live Search & Filter** — Client-side table filtering on students page
- 📱 **Responsive UI** — Clean modern design that works on all screen sizes

---

## 📁 Project Structure

```
student_management/
├── application/
│   ├── controllers/
│   │   ├── Auth.php          # Login / Logout
│   │   ├── Dashboard.php     # Dashboard page
│   │   ├── Students.php      # Student CRUD
│   │   ├── Courses.php       # Course CRUD
│   │   ├── Attendance.php    # Attendance marking & reports
│   │   └── Api.php           # RESTful API endpoints
│   ├── models/
│   │   ├── User_model.php
│   │   ├── Student_model.php
│   │   ├── Course_model.php
│   │   └── Attendance_model.php
│   ├── views/
│   │   ├── layouts/          # Header & footer templates
│   │   ├── auth/             # Login page
│   │   ├── students/         # Student pages
│   │   ├── courses/          # Course pages
│   │   └── attendance/       # Attendance pages
│   └── config/
│       ├── config.php
│       ├── database.php
│       ├── routes.php
│       └── autoload.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── uploads/              # Student photos (created automatically)
├── sql/
│   └── database.sql          # DB schema + sample data
├── system/                   # CodeIgniter system files (download separately)
├── .htaccess
├── index.php
└── README.md
```

---

## ⚙️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- XAMPP / WAMP / LAMP stack

### Steps

**1. Clone or extract the project**
```bash
git clone https://github.com/yourusername/student-management-system.git
# OR extract the ZIP into your htdocs / www folder
```

**2. Download CodeIgniter 3**
Download CodeIgniter 3 from https://codeigniter.com/download and copy the `system/` folder into the project root.

**3. Create the database**
```sql
-- In phpMyAdmin or MySQL CLI:
CREATE DATABASE student_management;
```
Then import `sql/database.sql`.

**4. Configure database**
Edit `application/config/database.php`:
```php
$db['default']['hostname'] = 'localhost';
$db['default']['username'] = 'root';
$db['default']['password'] = '';        // your MySQL password
$db['default']['database'] = 'student_management';
```

**5. Set base URL**
Edit `application/config/config.php`:
```php
$config['base_url'] = 'http://localhost/student_management/';
```

**6. Enable mod_rewrite**
Make sure Apache's `mod_rewrite` is enabled and `AllowOverride All` is set in your Apache config.

**7. Open in browser**
```
http://localhost/student_management/
```

---

## 🔑 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@sms.com | password |
| Teacher | teacher@sms.com | password |

> ⚠️ Change credentials in production!

---

## 🔌 REST API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/students` | List all students |
| POST | `/api/students` | Create a student (JSON body) |
| GET | `/api/students/{id}` | Get single student |
| PUT | `/api/students/{id}` | Update student |
| DELETE | `/api/students/{id}` | Delete student |
| GET | `/api/dashboard_stats` | Dashboard statistics |

---

## 🛡️ Security Features

- Password hashing with `password_hash()` / `password_verify()`
- CSRF protection on all forms
- Session-based authentication with redirect guards on every controller
- XSS filtering via CodeIgniter's security helper
- Input sanitization using `$this->input->post()` with CI's built-in security

---

## 📸 Screenshots

> Login → Dashboard → Students → Courses → Attendance

---

## 📄 License

MIT License — free to use for academic and personal projects.
