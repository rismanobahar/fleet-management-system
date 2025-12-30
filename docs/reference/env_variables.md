## Purpose

Provide clear documentation for the environment variables used by this application (`.env`). This file explains each variable's purpose, whether it is required, safe example values (placeholders only), and quick setup commands for local development and production.

---

## How to use

- Copy `.env.example` to `.env` and fill the values for your environment.
- Never commit sensitive values (API keys, passwords, secrets) to the repository.
- Use secrets management in CI/CD or cloud providers for production values.
- After updating `.env`, run:

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
```

---

## Common environment variables

| Name | Required | Default / Example | Description |
|------|----------|-------------------|-------------|
| APP_NAME | yes | "Fleet Management" | Friendly application name |
| APP_ENV | yes | `local` | `local|staging|production` |
| APP_KEY | yes | `base64:...` | Application encryption key (run `php artisan key:generate`) |
| APP_DEBUG | no | `true` (local) / `false` (prod) | Enable debug detailed errors |
| APP_URL | yes | `http://localhost` | App base URL |
| FRONTEND_URL | no | `http://localhost:3000` | Separate frontend URL (optional) |
| DB_CONNECTION | yes | `sqlite` | `sqlite|mysql|pgsql|sqlsrv` |
| DB_HOST | depends | `127.0.0.1` | Database host (for non-sqlite drivers) |
| DB_PORT | depends | `3306` / `1433` / `5432` | DB port |
| DB_DATABASE | depends | `database.sqlite` or DB name | Database name / sqlite file path |
| DB_USERNAME | depends | `root` | DB username |
| DB_PASSWORD | depends | (secret) | DB password |
| CACHE_STORE | no | `file` | Cache driver (`file|redis|database|...`) |
| QUEUE_CONNECTION | no | `database` | Queue driver (`sync|database|redis|...`) |
| FILESYSTEM_DISK | no | `local` | Default filesystem disk (`local|public|s3`) |
| AWS_ACCESS_KEY_ID / AWS_SECRET_ACCESS_KEY / AWS_DEFAULT_REGION / AWS_BUCKET | only if using S3 | (placeholders) | AWS S3 credentials (if `FILESYSTEM_DISK=s3`) |
| MAIL_MAILER | no | `log` | `smtp|postmark|ses|log|array|...` |
| MAIL_HOST / MAIL_PORT / MAIL_USERNAME / MAIL_PASSWORD / MAIL_FROM_ADDRESS / MAIL_FROM_NAME | depends | examples | Mail SMTP settings or provider API keys |
| LOG_CHANNEL | no | `stack` | Logging channel |
| LOG_LEVEL | no | `debug` | Logging level in prod use `info|warning|error` |
| SANCTUM_STATEFUL_DOMAINS / SANCTUM_TOKEN_PREFIX | only if using Sanctum | (see doc) | Sanctum config for SPA auth |
| REDIS_HOST / REDIS_PASSWORD / REDIS_PORT / REDIS_DB / REDIS_CACHE_DB | only if using Redis | default values | Redis connection details |
| SESSION_DRIVER | no | `file` | `file|cookie|database|redis|...` |

> Tip: search the codebase for `env('...')` to discover additional project-specific environment variables.

---

## Example `.env` (safe placeholders)

```env
APP_NAME="Fleet Management"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost
FRONTEND_URL=http://localhost:3000

# Database (sqlite example)
DB_CONNECTION=sqlite
DB_DATABASE=./database/database.sqlite

# Mail
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="Fleet Management"

# Queue / Cache
QUEUE_CONNECTION=database
CACHE_STORE=file
SESSION_DRIVER=file

# Filesystem (S3 example placeholders)
FILESYSTEM_DISK=local
#FILESYSTEM_DISK=s3
#AWS_ACCESS_KEY_ID=your_aws_key
#AWS_SECRET_ACCESS_KEY=your_aws_secret
#AWS_DEFAULT_REGION=us-east-1
#AWS_BUCKET=your-bucket

# Redis (if used)
#REDIS_HOST=127.0.0.1
#REDIS_PASSWORD=null
#REDIS_PORT=6379

# Logging
LOG_CHANNEL=stack
LOG_LEVEL=debug

# Security / Auth (Sanctum)
#SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000
#SANCTUM_TOKEN_PREFIX=
```

---

## Security & best practices

- Keep real secrets out of the repo. Use a `.env.example` for placeholders only.
- For production, inject secrets via your deployment pipeline (Azure Key Vault, AWS Secrets Manager, GitHub Actions secrets, etc.).
- Run `php artisan config:cache` in production when using environment variables from cached config.

---

## Troubleshooting

- If you see `APP_KEY` errors, run `php artisan key:generate`.
- If you encounter `Target class [role] does not exist` related to middleware, ensure the `role` middleware alias is registered (in `app/Http/Kernel.php` or via router alias) or use the full middleware class string `\Spatie\Permission\Middleware\RoleMiddleware::class. See `routes/web.php` for usage.

---

If you'd like, I can generate a curated `.env.example` from these values and add it to the repo, or list every `env('...')` occurrence and produce a complete table documenting them. Let me know which you prefer.
