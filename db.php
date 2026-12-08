<?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'nana_helpdesk';
$user = getenv('DB_USER') ?: 'nana_user';
$pass = getenv('DB_PASS') ?: 'nana_senha_123';

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die("Falha na conexão com o MySQL: " . $conn->connect_error);
}