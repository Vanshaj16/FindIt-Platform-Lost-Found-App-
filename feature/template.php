<?php
// Start session only if not already active to avoid notices
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['userid'])){
    header("Location: ../login.php");
    exit;
}

// Detect AJAX partial request (from home.php dynamic navigation)
$isAjaxPartial = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH'])==='xmlhttprequest';
// Ensure content file resolved
if (!isset($content_file)) {
    $current_file = basename($_SERVER['SCRIPT_FILENAME']);
    $content_file = $current_file;
}

if($isAjaxPartial){
    // Just include the inner content (already wrapped with #main-container in each feature page)
    include $content_file;
    return; // Stop full page render
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="../image/basslogo.png">
    <title>FindIt</title>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php include "../asset/featurenav.php"; ?>
    
    <!-- Content will be included here -->
    <?php include $content_file; ?>
    
    <?php include "../asset/footer.php"; ?>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>