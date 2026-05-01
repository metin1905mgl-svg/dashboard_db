<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    if ($deleteId != $_SESSION['user_id']) {
        $deleteStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $deleteStmt->execute([$deleteId]);
        header("Location: admin_dashboard.php?msg=deleted");
        exit();
    } else {
        $errorMsg = "You cannot delete your own admin account.";
    }
}

$stmt = $pdo->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
$allUsers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Admin tablosunu beyazlaştırmak için ek stil */
        .table-transparent { background-color: rgba(255, 255, 255, 0.9); border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-5" style="background: rgba(185, 28, 28, 0.9) !important;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Admin Control Panel</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white" href="profile.php">Admin Settings</a></li>
                <li class="nav-item"><a class="nav-link text-white fw-bold" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4 text-white fw-bold">User Management Control</h2>
    
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success shadow-sm">User successfully deleted.</div>
    <?php endif; ?>
    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-warning shadow-sm"><?php echo htmlspecialchars($errorMsg); ?></div>
    <?php endif; ?>

    <div class="card p-2">
        <div class="card-body p-0">
            <div class="table-responsive table-transparent">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3 px-4">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allUsers as $user): ?>
                            <tr>
                                <td class="px-4 fw-bold text-muted">#<?php echo $user['id']; ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?> px-3 py-2">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td class="text-center">
                                    <?php if ($user['role'] !== 'admin'): ?>
                                        <a href="admin_dashboard.php?delete_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger px-3 fw-bold" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary px-3" disabled>Admin</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>