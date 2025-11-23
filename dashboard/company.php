<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'company') {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';
$company_id = $_SESSION['user_id'];

// Post new internship
if(isset($_POST['post'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    
    $conn->query("INSERT INTO internships (company_id, title, description, location) 
                 VALUES ($company_id, '$title', '$description', '$location')");
    echo "<div style='color:green'>Internship posted successfully!</div>";
}

// Update application status
if(isset($_POST['update_status'])) {
    $app_id = $_POST['app_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE applications SET status='$status' WHERE id=$app_id");
    echo "<div style='color:green'>Status updated!</div>";
}

// Get company's internships
$internships = $conn->query("SELECT * FROM internships WHERE company_id=$company_id");

// Get applications received
$applications = $conn->query("SELECT a.*, i.title, u.name as student_name, u.email 
                             FROM applications a 
                             JOIN internships i ON a.internship_id = i.id 
                             JOIN users u ON a.student_id = u.id 
                             WHERE i.company_id=$company_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Company Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 20px; }
        .header { background: #333; color: white; padding: 15px; margin-bottom: 20px; }
        .container { max-width: 1200px; margin: auto; }
        .form-box, .list-box { border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 5px; }
        input, textarea { width: 100%; padding: 8px; margin: 10px 0; }
        button { background: green; color: white; padding: 10px; border: none; cursor: pointer; }
        .app-item { border-bottom: 1px solid #ddd; padding: 10px; margin: 5px 0; }
        select { padding: 5px; }
        .logout { float: right; background: red; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
        <a href="../logout.php" style="color:white; float:right">Logout</a>
    </div>
    
    <div class="container">
        <!-- Post Internship Form -->
        <div class="form-box">
            <h3>Post New Internship</h3>
            <form method="POST">
                <input type="text" name="title" placeholder="Internship Title" required><br>
                <textarea name="description" placeholder="Description" rows="4" required></textarea><br>
                <input type="text" name="location" placeholder="Location (or 'Remote')"><br>
                <button type="submit" name="post">Post Internship</button>
            </form>
        </div>
        
        <!-- My Internships -->
        <div class="list-box">
            <h3>My Internships</h3>
            <?php while($internship = $internships->fetch_assoc()): ?>
                <div style="border-bottom: 1px solid #ddd; padding: 10px;">
                    <strong><?php echo $internship['title']; ?></strong><br>
                    <small>Location: <?php echo $internship['location'] ?: 'Remote'; ?></small>
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Applications Received -->
        <div class="list-box">
            <h3>👥 Applications Received</h3>
            <?php while($app = $applications->fetch_assoc()): ?>
                <div class="app-item">
                    <strong><?php echo $app['student_name']; ?></strong> applied for 
                    <strong><?php echo $app['title']; ?></strong><br>
                    <small>Email: <?php echo $app['email']; ?></small><br>
                    
                    <form method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                        <select name="status">
                            <option value="pending" <?php echo $app['status']=='pending'?'selected':''; ?>>Pending</option>
                            <option value="accepted" <?php echo $app['status']=='accepted'?'selected':''; ?>>Accept</option>
                            <option value="rejected" <?php echo $app['status']=='rejected'?'selected':''; ?>>Reject</option>
                        </select>
                        <button type="submit" name="update_status">Update Status</button>
                    </form>
                    
                    <small>Current Status: <strong class="<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></strong></small>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>