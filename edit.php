<?php
require_once 'config.php';
$errors = [];
$source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$id = filter_var($source['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $record = $stmt->fetch();
}
$data = $record ?: [];

if ($record && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['employee_number'] = trim($_POST['employee_number'] ?? '');
    if ($data['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (mb_strlen($data['employee_number']) > 30) {
        $errors[] = 'Employee Number must be at most 30 characters.';
    }
    $data['full_name'] = trim($_POST['full_name'] ?? '');
    if ($data['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (mb_strlen($data['full_name']) > 100) {
        $errors[] = 'Full Name must be at most 100 characters.';
    }
    $data['email'] = trim($_POST['email'] ?? '');
    if ($data['email'] === '') {
        $errors[] = 'Email Address is required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 100) {
        $errors[] = 'Enter a valid email address.';
    }
    $data['department'] = trim($_POST['department'] ?? '');
    if ($data['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (mb_strlen($data['department']) > 100) {
        $errors[] = 'Department must be at most 100 characters.';
    }
    $data['shift_number'] = trim($_POST['shift_number'] ?? '');
    if ($data['shift_number'] === '') {
        $errors[] = 'Shift Number is required.';
    } elseif (!in_array($data['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Shift Number must be 1, 2, 3, 4.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id = :id'
        );
        $stmt->execute($data);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Employee</title>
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
<h2>Edit Employee</h2>
<?php if (!$record): ?>
    <p class="error">Record not found.</p>
    <p><a class="cancel" href="index.php">Back</a></p>
<?php else: ?>
<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>
<form class="form" method="post" action="edit.php">
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="field">
        <label for="employee_number">Employee Number</label>
        <input type="text" maxlength="30" id="employee_number" name="employee_number" required value="<?= htmlspecialchars((string)$data['employee_number'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="full_name">Full Name</label>
        <input type="text" maxlength="100" id="full_name" name="full_name" required value="<?= htmlspecialchars((string)$data['full_name'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="email">Email Address</label>
        <input type="email" maxlength="100" id="email" name="email" required value="<?= htmlspecialchars((string)$data['email'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="department">Department</label>
        <input type="text" maxlength="100" id="department" name="department" required value="<?= htmlspecialchars((string)$data['department'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <div class="field">
        <label for="shift_number">Shift Number</label>
        <select id="shift_number" name="shift_number" required>
            <option value="">-- Select --</option>
            <option value="1" <?= (string)$data['shift_number'] === '1' ? 'selected' : '' ?>>1</option>
            <option value="2" <?= (string)$data['shift_number'] === '2' ? 'selected' : '' ?>>2</option>
            <option value="3" <?= (string)$data['shift_number'] === '3' ? 'selected' : '' ?>>3</option>
            <option value="4" <?= (string)$data['shift_number'] === '4' ? 'selected' : '' ?>>4</option>
        </select>
    </div>
    <button class="btn" type="submit">Save Changes</button>
    <a class="cancel" href="index.php">Cancel</a>
</form>
<?php endif; ?>
</main>
</body>
</html>
