<?php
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
$date_found = mysqli_real_escape_string($con, $_POST['date_found']);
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
        $new_filename = uniqid('found_') . '.' . $file_ext;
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

// Insert into database
$query = "INSERT INTO found_items (user_id, title, description, category, date_found, location, image) 
          VALUES ('$user_id', '$title', '$description', '$category', '$date_found', '$location', '$image_path')";

$result = mysqli_query($con, $query);

header('Content-Type: application/json');

if($result) {
    echo json_encode(['success' => true, 'status' => 'success', 'message' => 'Your found item report has been submitted successfully.']);
} else {
    echo json_encode(['success' => false, 'status' => 'error', 'message' => 'Error submitting report: ' . mysqli_error($con)]);
}
?>