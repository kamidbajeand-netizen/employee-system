<?php
require_once 'config.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Details</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="t-orange">
<header class="sys-head">
    <div class="sys-wrap">
        <a class="back" href="../index.html">← Back to portfolio</a>
        <p class="case-no">Case Study 3</p>
        <h1>Employee Information System</h1>
    </div>
</header>
<main class="sys-wrap">
<h2>Employee Details</h2>
<?php if (!$record): ?>
    <p class="error">Record not found.</p>
    <p><a class="cancel" href="index.php">Back</a></p>
<?php else: ?>
<div class="table-wrap">
<table class="detail">
    <tr><th>ID</th><td><?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Employee Number</th><td><?= htmlspecialchars((string)$record['employee_number'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Full Name</th><td><?= htmlspecialchars((string)$record['full_name'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Email Address</th><td><?= htmlspecialchars((string)$record['email'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Department</th><td><?= htmlspecialchars((string)$record['department'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Shift Number</th><td><?= htmlspecialchars((string)$record['shift_number'], ENT_QUOTES, 'UTF-8') ?></td></tr>
</table>
</div>
<p><a class="btn" href="index.php">Back</a></p>
<?php endif; ?>
</main>
</body>
</html>
