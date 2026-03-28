# Portfolio Website

A personal portfolio website showcasing custom PHP development, responsive design, and modern UI structure.

built with PHP and Composer, structured for clean separation between the public web root, application source code, and runtime storage.

## Project structure

```text
project-root/
├── public_html/        # Public web root (index.php, assets, routes, views)
├── src/                # Application source code / business logic
├── storage/            # Logs, cache, uploads, temporary/runtime files
├── .env.example        # Example environment variables
├── composer.json       # PHP dependencies and autoload configuration
└── composer.lock       # Locked dependency versions
```

## Requirements

- PHP 8.1+ recommended
- Composer
- Web server (Apache / Nginx / local PHP server)
- Writable `storage/` directory

## Installation

```bash
composer install
cp .env.example .env
```

Then update `.env` with your local configuration.

## Run locally

If `public_html` is your web root, point your local server to that folder.

For a quick local PHP server:

```bash
php -S localhost:8000 -t public_html
```

Then open:

```text
http://localhost:8000
```

## Environment

Use `.env` for values such as:

- app environment
- app URL
- database credentials
- mail / API keys
- debug flags

Do **not** commit your real `.env` file.

## Notes

Recommended to commit:

- `public_html/`
- `src/`
- `.env.example`
- `composer.json`
- `composer.lock`

Usually do **not** commit:

- real `.env`
- runtime files inside `storage/`
- logs / cache / uploaded files
- vendor files (unless you have a special reason)

## Suggested `.gitignore`

```gitignore
/.env
/vendor/
/storage/*
!/storage/.gitignore
```

## Deployment

In production:

1. Upload the project
2. Run `composer install --no-dev --optimize-autoloader`
3. Point the domain / vhost to `public_html`
4. Make sure `storage/` is writable
5. Set production values in `.env`
