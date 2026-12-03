# Laravel on Laravel Cloud

A minimal Laravel 13 app, configured the way you'd run it in production.

This is a starter app for [Laravel Cloud](https://cloud.laravel.com). It has three pages:

- **Home**: what's running and how it's started.
- **Performance**: request time, memory, uptime and, once attached, live database and cache round trips.
- **Resources**: a copy-and-paste prompt to deploy your own copy, plus the Laravel Cloud docs for Laravel.

The app itself doesn't do much on purpose. Swap in your own code and deploy it the same way.

## Deploy with the Laravel Cloud MCP

1. Click **Use this template** on GitHub to create your own copy of this repository.
2. Connect the [Laravel Cloud MCP server](https://laravel.com/cloud/docs/mcp-server) to your agent. In Claude Code:

   ```sh
   claude mcp add --transport http laravel-cloud https://cloud.laravel.com/mcp
   ```

3. Paste this prompt, with your GitHub username filled in:

```text
Deploy my copy of the Laravel starter to Laravel Cloud using the Laravel Cloud MCP.

Repository: <your-github-username>/laravel-cloud-laravel (branch main)

1. List my Laravel Cloud organizations. If there is more than one, ask me which to use.
2. Create an application named "laravel-cloud-laravel" from the repository, in the region closest to me (ask if you are unsure). Keep the build and start commands Laravel Cloud pre-fills.
3. Ask me whether I also want a database and cache. If I do, create a Serverless Postgres database and a Laravel Valkey cache in the same region, smallest sizes with hibernation on, and attach both to the environment. If I add the database, also turn on the scheduler for the app instance and add one queue worker (`php artisan queue:work`), so the Performance tab can show jobs and scheduled tasks.
4. Deploy, follow the deployment until it finishes, and give me the URL. If it fails, read the deployment logs and tell me what went wrong.
```

## Deploy from the dashboard

1. In Laravel Cloud, click **New application** and choose your copy of this repository.
2. Keep the build and start commands Laravel Cloud pre-fills.
3. Optionally attach a Serverless Postgres database and a Valkey cache.
4. Click **Deploy**.

## How it runs on Laravel Cloud

| | |
|---|---|
| Build | `composer install --no-dev --optimize-autoloader` |
| Start | `managed by Laravel Cloud (Nginx + PHP-FPM)` |
| Health check | `/up` |
| Listens on | `$PORT`, all interfaces (IPv4 and IPv6) |
| Database | optional, read from the variables Cloud injects when you attach one |
| Cache | optional, read from the variables Cloud injects when you attach one |

Without a database or cache the app still runs; the Performance page shows them as "not attached".

## Run it locally

```sh
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve
```

## Learn more

- [Laravel Cloud MCP](https://laravel.com/cloud/docs/mcp-server): connect Claude, Cursor or any MCP client
- [Laravel deploy guide](https://laravel.com/cloud/docs/deploy-guides/laravel): how Cloud builds, starts and configures this app
- [PHP runtime](https://laravel.com/cloud/docs/runtimes#php): supported versions and how Cloud detects them
- [Base image](https://laravel.com/cloud/docs/base-images#php): system packages available at build and run time
- [Build add-ons](https://laravel.com/cloud/docs/build-add-ons): extra packages such as ffmpeg or imagemagick
- [Databases & caches](https://laravel.com/cloud/docs/resources/databases/postgres): Serverless Postgres, MySQL and Valkey

## License

MIT
