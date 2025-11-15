<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['userid'])){
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'You must be logged in to submit a report.']);
    exit;
}

include "../config.php";

// Get user ID from session
$user_id = $_SESSION['userid'];

// Get form data
$title = mysqli_real_escape_string($con, $_POST['title']);
$description = mysqli_real_escape_string($con, $_POST['description']);
$category = mysqli_real_escape_string($con, $_POST['category']);
$date_lost = mysqli_real_escape_string($con, $_POST['date_lost']);
$location = mysqli_real_escape_string($con, $_POST['location']);

// Initialize image path variable
$image_path = '';

// Handle image upload if present
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['image']['name'];
    $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Check if file extension is allowed
    if(in_array($file_ext, $allowed)) {
        // Create unique filename
        $new_filename = uniqid('lost_') . '.' . $file_ext;
        $upload_dir = '../uploads/';
        
        // Create directory if it doesn't exist
        if(!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $upload_path = $upload_dir . $new_filename;
        
        // Move uploaded file
        if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image_path = 'uploads/' . $new_filename;
        }
    }
}

// Validate required fields
if(empty($title) || empty($description) || empty($category) || empty($date_lost) || empty($location)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'All fields except image are required.']);
    exit;
}

// Insert into database
$query = "INSERT INTO lost_items (user_id, title, description, category, date_lost, location, image) 
          VALUES ('$user_id', '$title', '$description', '$category', '$date_lost', '$location', '$image_path')";

// Debug information
$debug_info = [];
$debug_info['query'] = $query;
$debug_info['user_id'] = $user_id;
$debug_info['image_path'] = $image_path;

$result = mysqli_query($con, $query);

header('Content-Type: application/json');

if($result) {
    echo json_encode(['success' => true, 'status' => 'success', 'message' => 'Your lost item report has been submitted successfully.']);
} else {
    $error = mysqli_error($con);
    $debug_info['mysql_error'] = $error;
    echo json_encode([
        'success' => false,
        'status' => 'error', 
        'message' => 'Error submitting report: ' . $error,
        'debug' => $debug_info
    ]);
}
?>