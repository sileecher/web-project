# Climate Action & Participation Map

A 5–7 page PHP/MySQL project for CENG361 – Web Programming. It lets community members discover and join climate events, while admins moderate events, users, comments, and a climate quiz.

## Tech Stack
- PHP 8 (no framework)
- MySQL/MariaDB
- HTML5, CSS3
- Vanilla JavaScript + Leaflet via CDN

## Setup
1. Import the database schema and seed data:
   ```sql
   SOURCE sql/schema.sql;
   ```
2. Configure DB credentials in `includes/config.php`.
3. Serve the project root so `/assets` and `/public` are reachable (e.g., `php -S localhost:8000 -t .`). The default `BASE_URL` in `includes/config.php` is `/web-project/climate-action-map`.
4. Login with the seeded admin: `admin@example.com / admin123`.
5. (Optional) Import fresh climate events by running `php scripts/fetch_events.php` from the project root.

## Pages
- `public/index.php` – Landing page with stats and featured events.
- `public/events.php` – Map + list of approved events.
- `public/event_detail.php` – Event info, participants, comments, and join button with capacity enforcement.
- `public/login.php`, `public/register.php`, `public/logout.php` – Auth flows.
- `public/dashboard.php` – User profile summary, joined events, propose new event.
- `public/profile_edit.php` – Update profile info.
- `public/quiz.php` – Answer climate quiz questions and see scoring.
- Admin area under `public/admin/` for events, users, comments, and quiz questions.

## Notes
- Passwords are hashed with `password_hash()` and verified with `password_verify()`.
- Event joining uses a transaction and unique constraint to prevent overbooking and duplicates.
- New events start as `pending` until an admin approves them.
