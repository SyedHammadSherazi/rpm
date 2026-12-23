# AGENTS.md

<!-- handoff:learnings:begin -->
## Session Learnings (auto-updated by handoff)

### Implicit Rules
- Stack: Laravel 12, PHP 8.2, MySQL 127.0.0.1:3306 (XAMPP), Tailwind 3 via Vite, Breeze auth scaffold
- Env: DB_DATABASE=rpm_spare_parts, DB_USERNAME=root, APP_URL=http://127.0.0.1:8001, APP_NAME=RPM - Road Parts Market; never print DB_PASSWORD
- Tests phpunit.xml uses sqlite :memory: — safe for RefreshDatabase
- Admin account: admin@admin.com / admin@12345 seeded plaintext in DatabaseSeeder — change before deploy
- Admin routes prefix /admin, names admin.*; bike-models param name bikeModel
- Public routes names store.*; store.bike uses route-model binding on BikeModel
- Views: admin pages extend admin.layout; store pages extend store.layout; Tailwind classes need npm run build after new classes
- Migrations use 2026_12_22_* timestamps
- Prices in $; no git repo in project

<!-- handoff:learnings:end -->
