<?php
require_once 'config.php';

$id = validId($_GET['id'] ?? null);

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Details | Employee Information System</title>
</head>
<body>
    <h1>Record Details</h1>
    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>
        <dt>Employee Number</dt>
        <dd><?= e($record['employee_number']) ?></dd>
        <dt>Full Name</dt>
        <dd><?= e($record['full_name']) ?></dd>
        <dt>Email</dt>
        <dd><?= e($record['email']) ?></dd>
        <dt>Department</dt>
        <dd><?= e($record['department']) ?></dd>
        <dt>Shift Number</dt>
        <dd><?= e($record['shift_number']) ?></dd>
    </dl>
    <p><a href="index.php">Back</a></p>
</body>
</html>
