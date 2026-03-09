<?php
require 'config.php';
requireLogin();

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5; // Pagination limit
$offset = ($page - 1) * $limit;

// Role-based logic
if ($_SESSION['role'] === 'admin') {
    $countSql = "SELECT COUNT(*) FROM transactions WHERE description LIKE ?";
    $sql = "SELECT t.*, u.username FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.description LIKE ? ORDER BY t.t_date DESC LIMIT $limit OFFSET $offset";
    $params = ["%$search%"];
} else {
    $countSql = "SELECT COUNT(*) FROM transactions WHERE user_id = ? AND description LIKE ?";
    $sql = "SELECT t.*, u.username FROM transactions t JOIN users u ON t.user_id = u.id WHERE t.user_id = ? AND t.description LIKE ? ORDER BY t.t_date DESC LIMIT $limit OFFSET $offset";
    $params = [$_SESSION['user_id'], "%$search%"];
}

// Get total pages
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalRows = $stmtCount->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Get data
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4 mb-4">
    <a class="navbar-brand" href="index.php">Finance Tracker</a>
    <div class="text-white">
        <?= $_SESSION['username'] ?> (<?= ucfirst($_SESSION['role']) ?>) | 
        <small class="text-muted">Last Login: <?= $_COOKIE['last_login'] ?? 'Just now' ?></small> | 
        <a href="logout.php" class="text-danger text-decoration-none ms-2">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <a href="create.php" class="btn btn-primary">+ New Transaction</a>
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-outline-dark">Search</button>
        </form>
    </div>

    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <?php if($_SESSION['role'] === 'admin'): ?><th>User</th><?php endif; ?>
                    <th>Date</th><th>Description</th><th>Type</th><th>Amount</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($transactions)): ?>
                    <tr><td colspan="6" class="text-center py-3">No records found.</td></tr>
                <?php else: ?>
                    <?php foreach($transactions as $t): ?>
                    <tr>
                        <?php if($_SESSION['role'] === 'admin'): ?><td><?= htmlspecialchars($t['username']) ?></td><?php endif; ?>
                        <td><?= $t['t_date'] ?></td>
                        <td><?= htmlspecialchars($t['description']) ?></td>
                        <td><span class="badge <?= $t['type'] === 'Income' ? 'bg-success' : 'bg-danger' ?>"><?= $t['type'] ?></span></td>
                        <td class="fw-bold">&#8369;<?= number_format($t['amount'], 2) ?></td>
                        <td>
                            <a href="update.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>
</body>
</html>