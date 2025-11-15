<?php
session_start();
if(!isset($_SESSION['userid'])){
    echo '<div class="error-message">You must be logged in to view this content.</div>';
    exit;
}

include "../config.php"; // provides $con and $conn
if(!isset($conn)) { $conn = $con; }

// Get user ID from request
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Verify user is requesting their own data
if($user_id != $_SESSION['userid']){
    echo '<div class="error-message">You can only view your own items.</div>';
    exit;
}

// Get user's lost items
$query = "SELECT * FROM lost_items WHERE user_id = ? ORDER BY date_lost DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo '<div class="no-items">You have not reported any lost items.</div>';
    exit;
}

// Display items
while($row = $result->fetch_assoc()){
    if(!empty($row['image'])){
        // If already stored with 'uploads/' prefix keep it, else add it
        $relative = (strpos($row['image'], 'uploads/') === 0) ? $row['image'] : 'uploads/' . $row['image'];
        $image = '../' . $relative;
    } else {
        $image = '../image/no-image.png';
    }
    
    echo '<div class="item-card">';
    echo '<div class="item-image"><img src="' . $image . '" alt="' . $row['title'] . '"></div>';
    echo '<div class="item-details">';
    echo '<h3>' . $row['title'] . '</h3>';
    echo '<p><strong>Description:</strong> ' . $row['description'] . '</p>';
    echo '<p><strong>Category:</strong> ' . $row['category'] . '</p>';
    echo '<p><strong>Date Lost:</strong> ' . $row['date_lost'] . '</p>';
    echo '<p><strong>Location:</strong> ' . $row['location'] . '</p>';
    echo '<p><strong>Status:</strong> ' . ucfirst($row['status']) . '</p>';
    echo '</div>';
    echo '</div>';
}

$stmt->close();
$conn->close();