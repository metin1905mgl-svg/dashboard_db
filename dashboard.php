<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT full_name, email, created_at FROM users WHERE id = ?");
$stmt->execute([$userId]);
$userData = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">My Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">Profile Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" id="dynamicGreeting">Welcome!</h5>
                    <span id="liveClock" class="badge bg-light text-dark"></span>
                </div>
                <div class="card-body">
                    <h4 class="card-title">Hello, <?php echo htmlspecialchars($userData['full_name']); ?>!</h4>
                    <p class="card-text">Here is your account overview.</p>
                    
                    <ul class="list-group list-group-flush mt-4">
                        <li class="list-group-item"><strong>Registered Email:</strong> <?php echo htmlspecialchars($userData['email']); ?></li>
                        <li class="list-group-item"><strong>Account Created:</strong> <?php echo date('F j, Y', strtotime($userData['created_at'])); ?></li>
                        <li class="list-group-item"><strong>Account Role:</strong> User</li>
                    </ul>

                    <div class="mt-4">
                        <a href="profile.php" class="btn btn-outline-secondary">Update Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic JS implementation for UI requirements -->
<script>
    function updateDashboardUI() {
        const greetingElement = document.getElementById('dynamicGreeting');
        const clockElement = document.getElementById('liveClock');
        
        const now = new Date();
        const hour = now.getHours();
        
        // Dynamic Greeting
        if (hour < 12) greetingElement.innerText = "Good Morning!";
        else if (hour < 18) greetingElement.innerText = "Good Afternoon!";
        else greetingElement.innerText = "Good Evening!";
        
        // Live Clock
        clockElement.innerText = now.toLocaleTimeString();
    }

    // Update immediately and then every second
    updateDashboardUI();
    setInterval(updateDashboardUI, 1000);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>