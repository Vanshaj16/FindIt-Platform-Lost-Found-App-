<?php
session_start();
if(!isset($_SESSION['userid'])){
    echo '<div class="error">You must be logged in to view this content.</div>';
    exit;
}

include "../config.php";

// Build query based on filters
$query = "SELECT * FROM found_items WHERE status = 'active'";

// Apply category filter
if(isset($_GET['category']) && !empty($_GET['category'])) {
    $category = mysqli_real_escape_string($con, $_GET['category']);
    $query .= " AND category = '$category'";
}

// Apply date filter
if(isset($_GET['date']) && !empty($_GET['date'])) {
    $date = mysqli_real_escape_string($con, $_GET['date']);
    $query .= " AND date_found >= '$date'";
}

// Apply location filter
if(isset($_GET['location']) && !empty($_GET['location'])) {
    $location = mysqli_real_escape_string($con, $_GET['location']);
    $query .= " AND location LIKE '%$location%'";
}

// Apply item name search
if(isset($_GET['item_name']) && $_GET['item_name']!=='') {
    $item_name = mysqli_real_escape_string($con, $_GET['item_name']);
    $query .= " AND (title LIKE '%$item_name%' OR description LIKE '%$item_name%')";
}

// Order by most recent
$query .= " ORDER BY created_at DESC";

$result = mysqli_query($con, $query);

if(!$result) {
    echo '<div class="error">Error retrieving items: ' . mysqli_error($con) . '</div>';
    exit;
}

if(mysqli_num_rows($result) == 0) {
    echo '<div class="no-items">No found items matching your criteria.</div>';
    exit;
}

// Output items
// No need for items-grid div as we're using the container from the parent page

while($row = mysqli_fetch_assoc($result)) {
    echo '<div class="item-card">';
    
    // Display image if available
    if(!empty($row['image'])) {
        echo '<div class="item-image"><img src="../' . $row['image'] . '" alt="' . htmlspecialchars($row['title']) . '"></div>';
    } else {
        echo '<div class="item-image no-image"><span>No Image</span></div>';
    }
    
    echo '<div class="item-details">';
    echo '<h3>' . htmlspecialchars($row['title']) . '</h3>';
    echo '<span class="item-category">' . htmlspecialchars($row['category']) . '</span>';
    echo '<p class="item-date">Found on: ' . htmlspecialchars($row['date_found']) . '</p>';
    echo '<p class="item-location">Location: ' . htmlspecialchars($row['location']) . '</p>';
    echo '<p class="item-description">' . htmlspecialchars($row['description']) . '</p>';
    echo '</div>'; // End item-details
    
    // Add action buttons
    echo '<div class="item-actions">';
    echo '<button class="btn report-btn" data-id="' . $row['id'] . '" data-type="found">Report</button>';
    echo '</div>'; // End item-actions
    
    echo '</div>'; // End item-card
}
?>