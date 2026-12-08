<?php
require_once 'config.php';

$values = [
    'employee_number' => '',
    'full_name' => '',
    'email' => '',
    'department' => '',
    'shift_number' => ''
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $values['employee_number'] = input('employee_number');
    $values['full_name'] = input('full_name');
    $values['email'] = input('email');
    $values['department'] = input('department');
    $values['shift_number'] = input('shift_number');

    $errors = validateInput($values);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES (:employee_number, :full_name, :email, :department, :shift_number)');
        $stmt->execute($values);
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Record | Employee Information System</title>
</head>
<body>
    <h1>Create Record</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <p>
            <label for="employee_number">Employee Number</label><br>
            <input id="employee_number" name="employee_number" type="text" maxlength="30" required
                value="<?= e($values['employee_number']) ?>">
        </p>

        <p>
            <label for="full_name">Full Name</label><br>
            <input id="full_name" name="full_name" type="text" maxlength="100" required
                value="<?= e($values['full_name']) ?>">
        </p>

        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" maxlength="100" required
                value="<?= e($values['email']) ?>">
        </p>

        <p>
            <label for="department">Department</label><br>
            <input id="department" name="department" type="text" maxlength="100" required
                value="<?= e($values['department']) ?>">
        </p>

        <p>
            <label for="shift_number">Shift Number</label><br>
            <select id="shift_number" name="shift_number" required>
                <option value="">Choose shift number</option>
                <option value="1" <?= $values['shift_number'] === '1' ? 'selected' : '' ?>>1</option>
                <option value="2" <?= $values['shift_number'] === '2' ? 'selected' : '' ?>>2</option>
                <option value="3" <?= $values['shift_number'] === '3' ? 'selected' : '' ?>>3</option>
                <option value="4" <?= $values['shift_number'] === '4' ? 'selected' : '' ?>>4</option>
            </select>
        </p>

        <button type="submit">Create Record</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
