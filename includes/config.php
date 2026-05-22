<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$MYSQL_HOST = 'localhost';
$MYSQL_DB   = 'travelplanner_iss';
$MYSQL_USER = 'root';
$MYSQL_PASS = '';

function db_mysqli(): mysqli {
    global $MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS, $MYSQL_DB;
    $conn = new mysqli($MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS, $MYSQL_DB);
    if ($conn->connect_error) {
        die('Eroare conectare MySQLi: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function db_pdo(): PDO {
    global $MYSQL_HOST, $MYSQL_USER, $MYSQL_PASS, $MYSQL_DB;
    $dsn = "mysql:host=$MYSQL_HOST;dbname=$MYSQL_DB;charset=utf8mb4";
    return new PDO($dsn, $MYSQL_USER, $MYSQL_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
}

function db_sqlite(): PDO {
    $path = __DIR__ . '/../data/travelflow_logs.sqlite';
    $pdo = new PDO('sqlite:' . $path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT,
        success INTEGER,
        created_at TEXT
    )");
    return $pdo;
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
