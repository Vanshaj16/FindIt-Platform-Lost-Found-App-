<?php
// Simple Chatbot API for FindIt
// - If OPENAI_API_KEY is present in env/constant and cURL is enabled, use OpenAI Chat Completions.
// - Otherwise, fall back to rule-based responses.

header('Content-Type: application/json');

session_start();
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
if ($message === '') {
    echo json_encode(['success' => false, 'reply' => 'Please type a message.']);
    exit;
}

// Basic rate limiting per session (1 req / 1s)
$now = time();
if (isset($_SESSION['chat_last']) && ($now - $_SESSION['chat_last']) < 1) {
    usleep(250000); // 250ms
}
$_SESSION['chat_last'] = $now;

// Maintain short history in session for better continuity
if (!isset($_SESSION['chat_history'])) { $_SESSION['chat_history'] = []; }
$_SESSION['chat_history'][] = ['role' => 'user', 'content' => $message];
if (count($_SESSION['chat_history']) > 12) { $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -12); }

// Helper: rule-based fallback
function rule_based_reply($text) {
    $t = strtolower($text);
    // quick intents
    if (strpos($t, 'hello') !== false || strpos($t, 'hi') !== false) {
        return "Hi! How can I help you with lost or found items today?";
    }
    if (strpos($t, 'report lost') !== false || (strpos($t, 'lost') !== false && strpos($t, 'report') !== false)) {
        return "To report a lost item, open Report Lost and fill title, category, date lost, location, description, and optional photo. We'll list it so others can find it.";
    }
    if (strpos($t, 'report found') !== false || (strpos($t, 'found') !== false && strpos($t, 'report') !== false)) {
        return "To report a found item, use Report Found and provide the date/location and a brief description so the owner can identify it.";
    }
    if (strpos($t, 'how') !== false && (strpos($t, 'work') !== false || strpos($t, 'works') !== false)) {
        return "FindIt lets you post lost/found items and browse listings. Use filters (category/date/location) or search by name, then contact/report as needed.";
    }
    if (strpos($t, 'search') !== false || strpos($t, 'filter') !== false) {
        return "On Lost/Found pages, use the search bar for item name and open Filters to filter by category, date, and location.";
    }
    if (strpos($t, 'contact') !== false || strpos($t, 'support') !== false || strpos($t, 'help') !== false) {
        return "For help, check the footer contact info or the Profile page. Tell me what you need and I can guide you.";
    }
    if (strpos($t, 'status') !== false || strpos($t, 'submitted') !== false) {
        return "After you submit a report, it appears in the listings (latest first). Admins can review reports made against listings in case of issues.";
    }
    return "I can help with reporting lost/found items, searching listings, and using filters. What would you like to do?";
}

// Try OpenAI if configured
$apiKey = getenv('OPENAI_API_KEY');
if (defined('OPENAI_API_KEY')) { $apiKey = OPENAI_API_KEY; }
$useOpenAI = $apiKey && function_exists('curl_init');

if ($useOpenAI) {
    // Build messages with system prompt
    $messages = [
        ['role' => 'system', 'content' => 'You are FindIt Assistant, a concise helper for a lost & found website.\n- Keep replies under 80 words.\n- Guide users to Report Lost, Report Found, or to Lost/Found listings with filters (category, date, location).\n- Never output code; give clear steps.\n- If asked about account or moderation, say admins review reports.'],
    ];
    foreach ($_SESSION['chat_history'] as $m) { $messages[] = $m; }

    $payload = json_encode([
        'model' => 'gpt-4o-mini',
        'messages' => $messages,
        'temperature' => 0.3,
        'max_tokens' => 200,
    ]);

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_TIMEOUT => 15,
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err || !$resp || $code >= 400) {
        $reply = rule_based_reply($message);
        echo json_encode(['success' => true, 'reply' => $reply, 'mode' => 'fallback']);
        exit;
    }

    $data = json_decode($resp, true);
    $reply = isset($data['choices'][0]['message']['content']) ? $data['choices'][0]['message']['content'] : rule_based_reply($message);
    $_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];
    echo json_encode(['success' => true, 'reply' => $reply, 'mode' => 'openai']);
    exit;
}

// Fallback path
$reply = rule_based_reply($message);
$_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];

echo json_encode(['success' => true, 'reply' => $reply, 'mode' => 'rule-based']);
