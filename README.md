# Taskyard – Smart Project Management System

A web-based project management system built with PHP, MySQL, HTML, CSS, and JavaScript.

Taskyard helps managers organize projects, assign tasks to employees, monitor progress, and manage daily operations through an intuitive dashboard and an intelligent chat assistant.

## Key Features

### 🤖 Intelligent AI Task Assistant
- Create employee tasks using natural language commands.
- Assign tasks to specific employees through chat.
- Set task deadlines and due dates.
- Manage task creation through conversational instructions.
- Simplify task management without navigating multiple forms.

### 📊 Project Management
- Create and manage projects.
- Organize tasks within projects.
- Monitor project progress.

### 👥 Employee Management
- Manage employee accounts.
- Assign tasks to employees.
- Provide employees with their own task dashboard.

### ✅ Task Management
- Create, assign, and track tasks.
- Update task statuses.
- Search and filter tasks.
- Track task deadlines.

### 🔐 User Authentication & Security
- Secure login and logout.
- Role-based access for managers and employees.
- CSRF protection.
- Session management.

### 📋 Activity Tracking
- Activity log for important system actions.
- Monitor changes and task-related activities.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | User interface and styling |
| JavaScript | Interactive features and chat functionality |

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

## Installation & Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone or download this repository.
3. Place the project inside the XAMPP `htdocs` directory.
4. Start Apache and MySQL.
5. Create the database by importing `schema.sql` using phpMyAdmin.
6. Configure your database connection in `config.php`.
7. Create the initial manager account using the appropriate database setup.
8. Open the application in your browser:

```text
http://localhost/pm_system/
```

## Security

The application includes security-related mechanisms such as session management, role-based access, and CSRF protection.

For production deployment:
- Use secure password hashing.
- Store database credentials outside publicly accessible source code.
- Validate and sanitize user input.
- Restrict access to sensitive operations.
- Protect AI-related endpoints and database operations.

## Future Improvements

- Enhanced AI assistant capabilities.
- Advanced project analytics and reporting.
- Improved task notifications.
- More project progress visualizations.

## Author

**Abdulkarim**

GitHub: [@abdulkarim13](https://github.com/abdulkarim13)

## Project

**Taskyard – Smart Project Management System**

*Manage Projects. Assign Tasks. Work Smarter.*

Screenshots

![](docs/2.png)

![](docs/1.png)

![](docs/3.png)

![](docs/4.png)

