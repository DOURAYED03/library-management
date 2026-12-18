# Library Management System

A PHP and MySQL web application for managing a library's books and users.

## Features

- Book and user listing interfaces
- CRUD-oriented PHP endpoints and pages
- MySQL database connectivity
- Basic CSS styling

> Feature descriptions are based on the repository structure. Verify each workflow in the running application before treating it as production-ready.

## Technology stack

- PHP
- MySQL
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
3. Create a MySQL database named `biblio` (or update the application configuration).
4. Configure database connection settings locally.
5. Start Apache and MySQL.
6. Open the project through your local server URL.

### Configuration and security

Do not commit real database credentials. Prefer environment variables or an untracked local configuration file. The current `config.php` contains development-style connection defaults; replace these for your environment and never expose production credentials.

Do not expose database errors or stack traces to end users. Validate and sanitize input, use prepared statements for SQL queries, and enforce authorization on every write operation.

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

GitHub Actions runs PHP syntax checks on every pull request and push to `main`. The workflow validates PHP parsing; it does not replace integration tests against MySQL.

## Roadmap

- [ ] Add a safe example configuration and setup instructions
- [ ] Audit SQL queries and adopt prepared statements consistently
- [ ] Add server-side validation and authorization
- [ ] Add automated tests
- [ ] Document database schema and screenshots

## License

No license is currently specified. Contact the repository owner before reusing this project.
