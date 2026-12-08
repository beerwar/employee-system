<?php

$host = 'localhost';
$dbName = 'employee_db';
$username = 'root';
$password = '';

// Hosted credentials belong outside the public document root.
$configFile = dirname(rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/\\')) . '/case-studies/employee-system.php';

if (is_file($configFile)) {
    $settings = require $configFile;
    $host = $settings['host'];
    $dbName = $settings['name'];
    $username = $settings['user'];
    $password = $settings['pass'];
} elseif (PHP_SAPI !== 'cli' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Database connection failed.');
    http_response_code(500);
    exit('Database connection failed. Check config.php.');
}

session_name('employee_system_session');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function validId($value)
{
    if (!is_string($value) && !is_int($value)) {
        return false;
    }

    return filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647]
    ]);
}

function notFound(): void
{
    http_response_code(404);
    echo '<p>Record not found.</p><p><a href="index.php">Back</a></p>';
    exit;
}

function checkCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid form token. Return to the form and try again.');
    }
}

function redirectToList(): void
{
    header('Location: index.php', true, 303);
    exit;
}

function validateInput(array $values): array
{
    $errors = [];

    if ($values['employee_number'] === '' || mb_strlen($values['employee_number']) > 30) {
        $errors[] = 'Employee Number is required and must be at most 30 characters.';
    }

    if ($values['full_name'] === '' || mb_strlen($values['full_name']) > 100) {
        $errors[] = 'Full Name is required and must be at most 100 characters.';
    }

    if ($values['email'] === '' || mb_strlen($values['email']) > 100 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address up to 100 characters.';
    }

    if ($values['department'] === '' || mb_strlen($values['department']) > 100) {
        $errors[] = 'Department is required and must be at most 100 characters.';
    }

    if (!in_array($values['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Choose a shift number from 1 to 4.';
    }

    return $errors;
}
