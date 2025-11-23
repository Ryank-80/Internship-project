<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Internship Portal</title>
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; }
        .button { display: inline-block; padding: 10px 20px; margin: 10px; background: blue; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Welcome to Internship Portal</h1>
    <p>Connect students with amazing internship opportunities!</p>
    
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="dashboard/<?php echo $_SESSION['user_role']; ?>.php" class="button">Go to Dashboard</a>
        <a href="logout.php" class="button" style="background: red;">Logout</a>
    <?php else: ?>
        <a href="login.php" class="button">Login</a>
        <a href="register.php" class="button">Register</a>
    <?php endif; ?>
</body>
</html>