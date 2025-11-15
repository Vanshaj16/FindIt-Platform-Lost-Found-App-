<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<h2>Form Data Received:</h2>';
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';
    
    echo '<h2>Files Data:</h2>';
    echo '<pre>';
    print_r($_FILES);
    echo '</pre>';
    
    // Try to upload the file
    if (isset($_FILES['test_file']) && $_FILES['test_file']['error'] == 0) {
        $upload_dir = 'uploads/';
        $new_filename = 'test_' . uniqid() . '.txt';
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $upload_path)) {
            echo '<div style="color: green;">File uploaded successfully to: ' . $upload_path . '</div>';
        } else {
            echo '<div style="color: red;">Failed to move uploaded file. Error: ' . error_get_last()['message'] . '</div>';
        }
    } else if (isset($_FILES['test_file'])) {
        echo '<div style="color: red;">File upload error code: ' . $_FILES['test_file']['error'] . '</div>';
        
        // Display error message based on error code
        $upload_errors = array(
            1 => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            2 => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
            3 => 'The uploaded file was only partially uploaded',
            4 => 'No file was uploaded',
            6 => 'Missing a temporary folder',
            7 => 'Failed to write file to disk',
            8 => 'A PHP extension stopped the file upload'
        );
        
        if (isset($upload_errors[$_FILES['test_file']['error']])) {
            echo '<div style="color: red;">Error explanation: ' . $upload_errors[$_FILES['test_file']['error']] . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Upload Test</title>
</head>
<body>
    <h1>File Upload Test</h1>
    <form method="post" enctype="multipart/form-data">
        <div>
            <label for="test_text">Test Text:</label>
            <input type="text" name="test_text" id="test_text" value="test value">
        </div>
        <div>
            <label for="test_file">Test File Upload:</label>
            <input type="file" name="test_file" id="test_file">
        </div>
        <div>
            <button type="submit">Submit Test</button>
        </div>
    </form>
    
    <h2>Server Information:</h2>
    <ul>
        <li>PHP Version: <?php echo phpversion(); ?></li>
        <li>upload_max_filesize: <?php echo ini_get('upload_max_filesize'); ?></li>
        <li>post_max_size: <?php echo ini_get('post_max_size'); ?></li>
        <li>file_uploads enabled: <?php echo ini_get('file_uploads') ? 'Yes' : 'No'; ?></li>
        <li>Temporary upload directory: <?php echo ini_get('upload_tmp_dir') ?: 'System default'; ?></li>
    </ul>
    
    <h2>Upload Directory Information:</h2>
    <?php
    $upload_dir = 'uploads/';
    echo '<p>Upload directory: ' . realpath($upload_dir) . '</p>';
    echo '<p>Directory exists: ' . (file_exists($upload_dir) ? 'Yes' : 'No') . '</p>';
    echo '<p>Directory is writable: ' . (is_writable($upload_dir) ? 'Yes' : 'No') . '</p>';
    ?>
</body>
</html>