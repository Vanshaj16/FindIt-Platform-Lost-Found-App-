<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include "config.php";

// Test database connection
echo "<h2>Database Connection Test</h2>";
if ($con) {
    echo "<p style='color:green'>Database connection successful!</p>";
    
    // Get database info
    $db_name = mysqli_get_server_info($con);
    echo "<p>MySQL Version: $db_name</p>";
    
    // Test query to check if lost_items table exists
    $table_check = mysqli_query($con, "SHOW TABLES LIKE 'lost_items'");
    if (mysqli_num_rows($table_check) > 0) {
        echo "<p style='color:green'>The 'lost_items' table exists.</p>";
        
        // Check table structure
        echo "<h3>Table Structure:</h3>";
        $result = mysqli_query($con, "DESCRIBE lost_items");
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test insert query
        if (isset($_POST['test_insert'])) {
            $test_title = "Test Item " . date('Y-m-d H:i:s');
            $test_desc = "This is a test description";
            $test_category = "other";
            $test_date = date('Y-m-d');
            $test_location = "Test Location";
            $test_user_id = 1; // Assuming user ID 1 exists
            
            $query = "INSERT INTO lost_items (user_id, title, description, category, date_lost, location, image) 
                      VALUES ('$test_user_id', '$test_title', '$test_desc', '$test_category', '$test_date', '$test_location', '')"; 
            
            echo "<h3>Test Insert Query:</h3>";
            echo "<pre>$query</pre>";
            
            $result = mysqli_query($con, $query);
            
            if ($result) {
                echo "<p style='color:green'>Test record inserted successfully! Insert ID: " . mysqli_insert_id($con) . "</p>";
            } else {
                echo "<p style='color:red'>Error inserting test record: " . mysqli_error($con) . "</p>";
            }
        }
        
        // Show recent records
        echo "<h3>Recent Records:</h3>";
        $result = mysqli_query($con, "SELECT * FROM lost_items ORDER BY id DESC LIMIT 5");
        
        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>User ID</th><th>Title</th><th>Category</th><th>Date Lost</th><th>Location</th><th>Image</th><th>Created At</th></tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['user_id']}</td>";
                echo "<td>{$row['title']}</td>";
                echo "<td>{$row['category']}</td>";
                echo "<td>{$row['date_lost']}</td>";
                echo "<td>{$row['location']}</td>";
                echo "<td>{$row['image']}</td>";
                echo "<td>{$row['created_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No records found in the lost_items table.</p>";
        }
    } else {
        echo "<p style='color:red'>The 'lost_items' table does not exist!</p>";
    }
} else {
    echo "<p style='color:red'>Database connection failed: " . mysqli_connect_error() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Test</title>
</head>
<body>
    <form method="post">
        <button type="submit" name="test_insert">Test Insert Record</button>
    </form>
</body>
</html>