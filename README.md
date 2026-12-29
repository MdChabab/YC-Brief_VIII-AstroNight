# AstroNight

AstroNight is a web application for an associative astronomical observatory that organizes weekly observation sessions. It aims to centralize the session schedule and make session management easier.

## Project scope

This project starts with a complete CRUD module for **sessions (séances)**, built in procedural PHP with PDO.

- List sessions
- Create a session
- Edit a session
- Delete a session with confirmation
- Validate submitted data on the server
- Use prepared SQL statements and safely escape displayed data

The mentor guide proposes extending the application later with activity types and tags.

## Tech stack

- PHP 8.3 with Apache
- MySQL 8
- PDO (`pdo_mysql`)
- Docker Compose
- phpMyAdmin (database inspection)

## Project structure

```text
astronight/
├── Dockerfile
├── docker-compose.yml
├── .gitignore
├── README.md
├── AstroNight_ERD.png
├── database/
│  ├── 01_schema.sql
│  └── 02_seed.sql
└── src/
   ├── assets/
   │  └── database.php
   │  └── database.php
   ├── config/
   │  └── database.php
   └── seances/
      ├── index.php
      ├── create.php
      ├── edit.php
      ├── delete.php
      ├── _form.php
      └── _validation.php
```

## Setup

1. Make your own `.env`.
2. Make sure Docker Desktop is running.
3. Start the containers:

   ```bash
   docker compose up -d --build
   ```

4. Open the application:

   - App: http://localhost:8080
   - phpMyAdmin: http://localhost:8081

5. Check that the `astronight` database contains the expected tables and seed data.

## Database initialization

The `database/` directory is mounted into MySQL's initialization directory. Its `.sql` files are executed alphabetically when the database volume is first created.

- `schema.sql`: database structure (tables, columns and constraints).
- `seed.sql`: initial test records.

No `init.sql` file is required with this setup. If you change initialization scripts after the MySQL volume has already been created, they will not run automatically again. To recreate the database from scratch:

```bash
docker compose down -v
docker compose up -d --build
```

**Warning:** `docker compose down -v` deletes the database volume and its stored data.

## Development notes

- Keep the PDO connection centralized in `src/config/database.php`.
- Use prepared statements for queries containing user input.
- Escape displayed values with `htmlspecialchars()`.
- Validate data on the server, even when HTML validation is present.
- Use POST for destructive actions such as deleting a session.
