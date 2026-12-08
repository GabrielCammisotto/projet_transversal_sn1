---
icon: lucide/package-plus
---

# Installation

Run the commands from the repository root. You need a running MariaDB server and client, plus PHP 8 or later with the CLI, sessions, ctype and the PDO MySQL driver. Run `php -v` and `php -m` to check your PHP installation.

## Create the local database

The dump includes the schema, words, difficulties, accounts and game history. **Import it into a fresh database.** It drops and recreates the five game tables. If you already have a database called `pendu`, use a different name for this installation and set that name in the PHP connection.

Start the MariaDB client from the repository root with an account that can create a database, for example `mariadb -u root -p`. At the MariaDB prompt, run:

```sql
CREATE DATABASE pendu CHARACTER SET utf8mb4;
USE pendu;
SOURCE db/database.sql;
SELECT w.word, d.name FROM words AS w JOIN difficulties AS d ON d.id = w.difficulty_id LIMIT 5;
```

The query should return playable words and their difficulty names. In `src/config.php`, set the PDO connection's host, database name, username and password to match your local MariaDB account. The application reads these values on every page.

## Start the game

```sh
php -S 127.0.0.1:8000 -t src
```

Open [the local game](http://127.0.0.1:8000). Choose **login → S’inscrire** to create a player account. Use at least eight characters with an uppercase letter, a digit and a special character such as `!`. On this branch, successful registration redirects to the missing `connection.php` page. Open [the login page](http://127.0.0.1:8000/login.php) and sign in with the account you just created. Choose **Play** under a difficulty to see the first board.

## Preview the documentation

With uv installed, run the preview on port 8001 so it can sit alongside the game:

```sh
uvx zensical serve --dev-addr 127.0.0.1:8001
```

Open [the local documentation](http://127.0.0.1:8001). To generate the static site in `site/`, run `uvx zensical build`. Both commands use `zensical.toml` and the Markdown pages in `docs/`. They work independently of PHP and MariaDB.

## Run with Nix

On a checkout that includes the project's `flake.nix` (available on the `nix` branch), enable Nix flakes and use these commands from the repository root. The game still needs the database setup above.

| Command | Local server |
| --- | --- |
| `nix run` | PHP game on port 8000 |
| `nix run .#docs` | Zensical preview on port 8001 |
