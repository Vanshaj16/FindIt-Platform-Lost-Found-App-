<?php session_start();
    if(!isset($_SESSION['userid'])){
        header("Location:logout_home.php");
        exit;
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
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/png" href="image/basslogo.png">
    <title>Home</title>
</head>
<body class="home">
    <?php include "asset/nav.php";?>
    <div class="container" id="main-container">
        <div class="hero">
            <div class="hero-left">
                <div class="fr">
                    Find & <br/>Recover 
                    <div class="we">With Ease</div>
                </div>
                <div class="desc">Experience effortless recovery with our dedicated lost and found service.</div>
            </div>
            <div class="hero-right">
                <div class="chatbot-fab" aria-hidden="true">
                    <!-- optional: replace with real svg/icon in image/ folder -->
                    <img src="image/chatbot.svg" alt="chatbot" style="width:36px;height:36px;">
                </div>

                <div class="cta-stack">
                    <a href="feature/lost.php" class="cta-btn cta-lost">
                        <span class="label">Lost</span>
                        <span class="icon"><img src="image/icon-lost.svg" alt="" style="width:28px;height:28px;"></span>
                    </a>
                    <a href="feature/found.php" class="cta-btn cta-found">
                        <span class="label">Found</span>
                        <span class="icon"><img src="image/icon-found.svg" alt="" style="width:28px;height:28px;"></span>
                    </a>
                </div>

                <div class="hero-collage" aria-hidden="true">
                    <img src="image/collage1.svg" class="collage-img one" alt="">
                    <img src="image/collage2.svg" class="collage-img two" alt="">
                    <img src="image/collage3.svg" class="collage-img three" alt="">
                </div>
            </div>
        </div>
    </div>
<?php include "asset/inFooter.php";?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Navigation functionality
            function setActiveNav(href) {
                document.querySelectorAll('.nav-link').forEach(link => {
                    if (link.getAttribute('href') === href) {
                        link.classList.add('active-nav');
                    } else {
                        link.classList.remove('active-nav');
                    }
                });
            }

            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    // Fix path for feature directory files
                    let fetchUrl = url;
                    // No need to modify the URL, the server will handle the path correctly
                    
                    console.log('Fetching URL:', fetchUrl); // Debug
                    
                    fetch(fetchUrl, {headers: { 'X-Requested-With':'XMLHttpRequest'}})
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok: ' + response.statusText);
                            }
                            return response.text();
                        })
                        .then(html => {
                            // Extract only the #main-container content
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = html;
                            const newContent = tempDiv.querySelector('#main-container');
                            if (newContent) {
                                document.getElementById('main-container').innerHTML = newContent.innerHTML;
                                console.log('Content updated successfully');
                            } else {
                                console.error('No #main-container found in the response', html.substring(0, 200));
                                document.getElementById('main-container').innerHTML = '<div class="error-message">Error loading content. Please try refreshing the page.</div>';
                            }
                            setActiveNav(url);
                            window.history.pushState({}, '', url);
                            
                            // Re-run inline scripts safely (ignore external src because already loaded globally)
                            const scripts = tempDiv.querySelectorAll('script');
                            scripts.forEach(script => {
                                if (script.textContent.trim().length > 0) {
                                    try { new Function(script.textContent)(); } catch(e){ console.error('Script eval error', e); }
                                }
                            });
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            document.getElementById('main-container').innerHTML = '<div class="error-message">Error loading content: ' + error.message + '. Please try refreshing the page.</div>';
                        });
                    }
                });
            });

            // Handle browser back/forward
            window.addEventListener('popstate', function() {
                let fetchUrl = location.pathname;
                console.log('Popstate fetching URL:', fetchUrl); // Debug
                
                fetch(fetchUrl, {headers: { 'X-Requested-With':'XMLHttpRequest'}})
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.statusText);
                        }
                        return response.text();
                    })
                    .then(html => {
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = html;
                        const newContent = tempDiv.querySelector('#main-container');
                        if (newContent) {
                            document.getElementById('main-container').innerHTML = newContent.innerHTML;
                            setActiveNav(location.pathname.replace(/^\//, ''));
                            
                            const scripts = tempDiv.querySelectorAll('script');
                            scripts.forEach(script => {
                                if (script.textContent.trim().length > 0) {
                                    try { new Function(script.textContent)(); } catch(e){ console.error('Script eval error', e); }
                                }
                            });
                        }
                    });
            });
            
            // Report modal functionality: only attach if modal exists on the page
            const modal = document.getElementById('report-modal');
            if (modal) {
                const closeBtn = modal.querySelector('.close');
                const cancelBtn = modal.querySelector('.cancel-btn');
                const reportForm = document.getElementById('report-form');

                // Close modal when clicking X or Cancel
                if (closeBtn) closeBtn.addEventListener('click', function() { modal.style.display = 'none'; });
                if (cancelBtn) cancelBtn.addEventListener('click', function() { modal.style.display = 'none'; });

                // Close modal when clicking outside of it
                window.addEventListener('click', function(event) {
                    if (event.target === modal) { modal.style.display = 'none'; }
                });

                // Handle report form submission
                if (reportForm) reportForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const reportMessage = document.getElementById('report-message');
                    if (reportMessage) reportMessage.innerHTML = '<div class="alert alert-info">Submitting your report...</div>';

                    fetch('ajax/submit_report.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (reportMessage) {
                            if (data.success) {
                                reportMessage.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                                reportForm.reset();
                                setTimeout(function() { modal.style.display = 'none'; }, 3000);
                            } else {
                                reportMessage.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
                            }
                        }
                    })
                    .catch(() => { if (reportMessage) reportMessage.innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>'; });
                });
            }
        });
    </script>
</body>
</html>