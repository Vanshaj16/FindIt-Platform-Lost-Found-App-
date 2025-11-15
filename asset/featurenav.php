<div class="nav">
    <div class="logo"></div>
    <div class="options">
        <a href="../home.php" class="nav-link homes">Home</a>
        <a href="lost.php" class="nav-link lost">Lost</a>
        <a href="repLost.php" class="nav-link repLost">Report Lost</a>
        <a href="found.php" class="nav-link found">Found</a>
        <a href="repFnd.php" class="nav-link repFnd">Report Found</a>
        <a href="chatbot.php" class="nav-link chatbot">Assistant</a>
        <a href="profile.php" class="nav-link profile">Profile</a>
    </div>
    <a href="../logout.php" id="getOut">Sign Out</a>
</div>

<script>
    // Set active class for current page
    document.addEventListener('DOMContentLoaded', function() {
        // Get current page filename
        const path = window.location.pathname;
        const page = path.split('/').pop();
        
        // Remove .php extension if present
        const pageName = page.replace('.php', '');
        
        // Find the matching nav link and add active class
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            if (link.classList.contains(pageName)) {
                link.classList.add('active');
            }
        });
    });
</script>