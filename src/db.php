<?php
$db_file = __DIR__ . "/web_exam.db";

$conn = new SQLite3($db_file);
$conn->busyTimeout(5000);

$conn->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEWXT NOT NULL
)");
?>
