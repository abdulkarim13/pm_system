# Taskyard (pm_system)

Project management system: managers create projects, tasks and accounts;
employees see their tasks and update the status.

## Setup
1. Import `schema.sql` (creates the `pm_system` database and tables).
2. Check the database settings at the top of `config.php`.
3. Open `install.php` once in the browser to create the first manager
   (admin@example.com / admin123), then delete `install.php`.
4. Open `index.php` and log in.

`upgrade.sql` is only for old databases that do not have the `activity_log` table yet.

## Where things are

| File | What it does |
|------|--------------|
| `index.php` | Login page |
| `logout.php` | Logs out |
| `manager.php` | Manager pages. Tabs: dashboard, projects, tasks, employees, activity |
| `employee.php` | Employee page ("My work") |
| `chat_api.php` | Answers the assistant chat (managers only), returns JSON |
| `config.php` | Session, database connection, CSRF protection, the `e()` helper |
| `includes/header.php` | Top of every logged-in page: `<head>`, top bar, sidebar, flash message |
| `includes/footer.php` | End of every logged-in page, scripts |
| `includes/filter_form.php` | Search and filter bar above task tables |
| `includes/task_query.php` | Loads tasks using the filters in the URL |
| `includes/task_table.php` | The table of tasks |
| `includes/activity_feed.php` | The list of activity log entries |
| `includes/chat_widget.php` | HTML of the assistant button and panel |
| `assets/style.css` | All styling |
| `assets/chat.js` | Behaviour of the assistant chat |

## How a page is built
Every page follows the same order:
1. `require config.php`, check the user's role
2. Handle the form (POST), then redirect
3. Load the data from the database
4. Set `$page_title` and `$active_tab`, include `header.php`, write the HTML, include `footer.php`

To print any text that came from the database or a user, always use `e()`:
`<?= e($task['title']) ?>`
