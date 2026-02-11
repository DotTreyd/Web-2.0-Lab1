<?php
$host     = getenv('MYSQL_HOST')     ?: 'db';
$user     = getenv('MYSQL_USER')     ?: 'root';
$pass     = getenv('MYSQL_PASSWORD') ?: 'secret';
$dbname   = getenv('MYSQL_DATABASE') ?: 'mydb';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Подключение к MySQL через PDO успешно!<br>";
    echo "База данных: <strong>$dbname</strong>";
} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
}