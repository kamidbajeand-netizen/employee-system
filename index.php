<?php
require_once 'config.php';
$records = $pdo->query('SELECT * FROM employees ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Information System</title>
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
<p><a class="btn-add" href="create.php">Add New Employee</a></p>
<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <tr>
        <th>ID</th>
        <th>Employee Number</th>
        <th>Full Name</th>
        <th>Email Address</th>
        <th>Department</th>
        <th>Shift Number</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($records as $record): ?>
    <tr>
        <td><?= htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['employee_number'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['email'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['department'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$record['shift_number'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="actions">
            <a href="view.php?id=<?= (int)$record['id'] ?>">View</a>
            <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a>
            <a class="del" href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
</main>
</body>
</html>
