# Library Management System

A PHP and MySQL web application for managing a library's books and users.

## Features

- Book and user listing interfaces
- CRUD-oriented PHP endpoints and pages
- MySQL database connectivity
- Basic CSS styling

> Feature descriptions are based on the repository structure. Verify each workflow in the running application before treating it as production-ready.

## Technology stack

- PHP 8.x with MySQLi
- MySQL or MariaDB
- HTML/CSS
- JavaScript (where used by the interface)

## Getting started

### Requirements

- PHP 8.x with the MySQLi extension
- MySQL or MariaDB
- A local web server such as Apache (XAMPP, WAMP, or LAMP)

### Setup

1. Clone the repository.
2. Place the project in your web server's document root.
3. Create a MySQL database named `biblio`.
4. Configure the database environment variables described below.
5. Start Apache and MySQL.
6. Open the project through your local server URL.

### Database configuration

The application reads these environment variables:

| Variable | Purpose | Development default |
|---|---|---|
| `DB_HOST` | MySQL host | `localhost` |
| `DB_USER` | MySQL username | `root` |
| `DB_PASSWORD` | MySQL password | Empty |
| `DB_NAME` | Database name | `biblio` |
| `APP_ENV` | Runtime environment | `development` |

The defaults are intended only for local development. In production, set `APP_ENV=production` and provide all four database variables, including a non-empty password. Configure these variables in your web server or hosting platform; do not commit credentials or rely on a publicly accessible `.env` file.

Connection failures are logged on the server and return a generic HTTP 500 response instead of exposing database host, username, or driver details.

### Security notes

- Use prepared statements for SQL queries.
- Validate input on the server before using it.
- Enforce authentication and authorization on every write operation.
- Keep production error display disabled and review server logs privately.

## Project structure

```text
.
├── api.php
├── books.php
├── config.php
├── crud/
├── index.php
├── list-books.php
├── list-users.php
├── styles.css
└── users.php
```

## Development

Run the application through Apache/PHP rather than opening PHP files directly in a browser. Test book and user workflows against a disposable development database.

## Roadmap

- [ ] Add automated PHP tests
- [ ] Add server-side validation and authorization
- [ ] Document database schema and screenshots
- [ ] Verify deployment configuration in a production-like environment

## License

No license is currently specified. Contact the repository owner before reusing this project.
