<?php
// Store the content in a variable
$content = <<<EOT
<div class="container" id="main-container">
    <div class="page-header lost-header">
        <h2 class="page-title gradient-title">Lost Items</h2>
        <div class="lost-actions">
            <a href="repLost.php" class="btn submit-btn" style="background:linear-gradient(135deg,#f06b6b,#c84a46);">Report</a>
        </div>
    </div>
    <div class="search-bar-wrapper">
        <form id="search-form" class="search-bar">
            <button type="button" class="icon-btn" aria-label="Filters" title="Toggle Filters">≡</button>
            <input type="text" id="item_name" name="item_name" placeholder="Item Name" autocomplete="off" />
            <button type="submit" class="icon-btn" aria-label="Search" title="Search">🔍</button>
        </form>
    </div>
    <div class="filter-section collapsible" id="advanced-filters" style="display:none;">
        <form id="filter-form" class="filter-form">
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" class="form-control">
                    <option value="">All Categories</option>
                    <option value="electronics">Electronics</option>
                    <option value="clothing">Clothing</option>
                    <option value="accessories">Accessories</option>
                    <option value="documents">Documents</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="date">Date Lost (After):</label>
                <input type="date" id="date" name="date" class="form-control">
            </div>
            <div class="form-group">
                <label for="location">Location:</label>
                <input type="text" id="location" name="location" class="form-control" placeholder="Enter location">
            </div>
            <button type="submit" class="btn filter-btn">Filter</button>
            <button type="reset" class="btn reset-btn">Reset</button>
        </form>
    </div>
    
    <div id="lost-items-container" class="items-container lost-grid">
        <!-- Items will be loaded here via AJAX -->
        <div class="loading">Loading items...</div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Load lost items on page load
    loadLostItems();

    // Toggle filters
    $(document).on('click','.search-bar .icon-btn:first', function(){
        $('#advanced-filters').slideToggle(160);
    });

    // Basic search submit
    $('#search-form').on('submit', function(e){
        e.preventDefault();
        const nameVal = $('#item_name').val();
        const extra = $('#filter-form').serialize();
        const query = extra + '&item_name=' + encodeURIComponent(nameVal);
        loadLostItems(query);
    });
    
    // Handle filter form submission
    $("#filter-form").on("submit", function(e) {
        e.preventDefault();
        loadLostItems($(this).serialize());
    });
    
    // Handle reset button
    $("#filter-form").on("reset", function() {
        setTimeout(function() {
            loadLostItems();
        }, 10);
    });
    
    // Function to load lost items via AJAX
    function loadLostItems(filterData = "") {
        $("#lost-items-container").html('<div class="loading-spinner">Loading items...</div>');
        
        $.ajax({
            url: "../ajax/get_lost_items.php",
            type: "GET",
            data: filterData,
            success: function(response) {
                $("#lost-items-container").html(response);
            },
            error: function() {
                $("#lost-items-container").html('<div class="error-message">Error loading items. Please try again.</div>');
            }
        });
    }
    
    // Handle report button clicks
    $(document).on("click", ".report-btn", function() {
        const itemId = $(this).data("id");
        $("#report-item-id").val(itemId);
        $("#report-item-type").val("lost");
        // Unified modal present in template
        document.getElementById('report-modal').style.display = 'block';
    });
});
</script>
EOT;

// Include the template with the content
$content_file = 'content_lost.php';

// Write the content to a temporary file
// Append report modal markup (scoped to lost page only)
$content .= <<<MODAL
<div class="modal" id="report-modal" aria-hidden="true" role="dialog" aria-labelledby="reportLostModalTitle">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="reportLostModalTitle">Report Listing</h3>
            <button type="button" class="close" aria-label="Close">&times;</button>
        </div>
        <form id="report-form">
            <input type="hidden" id="report-item-id" name="item_id">
            <input type="hidden" id="report-item-type" name="item_type" value="lost">
            <div class="form-group">
                <label for="reason">Reason for reporting:</label>
                <textarea id="reason" name="reason" class="form-control" rows="4" required placeholder="Describe the issue"></textarea>
            </div>
            <div class="item-actions" style="justify-content:flex-start;border:none;padding:0;margin-top:10px;gap:12px;">
                <button type="submit" class="btn submit-btn" style="margin:0;">Submit Report</button>
                <button type="button" class="btn reset-btn" id="cancel-report" style="margin:0;">Cancel</button>
            </div>
            <div id="report-message" style="margin-top:12px;"></div>
        </form>
    </div>
</div>
<script>
// Lost page specific report modal logic
(function(){
 const modal = document.getElementById('report-modal');
 if(!modal) return;
 const closeBtn = modal.querySelector('.close');
 const cancelBtn = document.getElementById('cancel-report');
 const form = document.getElementById('report-form');
 function hide(){ modal.style.display='none'; document.body.style.overflow=''; }
 function show(){ modal.style.display='block'; document.body.style.overflow='hidden'; }
 closeBtn && closeBtn.addEventListener('click', hide);
 cancelBtn && cancelBtn.addEventListener('click', hide);
 window.addEventListener('click', e=>{ if(e.target===modal) hide(); });
 document.addEventListener('click', function(e){
     const btn = e.target.closest('.report-btn');
     if(btn){
         document.getElementById('report-item-id').value = btn.getAttribute('data-id');
         document.getElementById('report-item-type').value = 'lost';
         show();
     }
 });
 form && form.addEventListener('submit', function(ev){
     ev.preventDefault();
     const fd = new FormData(form);
     const msgBox = document.getElementById('report-message');
     msgBox.innerHTML = '<div class="loading">Submitting...</div>';
     fetch('../ajax/submit_report.php', { method:'POST', body:fd })
         .then(r=>r.json())
         .then(data=>{
             if(data.success){
                 msgBox.innerHTML = '<div class="success-message">'+data.message+'</div>';
                 form.reset();
                 setTimeout(hide, 1800);
             } else {
                 msgBox.innerHTML = '<div class="error-message">'+data.message+'</div>';
             }
         })
         .catch(()=>{ msgBox.innerHTML = '<div class="error-message">Network error. Try again.</div>'; });
 });
})();
</script>
MODAL;

file_put_contents(__DIR__ . '/content_lost.php', $content);

// Include the template
include 'template.php';

// Clean up the temporary file
unlink(__DIR__ . '/content_lost.php');