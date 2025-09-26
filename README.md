# Todo App (PHP & MySQL)

A **Simple Task Manager / To-Do App** built with **PHP**, **MySQL**, and **Bootstrap 5**.  
Users can register, login, create, edit, delete, and mark tasks as complete.  

Project live in : localhost/projectname/todoApp/public/index.php

## 💡 Features

- User Authentication: Register, Login, Logout
- Secure password hashing (`password_hash`)
- Add, Edit, Delete tasks
- Mark tasks as Complete/Incomplete
- Tasks are only visible to logged-in user
- CSRF protection for all forms
- PDO prepared statements to prevent SQL injection
- Basic responsive UI with Bootstrap


---

## 📁 Project Structure

todo-app/
├─ public/ # Public folder / webroot
│ ├─ index.php # Dashboard / Task list
│ ├─ login.php # Login page
│ ├─ register.php # Registration page
│ ├─ logout.php # Logout script
│ ├─ add_task.php # Add task backend
│ ├─ edit_task.php # Edit task form
│ ├─ update_task.php # Update task backend
│ ├─ delete_task.php # Delete task backend
│ ├─ toggle_task.php # Toggle complete/incomplete backend
│ 
├─ src/ # Backend helpers / libraries
│ ├─ config.php # Configurations (DB, session)
│ ├─ db.php # PDO database connection
│ ├─ helpers.php # Helper functions (e.g., CSRF, escaping)
│ └─ auth.php # Authentication functions
├─ db/
│ └─ schema.sql # Database schema
└─ README.md