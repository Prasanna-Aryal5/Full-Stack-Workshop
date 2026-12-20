# LearnHub - Week 4 Part 1 (Connect and CRUD)

## One-time setup
1. In phpMyAdmin, run `sql/04_week4_alter.sql` (adds the `ThumbnailFile` column to `Wp_Resource`).
   (Weeks 3 tables must already exist: `sql/01_schema.sql`, `sql/02_insert_data.sql`.)
2. Open `config.php` and put your password (from your login email) in `$pass`.

## Run on your computer
Terminal 1 (keep it open):
    ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.heraldcollege.edu.np
Terminal 2, inside this folder:
    php -S localhost:8000
Then open http://localhost:8000/db-test.php (should say "Connected"), then http://localhost:8000

## Upload to the server (run again after every change)
    scp -P 50222 -r . <username>@fullstack.heraldcollege.edu.np:~/workshops/week4/

## Login for add / edit / delete
Demo account: `student` / `learnhub123`

## Files
- config.php, connect.php   database login and the single PDO connection ($pdo)
- functions.php             SQL functions, validation, helpers
- index.php, courses.php, materials.php   read (list) pages
- add.php, edit.php, delete.php           create, update, delete
- includes/                 shared header, footer, card, form, login helpers
- uploads/                  image uploads (Part 2); .gitkeep keeps the folder in Git
