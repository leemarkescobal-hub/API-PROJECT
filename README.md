# TURISTA

The PHP pages are the presentation layer. Their browser requests go to a
separate FastAPI service, which owns the REST API and stores data in MariaDB.
You can run MariaDB through XAMPP or use the full Docker Desktop stack below.

## Run the full system with Docker Desktop

Docker Desktop and Docker Compose run the PHP site, FastAPI service, and
MariaDB together. You do not need to start Apache or MySQL in XAMPP for this
Docker setup.

To open the system:

1. Start Docker Desktop and wait until it says the Docker engine is running.
2. Open a terminal in the project directory (`C:\xampp\htdocs\API`).
3. Start the system (the first run builds the images):

```powershell
docker compose up --build -d
```

4. Confirm the containers are running:

```powershell
docker compose ps
```

The `api` and `db` services should show as healthy. You can also see them in
Docker Desktop under **Containers**.

5. Open the system in your browser: [http://localhost:8080/API/](http://localhost:8080/API/)
6. To view FastAPI and its endpoints, open [http://localhost:8001/docs](http://localhost:8001/docs).

Docker MariaDB stores its data in the `turista_db_data` volume. The stack uses
local-development passwords by default; set `TURISTA_DB_PASSWORD` and
`MARIADB_ROOT_PASSWORD` in a `.env` file before using it beyond local
development.

To stop the containers without deleting the database volume:

```powershell
docker compose down
```

Do not use `docker compose down -v` unless you intend to delete the Docker
database. The existing XAMPP database is separate and is not modified by these
commands.

## Run locally on Windows

Start **Apache** and **MySQL** in the XAMPP Control Panel. In phpMyAdmin, create
the database by running:

```sql
CREATE DATABASE turista_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

From the project directory, create and activate a virtual environment, then
install the API dependencies:

```powershell
py -m venv .venv
.\.venv\Scripts\Activate.ps1
pip install -r api\requirements.txt
```

Configure the connection in that same PowerShell window. These defaults match
a typical local XAMPP installation with MariaDB's `root` account and no
password; set `TURISTA_DB_PASSWORD` if your local account has a password:

```powershell
$env:TURISTA_DB_HOST = "127.0.0.1"
$env:TURISTA_DB_PORT = "3306"
$env:TURISTA_DB_USER = "root"
$env:TURISTA_DB_NAME = "turista_api"
# Optional when the MariaDB account has a password:
# $env:TURISTA_DB_PASSWORD = "your-local-password"
```

For uploads near the API's 24 MB request limit, make sure MariaDB's
`max_allowed_packet` is at least `32M` in XAMPP's `my.ini`, then restart MySQL.

For a fresh MariaDB setup, no migration is needed. The API creates its tables
in the selected MariaDB database when it starts; the existing SQLite file is
left untouched.

To copy existing SQLite records into MariaDB instead, run this before starting
the API:

```powershell
py api\migrate_sqlite_to_mariadb.py
```

The migration stops if the MariaDB tables already contain data. It copies
owners, guest records, officers, and sessions, and leaves the SQLite source
untouched at `%USERPROFILE%\.turista\turista.sqlite3`. If you are starting
with no existing SQLite data, skip the migration command.

Start the API:

```powershell
uvicorn main:app --app-dir api --reload --host 127.0.0.1 --port 8001
```

Serve the project directory through XAMPP and open `http://localhost/API/`.
The browser adapter uses `http://<page-host>:8001/api/v1` by default. To use a
different API host, define `window.TURISTA_API_BASE` before loading
`assets/js/turista-store.js`.

There is no default officer account. Create the first administrator at
`http://localhost/API/officer-signup.php` by entering the administrator's name,
work email, and a password of at least 12 characters. This one-time setup is
disabled after the account is created; sign in afterward at
`http://localhost/API/officer-login.php` with the email and password you chose.
If setup reports that it has already been completed, the submitted details
were not saved; use the existing administrator's credentials instead. There is
no default password or built-in password reset. The administrator can create
additional officer accounts from the dashboard.
The SQLite source database is kept outside the XAMPP-served project directory.

## Configuration

| Environment variable | Purpose |
| --- | --- |
| `TURISTA_DB_HOST` | MariaDB host; defaults to `127.0.0.1`. |
| `TURISTA_DB_PORT` | MariaDB port; defaults to `3306`. |
| `TURISTA_DB_USER` | MariaDB user; defaults to `root` for local XAMPP development. |
| `TURISTA_DB_PASSWORD` | MariaDB password; defaults to empty for a default local XAMPP setup. |
| `TURISTA_DB_NAME` | MariaDB database; defaults to `turista_api`. |
| `TURISTA_SQLITE_SOURCE` | SQLite file to migrate; defaults to `%USERPROFILE%\.turista\turista.sqlite3` on Windows. |
| `TURISTA_CORS_ORIGINS` | Comma-separated exact browser origins for deployment. Development allows localhost and 127.0.0.1. |
| `TURISTA_COOKIE_SECURE` | Set to `true` when the API is served over HTTPS. |

For production, set the exact frontend origin in `TURISTA_CORS_ORIGINS`, use
HTTPS, and enable secure cookies. Do not expose the initial officer setup
route through a public deployment before creating the first administrator.

## API

The interactive API reference is available at `http://localhost:8001/docs`.
Main resources are:

- `POST /api/v1/auth/owners/register` and `/api/v1/auth/owners/login`
- `GET` / `PUT /api/v1/owners/me`
- `GET`, `POST`, `PUT`, and `DELETE /api/v1/owners/me/guest-records`
- `GET /api/v1/municipal/properties` and `PATCH /api/v1/municipal/properties/{property_id}/review`
- `GET`, `POST`, and `DELETE /api/v1/officers`
- `GET /api/v1/properties/{property_id}/documents/{document_type}`
- `GET /api/v1/public/summary` and `/api/v1/public/properties`
- `GET /api/v1/health`

Authentication uses an HttpOnly cookie. State-changing authenticated requests
require the CSRF token returned by the sign-in and current-user endpoints.

Run the API workflow tests with:

```powershell
pip install -r api\requirements-test.txt
py -m unittest discover -s api -p "test_*.py" -v
```
