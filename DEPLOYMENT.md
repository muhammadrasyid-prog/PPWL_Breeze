# Deployment with Docker Compose

These steps follow section B of the course module. The Compose project name
defaults to `portfolio`; set `COMPOSE_PROJECT_NAME` in the server `.env` to a
unique value if the server is shared.

## Prepare the server

1. Clone the GitLab repository on the server using a read-only deploy key.
   Never add SSH passwords, private keys, or the server credentials printed in
   the course PDF to Git.
2. Create the server `.env` before running Compose:

   ```sh
   cp .env.example .env
   chmod 600 .env
   ```

3. Generate an application key on the laptop with `php artisan key:generate
   --show`, then set the server `.env` values. Keep the generated key private
   and unchanged on later deployments:

   ```dotenv
   APP_ENV=production
   APP_KEY=base64:PASTE_THE_GENERATED_KEY_HERE
   APP_DEBUG=false
   APP_URL=http://SERVER_IP:8012
   DB_CONNECTION=mariadb
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=portfolio_db
   DB_USERNAME=portfolio_user
   DB_PASSWORD=SET_A_UNIQUE_STRONG_PASSWORD
   DB_ROOT_PASSWORD=SET_A_DIFFERENT_STRONG_PASSWORD
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   COMPOSE_PROJECT_NAME=portfolio-UNIQUE_SUFFIX
   ```

   Replace every placeholder before starting Compose. The database initializes
   these credentials only when its data volume is empty; changing a password
   later in `.env` does not update the existing MariaDB user.

4. Open the selected application port in the server firewall. This module uses
   plain HTTP on port 8012 for a classroom deployment; do not use it to protect
   real credentials on a public production site without adding HTTPS.

## First deploy

Run these commands from the cloned project directory, after the `.env` is
ready:

```sh
docker compose up -d --build
docker compose ps
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan optimize
docker compose exec -u www-data app php artisan tinker
```

In Tinker, create the initial administrator with a new password. Replace the
example email and password before entering the commands:

```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'your-admin@example.com';
$user->password = Illuminate\Support\Facades\Hash::make('REPLACE_WITH_A_LONG_UNIQUE_PASSWORD');
$user->role = 'admin';
$user->save();
```

Do not run `docker compose down -v`; it deletes the database and uploaded-file
volumes. The `DatabaseSeeder` is for development data; avoid running it on
production because the post seeder truncates the posts table. The seeder does
not create an admin account; use the Tinker steps above.

## Verify and update

Verify the homepage, admin login, project create/update, project images,
`/projects`, `/api/projects`, contact form, queue logs, and a 404 response.
Check the `.env` URL returns 404 and confirm `APP_DEBUG=false`.

For an update, back up the database first, then run:

```sh
git pull
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan optimize
docker image prune -f
```

Do not regenerate `APP_KEY` during updates. Inspect `docker compose ps` and
container logs if the app, queue, or database is unhealthy.
