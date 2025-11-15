<?php
// Central database connection file
// Creates both $con and $conn for backward compatibility across scripts
$con = mysqli_connect('localhost','root','','finditdb');
if(!$con){
	die('Database connection error: ' . mysqli_connect_error());
}
// Ensure consistent charset (avoid collation issues / mojibake)
mysqli_set_charset($con, 'utf8mb4');

// Provide alias expected by some scripts
$conn = $con;
?>