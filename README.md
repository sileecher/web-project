# Climate Action & Participation Map

This repository hosts a PHP/MySQL web project for the CENG361 – Web Programming course. It implements a climate action platform where community members can browse, join, and discuss local events, while admins moderate events, users, comments, and quiz content.

The application lives in the `climate-action-map/` directory. Key technologies are HTML5, CSS3, vanilla JavaScript (with Leaflet via CDN), PHP (no framework), and MySQL/MariaDB for persistence.

## Quick start
1. Import the SQL schema and seed data:
   ```sql
   SOURCE climate-action-map/sql/schema.sql;
   ```
2. Copy `climate-action-map/includes/config.php` and set your database credentials.
3. Serve the `climate-action-map` folder (e.g., `php -S localhost:8000 -t climate-action-map`).
4. Log in with the seeded admin credentials `admin@example.com / admin123` to manage events, users, comments, and quiz questions.

## Project structure
- `climate-action-map/public/` – public pages, dashboard, quiz, and admin area.
- `climate-action-map/includes/` – shared DB connection, auth helpers, and layout includes.
- `climate-action-map/assets/` – CSS and JavaScript for styling, maps, and quiz UX.
- `climate-action-map/sql/` – database schema and seed data.

See `climate-action-map/README.md` for detailed page-by-page notes.
