<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$successMessage = '';
$errorMessage = '';

$stmt = $pdo->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->execute([$userId]);
$currentUser = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newName = trim($_POST['full_name']);
    $newEmail = trim($_POST['email']);
    $newPassword = $_POST['new_password'];

    if (empty($newName) || empty($newEmail)) {
        $errorMessage = "Name and email fields cannot be empty.";
    } else {
        try {
            if (!empty($newPassword)) {
                if (strlen($newPassword) < 6) {
                    $errorMessage = "Password must be at least 6 characters long.";
                } else {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?";
                    $stmt = $pdo->prepare($updateQuery);
                    $stmt->execute([$newName, $newEmail, $hashedPassword, $userId]);
                    $successMessage = "Profile and password updated successfully!";
                    $_SESSION['full_name'] = $newName; 
                    $currentUser['full_name'] = $newName; 
                    $currentUser['email'] = $newEmail;
                }
            } else {
                $updateQuery = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
                $stmt = $pdo->prepare($updateQuery);
                $stmt->execute([$newName, $newEmail, $userId]);
                $successMessage = "Profile updated successfully!";
                $_SESSION['full_name'] = $newName;
                $currentUser['full_name'] = $newName;
                $currentUser['email'] = $newEmail;
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errorMessage = "This email is already associated with another account.";
            } else {
                $errorMessage = "An error occurred while updating the profile.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">My Dashboard</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-3">
                <div class="card-body">
                    <h4 class="mb-4 fw-bold" style="color: #667eea;">Profile Settings</h4>
                    
                    <?php if (!empty($errorMessage)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($successMessage)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="profile.php">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Email Address</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                        </div>
                        <hr class="my-4 text-muted">
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">New Password <span class="fw-normal text-secondary">(leave blank to keep current)</span></label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="dashboard.php" class="btn btn-light border ms-2 fw-semibold">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>