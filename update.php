<?php
require 'config.php';
requireLogin();
$error = '';
$id = $_GET['id'] ?? null;

if (!$id) { header("Location: index.php"); exit; }

// Fetch existing record (Admin can edit any, User can only edit own)
if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
}
$transaction = $stmt->fetch();

if (!$transaction) { die("Record not found or access denied."); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $desc = trim($_POST['description']);
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $date = $_POST['t_date'];

    if (empty($desc) || empty($amount) || empty($date)) {
        $error = "All fields are required.";
    } elseif ($amount <= 0) {
        $error = "Amount must be greater than 0.";
    } else {
        $updateStmt = $pdo->prepare("UPDATE transactions SET description = ?, amount = ?, type = ?, t_date = ? WHERE id = ?");
        $updateStmt->execute([$desc, $amount, $type, $date, $id]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm p-4">
        <h3 class="mb-4">Edit Transaction</h3>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label>Description</label><input type="text" name="description" class="form-control" value="<?= htmlspecialchars($transaction['description']) ?>" required></div>
            <div class="mb-3"><label>Amount (&#8369;)</label><input type="number" step="0.01" name="amount" class="form-control" value="<?= $transaction['amount'] ?>" required></div>
            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-select">
                    <option value="Income" <?= $transaction['type'] == 'Income' ? 'selected' : '' ?>>Income</option>
                    <option value="Expense" <?= $transaction['type'] == 'Expense' ? 'selected' : '' ?>>Expense</option>
                </select>
            </div>
            <div class="mb-3"><label>Date</label><input type="date" name="t_date" class="form-control" value="<?= $transaction['t_date'] ?>" required></div>
            <button type="submit" class="btn btn-warning w-100">Update</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>