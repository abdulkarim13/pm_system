# Taskyard – Project Management System

A web-based project management system built with PHP, MySQL, HTML, CSS, and JavaScript.

Taskyard helps managers organize projects, assign tasks, manage employees, and track work progress through a simple and user-friendly dashboard.

## Features

- **User Authentication:** Secure login and logout functionality.
- **Role-Based Access:** Separate interfaces for managers and employees.
- **Project Management:** Create and manage projects.
- **Task Management:** Create, assign, and track tasks.
- **Employee Management:** Manage employee accounts.
- **Task Filtering:** Search and filter tasks.
- **Activity Log:** Track important system activities.
- **Assistant Chat:** Built-in assistant interface for managers.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript

## Project Structure

```text
pm_system/
│
├── README.md
├── index.php
├── manager.php
├── employee.php
├── logout.php
├── config.php
├── chat_api.php
├── chat_widget.php
├── chat.js
├── activity_feed.php
├── filter_form.php
├── footer.php
├── header.php
├── task_query.php
├── task_table.php
├── schema.sql
├── upgrade.sql
└── style.css
```

## Installation

1. Install a local PHP development environment such as XAMPP.
2. Clone or download this repository.
3. Place the project inside the `htdocs` directory.
4. Create the MySQL database by importing `schema.sql`.
5. Configure your database connection in `config.php`.
6. Create the first manager account directly in the database.
7. Open the project in your browser:

```text
http://localhost/pm_system/
```

## Security

- Passwords should be stored using secure password hashing.
- Database credentials should not be exposed publicly.
- Access should be restricted according to user roles.
- CSRF protection should be enabled for form submissions.

## Author

**Abdulkarim**

GitHub: [@abdulkarim13](https://github.com/abdulkarim13)

---

*Taskyard – Organize projects. Manage tasks. Track progress.*
