# T1 Health & Wellness — COS10026 Web Technology

Group project for **COS10026 — Web Technology** at Swinburne University of Technology (Group T1).

**T1** stands for **Together as One**. It is a fictional digital healthcare brand with a careers website: a home page, job listings, an application form and an about page. The site is built in two stages:

| | Project 1 | Project 2 |
| --- | --- | --- |
| Folder | [`project1/`](project1/) | [`project2/`](project2/) |
| Technology | HTML5 + CSS3 (static) | PHP 8 + MySQL (PDO), HTML5 + CSS3 |
| JavaScript | None | None |
| Data | Written into the pages | `jobs`, `eoi`, `about_members`, `about_member_tasks`, `about_fun_facts`, `users`, `hr_users` tables |
| Run with | Any static server, or open the file | PHP built-in server + MySQL/MariaDB |
| Details | [project1/README.md](project1/README.md) | [project2/README.md](project2/README.md) |

**Live site (Project 1):** [ba568o.github.io/COS10026_Web_Technology_Project_1_T1_Group/project1/](https://ba568o.github.io/COS10026_Web_Technology_Project_1_T1_Group/project1/)
GitHub Pages cannot run PHP, so Project 2 only runs locally.

## Team

| Member | Student ID | Role | Main page |
| --- | --- | --- | --- |
| Thai Bao Nguyen | 104848806 | Team leader | Home (`index`) |
| Minh Hoang Bui | 106208127 | Coordinator | Jobs (`jobs`) |
| Sy Tho Nguyen | 105705546 | Developer | Apply (`apply`) |
| Anh Vu Duong | 106404734 | Developer | About (`about`) |

The task lists for each member are on the About page of each project. In Project 2 they come from the `about_members` and `about_member_tasks` tables.

## Repository structure

```text
.
├── README.md               ← this file
├── project1/               ← Part 1: static HTML/CSS
│   ├── index.html  jobs.html  apply.html  about.html
│   ├── styles.css
│   ├── images/
│   └── README.md
└── project2/               ← Part 2: PHP + MySQL
    ├── index.php  jobs.php  apply.php  about.php
    ├── process_eoi.php     ← saves an application (EOI)
    ├── manage.php          ← HR: search, sort, update and delete EOIs
    ├── search.php          ← site search
    ├── header.inc  nav.inc  footer.inc
    ├── settings.php        ← MySQL connection settings
    ├── preferences.php     ← saves language / theme / text size in cookies
    ├── login.php  user_login.php  hr_login.php  signup.php  logout.php  hr_cv.php  tos.php
    ├── auth/               ← sessions, CSRF, accounts, login lockout
    ├── database/           ← t1_health.sql, table helpers and seed data
    ├── includes/           ← lang.php (EN/VI text), shared form options, the search index
    ├── images/
    ├── styles/             ← style.css (shared) + one CSS file per page
    │   └── images/
    └── README.md
```

## Quick start

Run each command from the repository root.

**Project 1**

```bash
python3 -m http.server 8000 --directory project1
```

You can also open `project1/index.html` in a browser, or use Live Server.

**Project 2**

1. Start MySQL/MariaDB (for example with XAMPP) on port 3306.
2. In phpMyAdmin, import `project2/database/t1_health.sql`. This creates the `t1_health` database, the `t1_local` user (empty password) and all tables with sample data.
3. Start PHP:

   ```bash
   php -S localhost:8000 -t project2
   ```

4. Open [http://localhost:8000](http://localhost:8000).

HR login for `manage.php`: **`admin` / `admin`**. More accounts and troubleshooting are in [project2/README.md](project2/README.md).

## Features across both projects

- English / Vietnamese language switch, dark mode and five text sizes, all without JavaScript. Project 1 switches with CSS only. Project 2 saves the choice in cookies, so it stays the same on every page, and PHP (`includes/lang.php`) prints each page in the chosen language.
- Responsive layout for desktop, tablet and phone.
- Accessibility: skip link, form labels, visible keyboard focus, ARIA attributes, support for reduced motion.
- Project 2 adds:
  - jobs read from the database;
  - server-side validation of the application form;
  - EOI storage with New / Current / Final status;
  - an HR management page;
  - password hashing, CSRF tokens and a 10-minute lockout after 5 wrong passwords.

## Requirements by project

| Requirement | Where |
| --- | --- |
| Project 1 static pages and CSS | `project1/*.html`, `project1/styles.css` |
| Header, menu and footer as `.inc` files | `project2/header.inc`, `nav.inc`, `footer.inc` |
| Database settings | `project2/settings.php` |
| EOI table and processing | `project2/process_eoi.php`, `project2/database/eoi_helpers.php` |
| Jobs from the database | `project2/jobs.php`, `project2/database/jobs_helpers.php` |
| HR management queries | `project2/manage.php` |
| About page from the database | `project2/about.php`, `project2/database/about_helpers.php` |

## License

MIT. See [project1/LICENSE](project1/LICENSE).
