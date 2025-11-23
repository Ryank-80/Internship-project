<?php
session_start();


if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if($_SESSION['user_role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$student_id = $_SESSION['user_id'];


if(isset($_POST['apply'])) {
    $internship_id = $_POST['internship_id'];
    
    
    $check = $conn->query("SELECT * FROM applications 
                          WHERE internship_id = $internship_id 
                          AND student_id = $student_id");
    
    if($check->num_rows == 0) {
        $sql = "INSERT INTO applications (internship_id, student_id, status) 
                VALUES ($internship_id, $student_id, 'pending')";
        
        if($conn->query($sql)) {
            $message = "Application submitted successfully!";
            $message_type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $message_type = "error";
        }
    } else {
        $message = "You already applied for this internship!";
        $message_type = "warning";
    }
}


$internships_sql = "SELECT i.*, u.name as company_name 
                    FROM internships i 
                    JOIN users u ON i.company_id = u.id 
                    ORDER BY i.created_at DESC";
$internships = $conn->query($internships_sql);


$my_apps_sql = "SELECT a.*, i.title, u.name as company_name 
                FROM applications a 
                JOIN internships i ON a.internship_id = i.id 
                JOIN users u ON i.company_id = u.id 
                WHERE a.student_id = $student_id 
                ORDER BY a.applied_at DESC";
$my_applications = $conn->query($my_apps_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Internship Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        
        .dashboard {
            display: flex;
            gap: 20px;
        }
        
        .internships-section {
            flex: 2;
        }
        
        .applications-section {
            flex: 1;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .card h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .internship-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .internship-item h4 {
            color: #3498db;
            margin-bottom: 10px;
        }
        
        .company-name {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .location {
            background: #ecf0f1;
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
            margin: 10px 0;
        }
        
        .description {
            margin: 10px 0;
            line-height: 1.5;
        }
        
        .apply-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .apply-btn:hover {
            background: #2980b9;
        }
        
        .application-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        
        .application-item strong {
            color: #2c3e50;
        }
        
        .status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .status.pending {
            background: #f39c12;
            color: white;
        }
        
        .status.accepted {
            background: #27ae60;
            color: white;
        }
        
        .status.rejected {
            background: #e74c3c;
            color: white;
        }
        
        .date {
            font-size: 11px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>🎓 Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <small>Student Dashboard</small>
        </div>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
    
    <div class="container">
        <?php if(isset($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="dashboard">
            <!-- Available Internships Section -->
            <div class="internships-section">
                <div class="card">
                    <h3>Available Internships</h3>
                    
                    <?php if($internships && $internships->num_rows > 0): ?>
                        <?php while($internship = $internships->fetch_assoc()): ?>
                            <div class="internship-item">
                                <h4><?php echo htmlspecialchars($internship['title']); ?></h4>
                                <div class="company-name">
                                     <?php echo htmlspecialchars($internship['company_name']); ?>
                                </div>
                                <div class="location">
                                     <?php echo htmlspecialchars($internship['location'] ?: 'Remote'); ?>
                                </div>
                                <div class="description">
                                    <?php echo nl2br(htmlspecialchars($internship['description'])); ?>
                                </div>
                                
                                <form method="POST" onsubmit="return confirm('Are you sure you want to apply for this internship?');">
                                    <input type="hidden" name="internship_id" value="<?php echo $internship['id']; ?>">
                                    <button type="submit" name="apply" class="apply-btn">Apply Now</button>
                                </form>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color: #7f8c8d;">No internships available at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- My Applications Section -->
            <div class="applications-section">
                <div class="card">
                    <h3>My Applications</h3>
                    
                    <?php if($my_applications && $my_applications->num_rows > 0): ?>
                        <?php while($app = $my_applications->fetch_assoc()): ?>
                            <div class="application-item">
                                <strong><?php echo htmlspecialchars($app['title']); ?></strong><br>
                                <small> <?php echo htmlspecialchars($app['company_name']); ?></small><br>
                                
                                <span class="status <?php echo $app['status']; ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                                
                                <div class="date">
                                    Applied: <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="color: #7f8c8d;">You haven't applied to any internships yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>