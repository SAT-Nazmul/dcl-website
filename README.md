# Dev Consultancy Limited

Public website and staff admin for Dev Consultancy Limited. One Laravel application renders both areas with Blade. Docker runs PHP and MySQL. Nothing else needs to be installed on the host.

## Requirements

- Docker, with Docker Compose
- Git

PHP, Composer, and MySQL run inside Docker. Do not install them on the host for this project.

## First install

Clone the repository and start the stack from this directory:

```sh
git clone git@github.com:SAT-Nazmul/dcl-website.git
cd dcl-website
docker compose up --build
```

The first start builds the PHP image and creates a new MySQL volume. Wait until the app log says the server is running:

```text
INFO  Server running on [http://0.0.0.0:8000].
```

Leave that terminal open. The site is then available on the host.

On that first start the app container does this by itself:

1. Runs `composer install` when `vendor` is missing.
2. Copies `.env.example` to `.env` when `.env` is missing.
3. Generates `APP_KEY` when `.env` has no `base64:` key.
4. Creates the `public/storage` link when it is missing.
5. Runs `php artisan migrate --force`.

Migration creates the tables. It does not load the staff account or the site content. Do that once, in a second terminal, after the server is up:

```sh
docker compose run --rm app php artisan db:seed
```

Seed once. Do not add `db:seed` to container startup. Seeding again updates site copy and would overwrite text that staff have edited. A later seed still does not change an existing admin password. It may refresh the admin name and the `super-admin` role.

## Open the site

| What | Address |
| --- | --- |
| Public site | http://127.0.0.1:8001 |
| Staff sign-in | http://127.0.0.1:8001/admin/login |
| Health | http://127.0.0.1:8001/health |
| phpMyAdmin | http://127.0.0.1:8081 |

Health should report service `dcl-website`, status `ok`, and database `ok`.

After the one-time seed, sign in with:

- Email: `admin@dcl.local`
- Password: `dcl-local-admin`

That password is only for `APP_ENV=local` or `testing`, and only when `ADMIN_SEED_PASSWORD` is empty. Any other environment refuses to create the admin until `ADMIN_SEED_PASSWORD` is set. Set that variable in the environment before the first seed. Do not commit it.

A staff session lasts 12 hours (`SESSION_LIFETIME=720`).

## What migration and seed create

`php artisan migrate` builds the schema: users, sessions, clients, services, blogs, enquiries, settings, and the email reminder tables. The reminder migration also inserts the starter template and the four rules when the template table is empty:

- Licence expiry
- Trade License expiry, 15, 7, and 0 days before, at 10:00
- VAT return, 7 and 3 days before
- Income tax return, 30 and 7 days before
- General notice, manual send

`php artisan db:seed` then loads permissions, roles, the local admin, published services, blog categories, and the site settings. Enquiry notification stays off. An enquiry is always saved. Mail is sent only after a staff member turns the notice on and sets an address.

## Everyday commands

Run these from this directory.

Check which migrations have run:

```sh
docker compose exec app php artisan migrate:status
```

Apply new migrations. The running container already does this on startup. Use this when you add a migration without restarting:

```sh
docker compose exec app php artisan migrate
```

Seed again only when you mean to refresh the seeded site records. An existing admin password stays as it is:

```sh
docker compose exec app php artisan db:seed
```

Follow the app log:

```sh
docker compose logs -f app
```

Stop the stack. This keeps the database volume:

```sh
docker compose down
```

Start it again later. Migration runs again and only applies new files. Do not seed again unless you intend to refresh seeded content:

```sh
docker compose up
```

Delete the local database as well. The next start migrates an empty database, and you seed once more:

```sh
docker compose down -v
```

## Tests

```sh
docker compose exec app php artisan test
```

Tests use an in-memory SQLite database. They do not touch the MySQL data on port `3307`.

## Local database

Compose creates a database that is only for this machine.

| Setting | Value |
| --- | --- |
| Host port | `3307` |
| Database | `dcl_website` |
| User | `dcl` |
| Password | `dcl` |
| Root password | `root` |

Inside the app container the host name is `mysql` and the port is `3306`. From the host machine, clients such as a desktop MySQL tool use `127.0.0.1` and port `3307`. phpMyAdmin is bound to `127.0.0.1:8081`.

These passwords are local defaults. They are not production credentials.

## Mail and reminders

`MAIL_MAILER=log` writes messages to the Laravel log instead of sending them. Do not put SMTP passwords in the repository. Set `MAIL_*` in the environment when a real mailbox is ready.

Automatic reminders are registered hourly as `reminders:send`. The container does not start the scheduler. For local automatic sending, run this in another terminal and leave it open:

```sh
docker compose exec app php artisan schedule:work
```

Send due reminders once by hand:

```sh
docker compose exec app php artisan reminders:send
```

## Project layout

```text
app/Http/Controllers/Frontend    public pages
app/Http/Controllers/Backend     staff pages
app/Http/Controllers/Auth        login and logout
resources/views/frontend         public Blade views
resources/views/backend          staff Blade views
resources/views/auth             sign-in
resources/views/layouts          public and staff layouts
public/frontend                  public CSS and small scripts
public/backend                   admin CSS
public/vendor/bootstrap          Bootstrap 5, loaded before the DCL stylesheets
routes/web.php                   public pages and health
routes/admin.php                 staff pages under /admin
database/migrations              schema
database/seeders                 one-time local content
docker-compose.yml               MySQL, app, and phpMyAdmin
```

Bootstrap supplies layout structure. The DCL stylesheets keep the navy, rose, and white-card look.

## Ports

This stack uses its own ports so it can run beside another local project.

| Service | Host |
| --- | --- |
| App | `8001` |
| MySQL | `3307` |
| phpMyAdmin | `127.0.0.1:8081` |

The Compose project name is `dcl-website`. Its database volume is separate.
