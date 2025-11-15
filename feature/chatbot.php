<?php
// Store the content in a variable
$content = <<<'EOT'
<div class="container" id="main-container">
    <h2>FindIt Assistant</h2>
    <p>Ask our assistant for help with lost and found items.</p>
    
    <div class="chatbot-container">
        <div id="chat-messages" class="chat-messages">
            <div class="message bot">
                <div class="message-content">Hello! I'm the FindIt Assistant. How can I help you today?</div>
            </div>
        </div>
        
        <div class="chat-input">
            <form id="chat-form">
                <input type="text" id="user-input" placeholder="Type your message here..." required>
                <button type="submit" class="btn submit-btn">Send</button>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Handle chat form submission
    $("#chat-form").on("submit", function(e) {
        e.preventDefault();
        
        const userInput = $("#user-input").val().trim();
        if (userInput === "") return;
        
        // Add user message to chat
        addMessage(userInput, "user");
        
        // Clear input field
        $("#user-input").val("");
        
        // Show typing indicator
        addTypingIndicator();
        
        // Call backend API
        $.ajax({
            url: "../ajax/chatbot.php",
            method: "POST",
            dataType: "json",
            data: { message: userInput },
        }).done(function(res){
            removeTypingIndicator();
            if(res && res.success){
                addMessage(res.reply, "bot");
            } else {
                addMessage("Sorry, I had trouble replying. Please try again.", "bot");
            }
        }).fail(function(){
            removeTypingIndicator();
            addMessage("Network error. Please try again.", "bot");
        });
    });
    
    // Function to add a message to the chat
    function addMessage(message, sender) {
        const messageHTML = `
            <div class="message ${sender}">
                <div class="message-content">${message}</div>
            </div>
        `;
        $("#chat-messages").append(messageHTML);
        scrollToBottom();
    }
    
    // Function to add typing indicator
    function addTypingIndicator() {
        const typingHTML = `
            <div class="message bot typing">
                <div class="message-content">
                    <div class="typing-indicator">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        `;
        $("#chat-messages").append(typingHTML);
        scrollToBottom();
    }
    
    // Function to remove typing indicator
    function removeTypingIndicator() {
        $(".typing").remove();
    }
    
    // Function to scroll to bottom of chat
    function scrollToBottom() {
        const chatMessages = document.getElementById("chat-messages");
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // Local fallback logic is now in the API; none needed here
});
</script>
EOT;

// Include the template with the content
$content_file = 'content_chatbot.php';

// Write the content to a temporary file
file_put_contents(__DIR__ . '/content_chatbot.php', $content);

// Include the template
include 'template.php';

// Clean up the temporary file
unlink(__DIR__ . '/content_chatbot.php');