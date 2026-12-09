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
            <h1>Record Details</h1>
        </div>
        <div class="form-panel">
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
            <p><a class="btn btn-outline-secondary" href="index.php">Back</a></p>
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
