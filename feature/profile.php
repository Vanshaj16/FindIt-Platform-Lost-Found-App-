<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once '../config.php';

$userid = (int)$_SESSION['userid'];
// Try to keep username in session for performance; fall back to DB
$username = $_SESSION['username'] ?? '';

$stmt = $con->prepare("SELECT username, email FROM userdata WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $userid);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if(!$user){
    // User record missing – force logout
    header("Location: ../logout.php");
    exit();
}
if($username === ''){ $username = $user['username']; $_SESSION['username'] = $username; }
// Some databases may not have a created_at column; show N/A gracefully
$memberSinceText = isset($user['created_at']) && $user['created_at'] ? $user['created_at'] : 'N/A';

// Avatar removed per request; no avatarSrc needed

// Store the content in a variable
$content = <<<EOT
<div class="container" id="main-container">
    <h2>User Profile</h2>
    
    <div class="profile-container">
        <div class="profile-header">
            <h3>Welcome, {$username}!</h3>
        </div>
        
        <div class="profile-section">
            <h4>Your Information</h4>
            <div class="profile-info">
                <!-- Avatar removed -->
                <p><strong>Username:</strong> <span id="current-username">{$user['username']}</span></p>
                <p><strong>Email:</strong> {$user['email']}</p>
                <p><strong>Member Since:</strong> {$memberSinceText}</p>
            </div>
            <div class="profile-edit">
                <form id="profile-update-form">
                    <label for="new_username">Change Username</label>
                    <input type="text" id="new_username" name="new_username" placeholder="New username" value="{$user['username']}" class="form-control" />
                    <button type="submit" class="btn submit-btn" style="margin-top:10px;">Save Profile</button>
                    <div id="profile-update-msg" style="margin-top:10px;"></div>
                </form>
                <form id="password-update-form" style="margin-top:24px;">
                    <label for="old_password">Current Password</label>
                    <input type="password" id="old_password" name="old_password" class="form-control" required />
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required />
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
                    <button type="submit" class="btn submit-btn" style="margin-top:10px;">Update Password</button>
                    <div id="password-update-msg" style="margin-top:10px;"></div>
                </form>
            </div>
        </div>
        
        <div class="profile-section">
            <h4>Your Activity</h4>
            <div class="activity-tabs">
                <button class="tab-btn active" data-tab="lost">Your Lost Items</button>
                <button class="tab-btn" data-tab="found">Your Found Items</button>
            </div>
            
            <div id="lost-tab" class="tab-content active">
                <div id="user-lost-items" class="items-container">
                    <div class="loading">Loading your lost items...</div>
                </div>
            </div>
            
            <div id="found-tab" class="tab-content">
                <div id="user-found-items" class="items-container">
                    <div class="loading">Loading your found items...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Load user's lost items
    loadUserLostItems();
    
    // Handle tab switching
    $(".tab-btn").on("click", function() {
        const tab = $(this).data("tab");
        
        // Update active tab button
        $(".tab-btn").removeClass("active");
        $(this).addClass("active");
        
        // Update active tab content
        $(".tab-content").removeClass("active");
        $("#" + tab + "-tab").addClass("active");
        
        // Load content if needed
        if (tab === "lost") {
            loadUserLostItems();
        } else if (tab === "found") {
            loadUserFoundItems();
        }
    });
    
    // Function to load user's lost items
    function loadUserLostItems() {
        $("#user-lost-items").html('<div class="loading">Loading your lost items...</div>');
        
        $.ajax({
            url: "../ajax/get_user_lost_items.php",
            type: "GET",
            data: { user_id: {$userid} },
            success: function(response) {
                $("#user-lost-items").html(response);
            },
            error: function() {
                $("#user-lost-items").html('<div class="error-message">Error loading items. Please try again.</div>');
            }
        });
    }
    
    // Function to load user's found items
    function loadUserFoundItems() {
        $("#user-found-items").html('<div class="loading">Loading your found items...</div>');
        
        $.ajax({
            url: "../ajax/get_user_found_items.php",
            type: "GET",
            data: { user_id: {$userid} },
            success: function(response) {
                $("#user-found-items").html(response);
            },
            error: function() {
                $("#user-found-items").html('<div class="error-message">Error loading items. Please try again.</div>');
            }
        });
    }
    // Profile update
    $('#profile-update-form').on('submit', function(e){
        e.preventDefault();
        var fd = new FormData(this); // Username only
        $('#profile-update-msg').html('<div class="loading">Saving...</div>');
        $.ajax({
            url: '../ajax/update_profile.php',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(function(res){
            if(res.success){
                $('#profile-update-msg').html('<div class="success-message">'+res.message+'</div>');
                if(res.username){ $('#current-username').text(res.username); }
                // Avatar logic removed
            } else {
                $('#profile-update-msg').html('<div class="error-message">'+res.message+'</div>');
            }
        }).fail(function(){
            $('#profile-update-msg').html('<div class="error-message">Network error.</div>');
        });
    });
    // Password update
    $('#password-update-form').on('submit', function(e){
        e.preventDefault();
        const oldP = $('#old_password').val();
        const newP = $('#new_password').val();
        const confP = $('#confirm_password').val();
        if(newP !== confP){
            $('#password-update-msg').html('<div class="error-message">Passwords do not match.</div>');
            return;
        }
        $('#password-update-msg').html('<div class="loading">Updating...</div>');
        $.ajax({
            url: '../ajax/update_password.php',
            method: 'POST',
            dataType: 'json',
            data: { old_password: oldP, new_password: newP }
        }).done(function(res){
            if(res.success){
                $('#password-update-msg').html('<div class="success-message">'+res.message+'</div>');
                $('#password-update-form')[0].reset();
            } else {
                $('#password-update-msg').html('<div class="error-message">'+res.message+'</div>');
            }
        }).fail(function(){
            $('#password-update-msg').html('<div class="error-message">Network error.</div>');
        });
    });
});
</script>
EOT;

// Include the template with the content
$content_file = 'content_profile.php';

// Write the content to a temporary file
file_put_contents(__DIR__ . '/content_profile.php', $content);

// Include the template
include 'template.php';

// Clean up the temporary file
unlink(__DIR__ . '/content_profile.php');