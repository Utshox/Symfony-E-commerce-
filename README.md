# Symfony E-commerce Demo

This repository is a minimal, ready-to-run Symfony e-commerce demo intended for portfolio and demonstration use. It contains a Product entity, product listing and detail pages, a session-backed cart service, fixtures to seed demo products, a Doctrine migration, basic Docker support, and a GitHub Actions CI workflow.

License: MIT

---

Requirements
- PHP 8.1 CLI available on PATH (or use Docker)
- Composer (v2+) available on PATH (or use Docker)
- Git
- Optional: Docker & Docker Compose (for containerized dev)
- Optional: GitHub CLI (gh) if you want to use the provided repo creation scripts

Project layout highlights
- public/ - front controller (index.php)
- src/Entity/Product.php - Product entity
- src/Controller - controllers for product listing and cart
- src/Service/CartService.php - session-backed cart
- templates/ - Twig templates used by controllers
- migrations/ - Doctrine migration that creates product table
- src/DataFixtures/AppFixtures.php - demo product fixtures
- docker-compose.yml, Dockerfile, nginx.conf - Docker dev setup
- .github/workflows/ci.yml - GitHub Actions CI workflow
- scripts/ - helper scripts to create and push GitHub repo

Important file to create locally
Create a file named `.env.local` in the project root with the following exact contents. This file should NOT be committed to the repository (it is included in .gitignore).

APP_ENV=dev
APP_DEBUG=1
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"

This configuration uses an SQLite database file located at var/data.db for an immediate zero-configuration local run.

Local setup (native PHP + Composer)
1. Ensure PHP 8.1+ and Composer are installed and available on PATH.
   - Verify: `php -v` and `composer -V`.
2. From the project root, install dependencies:
   - composer install
3. Ensure var/ is writable by your user (the SQLite file will be created there).
4. Create database and apply migrations (SQLite will create the file automatically):
   - php bin/console doctrine:database:create
   - php bin/console doctrine:migrations:migrate --no-interaction
5. Load demo fixtures:
   - php bin/console doctrine:fixtures:load --no-interaction
6. Run the built-in web server:
   - symfony server:start
   or
   - php -S 127.0.0.1:8000 -t public
7. Open http://127.0.0.1:8000/products to browse demo products.

Docker setup (recommended if you prefer not to install PHP locally)
1. Ensure Docker and Docker Compose are installed.
2. Build and start containers:
   - docker-compose up --build -d
3. Install PHP dependencies inside the PHP container and prepare the database:
   - docker-compose exec php composer install
   - docker-compose exec php php bin/console doctrine:database:create
   - docker-compose exec php php bin/console doctrine:migrations:migrate --no-interaction
   - docker-compose exec php php bin/console doctrine:fixtures:load --no-interaction
4. Visit http://localhost:8000/products in your browser.

Publishing to GitHub (one-step with GitHub CLI)
A script is provided to create a GitHub repo from this folder and push the code. It requires gh (GitHub CLI) to be installed and authenticated (run `gh auth login` first).

- Bash / WSL / Linux / macOS:
  - Make the script executable and run:
    chmod +x scripts/create_repo.sh
    ./scripts/create_repo.sh myshop public main

- PowerShell (Windows):
  - From PowerShell run:
    .\scripts\create_repo.ps1 -RepoName myshop -Visibility public -Branch main

Manual publish steps (git)
1. Initialize and commit:
   git init
   git add .
   git commit -m "Initial commit: Symfony e-commerce demo"
2. Create a repository on GitHub (via website or gh CLI) and add remote
   - Using gh CLI: `gh repo create myshop --public --source=. --remote=origin --push`
   - Or manually add remote and push:
     git remote add origin https://github.com/<your-account>/myshop.git
     git branch -M main
     git push -u origin main

CI
- A GitHub Actions workflow is included at .github/workflows/ci.yml. It installs PHP, runs composer install and tries to run PHPUnit if tests are present.

Running tests
- PHPUnit config file phpunit.xml.dist is included. Add tests under the tests/ directory and run:
  composer test

Migrations & Fixtures
- A Doctrine migration file is included in migrations/ to create the product table. If you change entities, generate migrations using:
  php bin/console doctrine:migrations:diff
  php bin/console doctrine:migrations:migrate
- Fixtures can be loaded using the composer script or directly:
  composer fixtures
  or
  php bin/console doctrine:fixtures:load --no-interaction

Troubleshooting
- If `php` is not found: install PHP or use Docker as described above. Popular Windows installers include XAMPP or Chocolatey (`choco install php`). Alternatively use WSL and install php-cli there.
- If composer is not found: install Composer from https://getcomposer.org/
- If ports conflict when using Docker, stop conflicting services or change the mapped ports in docker-compose.yml.

Security and publishing notes
- Do NOT commit `.env.local` or any file containing secrets. The repository includes .gitignore to prevent common mistakes.
- Do not commit the vendor/ directory. CI and Docker builds will install dependencies.

What this demo does and does not include
- Included: product listing, product detail, cart add/remove/show, database migration, fixtures, Docker support, CI workflow
- Not included: user authentication, payment processing, admin UI (EasyAdmin), production-ready security and validation.

Thank you.
