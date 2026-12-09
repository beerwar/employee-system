<?php
require_once 'config.php';

$id = validId($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}

$values = [
    'employee_number' => (string) $record['employee_number'],
    'full_name' => (string) $record['full_name'],
    'email' => (string) $record['email'],
    'department' => (string) $record['department'],
    'shift_number' => (string) $record['shift_number']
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
        $values['id'] = $id;
        $stmt = $pdo->prepare('UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id = :id');
        $stmt->execute($values);
        $_SESSION['notice'] = 'Record updated.';
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Employee Information System</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=portfolio-20261209">
    <script src="js/main.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="shell">
            <a class="brand" href="https://2450121.techxp.me/"><span>AB.</span> Web Systems Archive</a>
            <nav aria-label="System navigation">
                <a href="https://2450121.techxp.me/#case-studies">All case studies</a>
                <a href="index.php">Records</a>
                <a href="create.php">Add record</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        <p class="eyebrow">Employee Information System</p>
        <div class="page-heading">
            <h1>Edit Record</h1>
        </div>
        <div class="form-panel">

            <?php if ($errors): ?>
                <ul class="errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p class="hint">Enter a valid email address and a shift number from 1 to 4.</p>
            <form method="post" action="edit.php">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <p>
                    <label class="form-label" for="employee_number">Employee Number</label>
                    <input class="form-control" id="employee_number" name="employee_number" type="text" maxlength="30" required
                        value="<?= e($values['employee_number']) ?>">
                </p>

                <p>
                    <label class="form-label" for="full_name">Full Name</label>
                    <input class="form-control" id="full_name" name="full_name" type="text" maxlength="100" required
                        value="<?= e($values['full_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" maxlength="100" required
                        value="<?= e($values['email']) ?>">
                </p>

                <p>
                    <label class="form-label" for="department">Department</label>
                    <input class="form-control" id="department" name="department" type="text" maxlength="100" required
                        value="<?= e($values['department']) ?>">
                </p>

                <p>
                    <label class="form-label" for="shift_number">Shift Number</label>
                    <select class="form-select" id="shift_number" name="shift_number" required>
                        <option value="">Choose shift number</option>
                        <option value="1" <?= $values['shift_number'] === '1' ? 'selected' : '' ?>>1</option>
                        <option value="2" <?= $values['shift_number'] === '2' ? 'selected' : '' ?>>2</option>
                        <option value="3" <?= $values['shift_number'] === '3' ? 'selected' : '' ?>>3</option>
                        <option value="4" <?= $values['shift_number'] === '4' ? 'selected' : '' ?>>4</option>
                    </select>
                </p>

                <button class="btn" type="submit">Save Changes</button>
            </form>

            <p><a class="btn btn-outline-secondary" href="index.php">Cancel</a></p>
        </div>
        <details class="switcher">
            <summary>Switch case study</summary>
            <ul>
                <li><a href="https://2450121.techxp.me/case-studies/equipment-system/index.php">Equipment</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/activity-registration-system/index.php">Activities</a></li>
                <li><span aria-current="page">Employees</span></li>
                <li><a href="https://2450121.techxp.me/case-studies/vehicle-rental-system/index.php">Vehicle rentals</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/service-system/index.php">Services</a></li>
            </ul>
        </details>
    </main>

    <footer>
        <div class="shell">Coursework demo &middot; <a href="https://2450121.techxp.me/">My website</a> &middot; <a href="https://github.com/beerwar/employee-system">Source repository</a> &middot; <a href="https://github.com/beerwar">GitHub profile</a></div>
    </footer>
</body>
</html>
