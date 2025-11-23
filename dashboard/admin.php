<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

// Get counts
$students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'")->fetch_assoc()['total'];
$companies = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='company'")->fetch_assoc()['total'];
$internships = $conn->query("SELECT COUNT(*) as total FROM internships")->fetch_assoc()['total'];
$applications = $conn->query("SELECT COUNT(*) as total FROM applications")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 20px; }
        .header { background: #333; color: white; padding: 15px; margin-bottom: 20px; }
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f0f0f0; padding: 20px; border-radius: 5px; flex: 1; text-align: center; }
        .stat-number { font-size: 36px; font-weight: bold; color: blue; }
        .logout { float: right; background: red; padding: 5px 10px; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Admin Dashboard</h2>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $students; ?></div>
                <div>Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $companies; ?></div>
                <div>Total Companies</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $internships; ?></div>
                <div>Total Internships</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $applications; ?></div>
                <div>Total Applications</div>
            </div>
        </div>
        
        <div style="background: #f9f9f9; padding: 20px; border-radius: 5px;">
            <h3>Portal Overview</h3>
            <p>Welcome to the admin panel! Here you can monitor all activities.</p>
            <p><?php echo $students; ?> students registered</p>
            <p><?php echo $companies; ?> companies registered</p>
            <p><?php echo $internships; ?> internships posted</p>
            <p><?php echo $applications; ?> applications submitted</p>
        </div>
    </div>
</body>
</html>