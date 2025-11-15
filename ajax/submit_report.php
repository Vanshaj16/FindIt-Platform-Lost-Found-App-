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
$item_id = mysqli_real_escape_string($con, $_POST['item_id']);
$item_type = mysqli_real_escape_string($con, $_POST['item_type']);
$reason = mysqli_real_escape_string($con, $_POST['reason']);

// Validate item type
if($item_type != 'lost' && $item_type != 'found') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid item type.']);
    exit;
}

// Check if item exists
$item_table = $item_type . '_items';
$check_query = "SELECT id FROM $item_table WHERE id = '$item_id'";
$check_result = mysqli_query($con, $check_query);

if(mysqli_num_rows($check_result) == 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Item not found.']);
    exit;
}

// Insert report into database
$query = "INSERT INTO reports (user_id, item_id, item_type, reason) 
          VALUES ('$user_id', '$item_id', '$item_type', '$reason')";

$result = mysqli_query($con, $query);

header('Content-Type: application/json');

if($result) {
    echo json_encode(['success' => true, 'message' => 'Your report has been submitted and will be reviewed by an administrator.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error submitting report: ' . mysqli_error($con)]);
}
?>