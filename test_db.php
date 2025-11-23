<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db.php';

echo "<h2>Database Connection Test</h2>";

if ($conn) {
    echo "✅ Database connected successfully!<br>";
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "Users table exists!<br>";
    } else {
        echo "Users table does NOT exist. Please run the SQL commands above.<br>";
    }
} else {
    echo "Database connection failed!<br>";
}
?>