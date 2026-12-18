# Student Semester & Tuition Fee System

A Laravel project: results, tuition fees, eligibility, and next-semester registration, with a dynamic-pages feature that has an SEO preview.

## What you need first

- PHP 8.3 or newer (with the pdo_mysql, mbstring, openssl, fileinfo and zip extensions enabled)
- Composer
- Node.js 20 or newer (comes with npm)
- MySQL 8 (or XAMPP's MySQL/MariaDB)
- Git

## Setup (once)

Run these in Git Bash, inside the folder where you want the project:

    git clone https://github.com/Vichyea/student-tuition-system.git
    cd student-tuition-system
    composer install
    cp .env.example .env
    php artisan key:generate

Create the database (type your MySQL password when asked):

    mysql -u root -p -e "CREATE DATABASE student_tuition_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

Open the `.env` file and set `DB_PASSWORD` to YOUR MySQL password (XAMPP's default is empty). Use double quotes if it contains # or spaces. If MySQL does not run on port 3306 on your computer, change `DB_PORT` too.

Then build the tables, demo data and styles:

    php artisan migrate --seed
    npm install
    npm run build
    php artisan serve

Open http://127.0.0.1:8000 in your browser.

## Demo accounts (local use only)

| Role | Email | Password |
|---|---|---|
| Admin | admin@school.test | admin12345 |
| Student (eligible) | dara@school.test | student12345 |
| Student (payment required) | sopheak@school.test | student12345 |
| Student (not eligible) | srey@school.test | student12345 |
| Student (result pending) | rithy@school.test | student12345 |

## Every day

Get the latest code before you start:

    git pull
    composer install
    npm install
    php artisan migrate
    npm run build

Save your work:

    git add .
    git commit -m "Short message about what you changed"
    git push

## Common problems

- "Vite manifest not found": run `npm run build`.
- "Access denied for user root": the password in `.env` does not match your MySQL password.
- "could not find driver": enable `pdo_mysql` in your php.ini.
- Page looks unstyled: run `npm run build` again.
- Never commit the `.env` file. It holds your own password.
