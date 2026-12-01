# DevTrack - Software Project Management Website

A PHP and MySQL project for the back-end development assessment.

## Technology
- PHP 8+
- MySQL / MariaDB
- PDO prepared statements
- HTML5, CSS3 and JavaScript

## Run locally with XAMPP
1. Copy the `devtrack` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `software_projects`.
5. Import the assessment's `aproject.sql` file if supplied. Alternatively, import `database/schema.sql`.
6. Confirm that your table columns match the code: `start_date`, `end_date`, and `short_description`. If your supplied script uses different names, adjust the SQL queries in the PHP pages to match.
7. Check `config/database.php` and set your database username and password.
8. Open `http://localhost/devtrack/`.

## First use
- Choose **Create account** to register a user.
- Log in and create projects from the dashboard.
- Public visitors can view and search projects without logging in.

## Security implemented
- Password hashing with `password_hash()` and verification with `password_verify()`.
- PHP session authentication and session ID regeneration at login.
- Ownership checks for project editing.
- PDO prepared statements for database queries.
- Output escaping with `htmlspecialchars()`.
- CSRF tokens on state-changing forms.
- Server-side validation for dates, required fields, length and allowed phase values.
- Session cookie HttpOnly and SameSite settings.

## Assessment report mapping
| Requirement | File |
|---|---|
| Public project list and search | `index.php` |
| Project detail | `project.php` |
| Registration | `register.php` |
| Login | `login.php` |
| User's project dashboard | `dashboard.php` |
| Add project | `add_project.php` |
| Edit own project | `edit_project.php` |
| Logout | `logout.php` |
| Database connection | `config/database.php` |
| Shared authentication, escaping, CSRF and validation helpers | `includes/functions.php` |
| Shared project form fields | `includes/project_form.php` |
| Styling | `assets/css/style.css` |
| Client-side enhancement | `assets/js/script.js` |

## Before submission
- Test using at least two separate accounts.
- Verify one account cannot edit another account's project.
- Deploy to PHP/MySQL hosting and replace the local database settings.
- Do not commit database credentials or real student passwords to GitHub.
- Add your own name, student ID, deployed URL and repository URL to your assessment report.
