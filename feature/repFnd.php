<?php
// Store the content in a variable
$content = <<<EOT
<div class="container" id="main-container">
    <h2>Report Found Item</h2>
    <p>Please fill out the form below to report a found item.</p>
    
    <div class="form-container">
        <form id="report-found-form" class="report-form" enctype="multipart/form-data" method="post">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="Brief description of the item">
            </div>
            
            <div class="form-group">
                <label for="description">Detailed Description:</label>
                <textarea id="description" name="description" class="form-control" rows="4" required placeholder="Provide detailed information about the item"></textarea>
            </div>
            
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="electronics">Electronics</option>
                    <option value="clothing">Clothing</option>
                    <option value="accessories">Accessories</option>
                    <option value="documents">Documents</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="date_found">Date Found:</label>
                <input type="date" id="date_found" name="date_found" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" class="form-control" required placeholder="Where was the item found?">
            </div>
            
            <div class="form-group">
                <label for="image">Image (Optional):</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small class="form-text text-muted">Upload an image of the found item if available.</small>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn submit-btn">Submit Report</button>
            </div>
            
            <div id="form-message"></div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    // Handle form submission
    $("#report-found-form").on("submit", function(e) {
        e.preventDefault();
        
        // Create FormData object to handle file uploads
        var formData = new FormData(this);
        
        // Show loading message
        $("#form-message").html('<div class="loading">Submitting your report...</div>');
        
        $.ajax({
            url: "../ajax/submit_found_item.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.status === "success") {
                        $("#form-message").html('<div class="success-message">' + result.message + '</div>');
                        $("#report-found-form")[0].reset();
                    } else {
                        $("#form-message").html('<div class="error-message">' + result.message + '</div>');
                    }
                } catch (e) {
                    $("#form-message").html('<div class="error-message">An unexpected error occurred. Please try again.</div>');
                    console.error(response);
                }
            },
            error: function() {
                $("#form-message").html('<div class="error-message">Failed to submit the form. Please try again.</div>');
            }
        });
    });
});
</script>
EOT;

// Include the template with the content
$content_file = 'content_repFnd.php';

// Write the content to a temporary file
file_put_contents(__DIR__ . '/content_repFnd.php', $content);

// Include the template
include 'template.php';

// Clean up the temporary file
unlink(__DIR__ . '/content_repFnd.php');