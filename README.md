# Client Management System

A complete client management system built with PHP and MySQL, focused on CRUD operations, authentication, file upload, and data validation.

---

# 📌 Overview

This project was developed to practice backend logic, database integration, authentication, and data management using PHP.

The system allows authenticated users to manage clients through a simple and organized dashboard.

---

# 🚀 Features

* User authentication (login/logout)
* Client registration
* Edit client information
* Delete clients
* Client listing page
* Data validation
* File upload support
* Email sending integration
* Database connection using MySQL
* Organized project structure

---

# 🛠️ Technologies Used

* PHP
* MySQL
* HTML5
* CSS3
* Composer
* PHPMailer
* Git & GitHub

---

# 📂 Project Structure

```text
client-management-system/
│
├── arquivos/
├── lib/
├── vendor/
├── conexao.php
├── cadastrar_cliente.php
├── editar_clientes.php
├── deletar_clientes.php
├── clientes.php
├── composer.json
├── composer.lock
├── crud_clientes.sql
├── css_projeto.css
└── README.md
```

---

# ⚙️ Installation

## 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/client-management-system.git
```

---

## 2. Move Project to Local Server

If you are using XAMPP:

```text
htdocs/client-management-system
```

---

## 3. Import Database

Open:

```text
http://localhost/phpmyadmin
```

Then:

1. Create a database
2. Import the `crud_clientes.sql` file

---

## 4. Configure Database Connection

Edit:

```text
conexao.php
```

Example:

```php
$host = "localhost";
$dbname = "database_name";
$user = "root";
$password = "";
```

---

## 5. Install Dependencies

```bash
composer install
```

---

## 6. Run the Project

Open:

```text
http://localhost/client-management-system
```

---

# 📸 Screenshots

## Login Screen

Add screenshot here:

```text
assets/screenshots/login.png
```

---

## Dashboard

Add screenshot here:

```text
assets/screenshots/dashboard.png
```

---

## Client List

Add screenshot here:

```text
assets/screenshots/clients.png
```

---

# 📚 What I Learned

During this project I practiced:

* CRUD operations
* PHP form handling
* MySQL integration
* Authentication flow
* Composer usage
* File organization
* Data validation
* Backend logic

---

# 🎯 Future Improvements

* Responsive layout
* Search filter
* Pagination
* Dashboard charts
* User roles
* Better UI/UX

---

# 📫 Contact

Add your professional contact:

* LinkedIn
* Portfolio
* Email

---

# ⭐ Author

Developed by Gustavo Damasceno.

---

# 🔥 GitHub Tips

For a more professional repository:

* Add screenshots
* Create good commit history
* Organize folders
* Keep clean code
* Update README regularly
