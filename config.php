<?php
$appEnv = getenv('APP_ENV') ?: 'development';

$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$passwordFromEnv = getenv('DB_PASSWORD');
$password = $passwordFromEnv === false ? '' : $passwordFromEnv;
$dbname = getenv('DB_NAME') ?: 'biblio';

// Never allow the development defaults to silently become production credentials.
if ($appEnv === 'production' && (
    getenv('DB_HOST') === false ||
    getenv('DB_USER') === false ||
    $password === '' ||
    getenv('DB_NAME') === false
)) {
    error_log('Database configuration is incomplete for production.');
    http_response_code(500);
    exit('Database configuration unavailable.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    // Keep connection details in server logs, never in the HTTP response.
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection unavailable.');
}
