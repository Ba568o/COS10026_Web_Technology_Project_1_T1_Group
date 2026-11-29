# T1 Health & Wellness — Project 2

PHP and MySQL version of the T1 website for **COS10026 — Web Technology** at Swinburne University of Technology.

## Overview

T1 is the careers site for a digital health provider. Visitors can read the home page, browse jobs, open the about page and view the application form. Accounts are split into two tables:

- **Users** (`users`): job seekers register themselves. After signing in, the site looks the same as it does for a visitor.
- **HR** (`hr_users`): accounts are created in the database. There is no HR registration page. After signing in, HR can review applications and open stored CVs.

Applications are stored in the `eoi` table. Only an HR account can open a CV. Jobs come from the `jobs` table and the team contributions on the About page from the `about` table.

| Page | File | Who can use it |
| --- | --- | --- |
| Home | `index.php` | Everyone |
| Jobs | `jobs.php` | Everyone. Listings, filters and keyword search read the `jobs` table |
| Search | `search.php` | Everyone. Searches jobs and site pages (box in the navigation) |
| Apply | `apply.php` | Everyone. Shows the form and the result |
| Save an application | `process_eoi.php` | The apply form posts here; it validates, saves the EOI and returns to `apply.php`. Opening it directly returns to `apply.php` |
| About | `about.php` | Everyone |
| Choose a login | `login.php` | Everyone |
| User login and sign up | `user_login.php`, `signup.php` | Job seekers |
| HR login | `hr_login.php` | HR |
| Applications and CVs | `manage.php`, `hr_cv.php` | HR |

HR logins are rows in `hr_users`: **`admin` / `admin`** (required by the assignment) and **`t1healthhr1` / `t1healthhr1`** through **`t1healthhr5` / `t1healthhr5`**. If `hr_users` is ever empty, the site creates `admin` / `admin` again on the next login. These are website accounts, not the MySQL account.

After 5 wrong passwords in a row an account is locked for 10 minutes. The delete and status forms on `manage.php` carry a CSRF token.

Passwords are stored with `password_hash` and checked with `password_verify`. The hash cannot be turned back into the original password.

## How to run

PHP with `pdo_mysql`, and MySQL or MariaDB listening on port **3306**, are required. Live Server and `python -m http.server` do not run PHP.

### First time on a new machine

In phpMyAdmin choose **Import**, pick **`database/t1_health.sql`** and press **Go** (or paste it into the SQL tab and run it as root). That one file creates:

- the `t1_health` database and the `t1_local` MySQL user with an empty password (the values in `settings.php`);
- all tables with their data: `eoi` (16 sample applications), `jobs` (6 jobs), `about` (4 members), `users`, `hr_users` (the HR accounts above) and `app_migrations`.

Importing it again replaces those tables, so test data is lost. If your MySQL does not allow `CREATE USER`, remove those two lines from the file and set `$user = 'root'` in `settings.php`.

`php project2/database/setup_portals.php` (run from the repository root after the database and user exist) adds any missing HR accounts and sample data without importing the SQL file.

To regenerate `t1_health.sql` after changing `jobs_seed.php`, `about_seed.php` or `eoi_seed.php`, export the database from phpMyAdmin (Export > SQL).

### Each time you open the site

From the repository root:

```bash
php -S localhost:8000 -t project2
```

Leave the terminal open. Press `Ctrl+C` to stop the server. Open [http://localhost:8000](http://localhost:8000).

| Task | Address |
| --- | --- |
| Home | http://localhost:8000 |
| Login | http://localhost:8000/login.php |
| Job seeker sign up | http://localhost:8000/signup.php |
| Applications, after an HR login | http://localhost:8000/manage.php |

If port 8000 is already in use, pick another port, for example `php -S localhost:8002 -t project2`.

With XAMPP, put the repository in `htdocs`, start Apache and MySQL, then open `http://localhost/<repository-folder>/project2/`.

phpMyAdmin is only the tool for viewing MySQL. The PHP pages connect to MySQL directly. In phpMyAdmin, select the `t1_health` database. The tables for this part are `eoi`, `jobs`, `about`, `users` and `hr_users`.

## Team

| Name | Student ID | Main page |
| --- | --- | --- |
| Thai Bao Nguyen (Leader) | 104848806 | Home |
| Minh Hoang Bui | 106208127 | Jobs |
| Sy Tho Nguyen | 105705546 | Apply |
| Anh Vu Duong | 106404734 | About |

## Before submitting (team checklist)

Search the project for **`TODO (team)`** — every place the team still has to check or fill in has that marker:

| File | What to do |
| --- | --- |
| `database/about_seed.php` | Fill in each member's **Project 2** tasks (EN + VI), then `DELETE FROM about;`, open `about.php` once, and export `database/t1_health.sql` again |
| `footer.inc` | Check the GitHub owner name in the two links (`Ba568o` vs `Ba5680`) |
| `settings.php` | Only if `CREATE USER` fails on your MySQL: switch `$user` to `root` |
| `includes/apply_options.php` | Only when adding a job: add its position here too |
| `index.php` (Job Pulse) | Only when salaries or jobs change: update the figures |

Then zip the folder as `groupName_part2.zip` (it must contain `database/t1_health.sql`) and add the GitHub link in the Canvas submission comments.
