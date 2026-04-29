<?php
// site/db_config.php

// 실제 설정은 config.php에서 불러옵니다.
// config.php가 없으면 config.example.php를 참고하여 생성하세요.
$config_path = __DIR__ . '/config.php';

if (!file_exists($config_path)) {
    die("설정 파일(config.php)을 찾을 수 없습니다. config.example.php를 복사하여 생성해 주세요.");
}

$config = require $config_path;

$host = $config['host'];
$db   = $config['db'];
$user = $config['user'];
$pass = $config['pass'];
$charset = $config['charset'];

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Connection failed: " . $e->getMessage());
}
?>
