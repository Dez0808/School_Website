<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentUsername = 'Guest';
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && isset($_SESSION["id"])) {
    // Include database connection to get username
    include_once "Demo_DBConnection.php";

    $user_id = $_SESSION["id"];
    $sql = "SELECT First_Name FROM register WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $currentUsername = $row['First_Name'];
    }

    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website - Now with Chat</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /*
 * Lagro High School - Chat Interface Styles
 * Designed to match school branding and existing pages
 */

        /* Import Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap');

        /* Chat Interface Variables */
        :root {
            /* School color scheme */
            --primary: rgb(32, 91, 62);
            --primary-dark: rgb(24, 68, 47);
            --primary-light: rgba(32, 91, 62, 0.1);
            --secondary: rgb(52, 140, 81);
            --secondary-light: rgba(52, 140, 81, 0.15);
            --gold: #D4AF37;
            --gold-light: rgba(212, 175, 55, 0.15);
            --white: #ffffff;
            --gray-light: #f5f5f5;
            --gray: #636e72;
            --dark: #2d3436;
            --accent-color: #a0e4ff;
            --off-white: #f8f9fa;

            /* Typography */
            --font-heading: 'Cormorant Garamond', serif;
            --font-body: 'Poppins', sans-serif;

            /* Spacing */
            --space-xs: 0.5rem;
            --space-sm: 1rem;
            --space-md: 2rem;

            /* Transitions */
            --transition-fast: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --transition-medium: 0.5s ease;
            --box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --border-radius-sm: 8px;
        }

        /* Converted chat container to full-height sidebar */
        #chat-container {
            position: fixed;
            top: 0;
            right: 0;
            width: 400px;
            height: 100dvh;
            min-height: -webkit-fill-available;
            background-color: var(--white);
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            font-family: var(--font-body);
            border-left: 3px solid var(--gold);
        }

        #chat-container.closed {
            transform: translateX(100%);
        }

        /* Added overlay for mobile devices */
        #chat-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        #chat-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        #chat-header {
            padding: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--gold);
            position: relative;
            flex-shrink: 0;
        }

        #chat-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-image: linear-gradient(90deg, var(--gold), transparent, var(--gold));
            opacity: 0.7;
        }

        #chat-notification {
            background-color: var(--gold);
            color: var(--dark);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            margin-left: 10px;
            visibility: hidden;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        #chat-notification.show {
            visibility: visible;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        #chat-header-right {
            display: flex;
            align-items: center;
        }

        #chat-header-title {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: var(--font-heading);
            font-weight: 600;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }

        .close-chat {
            transition: var(--transition-fast);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            font-size: 22px;
            border: none;
            background: transparent;
            position: relative;
            color: var(--white);
            text-align: center;
        }

        .fa-times {
            padding-top: 8px;
        }

        .close-chat:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        .close-chat i {
            display: block;
            line-height: 1;
        }

        #chat-type-selector {
            background: var(--white);
            border: none;
            padding: 15px 20px;
            width: 100%;
            border-bottom: 1px solid var(--gray-light);
            font-family: var(--font-body);
            color: var(--dark);
            font-size: 0.95rem;
            outline: none;
            cursor: pointer;
            transition: var(--transition-fast);
            position: relative;
            background-image: linear-gradient(to right, var(--primary-light), transparent);
            background-size: 0 100%;
            background-repeat: no-repeat;
            background-position: left;
            flex-shrink: 0;
        }

        #chat-type-selector:focus {
            background-size: 100% 100%;
        }

        #chat-type-selector option {
            background-color: var(--white);
            color: var(--dark);
        }

        #announcement-notice {
            background-color: var(--gold-light);
            border-left: 4px solid var(--gold);
            padding: 12px 20px;
            margin-bottom: 0;
            display: none;
            font-size: 0.85rem;
            color: var(--dark);
            animation: fadeIn 0.3s ease;
            flex-shrink: 0;
        }

        /* Removed AI assistant notice styles as AI features are being removed */

        /* Updated messages container for full sidebar height */
        #chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-color: var(--off-white);
            background-image:
                radial-gradient(circle at 25px 25px, rgba(32, 91, 62, 0.03) 2%, transparent 0%),
                radial-gradient(circle at 75px 75px, rgba(212, 175, 55, 0.03) 2%, transparent 0%);
            background-size: 100px 100px;
            min-height: 0;
            overflow-x: hidden;
        }

        /* Scrollbar styling */
        #chat-messages::-webkit-scrollbar {
            width: 8px;
        }

        #chat-messages::-webkit-scrollbar-track {
            background: var(--gray-light);
        }

        #chat-messages::-webkit-scrollbar-thumb {
            background-color: var(--gray);
            border-radius: 20px;
        }

        .message {
            max-width: 80%;
            padding: 12px 15px;
            border-radius: var(--border-radius-sm);
            position: relative;
            font-size: 0.95rem;
            line-height: 1.5;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: var(--transition-fast);
        }

        .message:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .message.sent {
            background-color: var(--secondary-light);
            align-self: flex-end;
            border-bottom-right-radius: 4px;
            border-right: 2px solid var(--secondary);
        }

        .message.received {
            background-color: var(--white);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            border-left: 2px solid var(--primary);
        }

        .message .time {
            font-size: 10px;
            color: var(--gray);
            margin-top: 5px;
            text-align: right;
            font-weight: 300;
        }

        .message .sender {
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 12px;
            color: var(--primary-dark);
            position: relative;
            display: inline-block;
            padding-bottom: 2px;
        }

        .message .sender::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: var(--gold);
            opacity: 0.5;
        }

        .message .message-content {
            word-break: break-word;
        }

        .message .status {
            font-style: italic;
            font-size: 9px;
            margin-right: 5px;
            color: var(--gray);
        }

        #chat-form {
            display: flex;
            padding: 20px;
            border-top: 1px solid var(--gray-light);
            background-color: var(--white);
            position: relative;
            flex-shrink: 0;
            gap: 12px;
            align-items: center;
            /* Added box-sizing to ensure proper width calculation */
            box-sizing: border-box;
            width: 100%;
            min-height: 85px;
        }

        #chat-form::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--primary-light), transparent);
            opacity: 0.3;
        }

        #chat-input {
            flex: 1;
            border: 1px solid var(--gray-light);
            border-radius: 20px;
            padding: 12px 18px;
            outline: none;
            font-family: var(--font-body);
            font-size: 0.95rem;
            color: var(--dark);
            transition: var(--transition-fast);
            background-color: var(--off-white);
            min-width: 0;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            display: block;
        }

        #chat-input:focus {
            border-color: var(--secondary-light);
            box-shadow: 0 0 0 3px var(--secondary-light);
        }

        #chat-input::placeholder {
            color: var(--gray);
            opacity: 0.7;
        }

        #chat-submit {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: var(--transition-fast);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
            margin-left: 0;
        }

        #chat-submit:hover:not(:disabled) {
            transform: translateY(-2px) rotate(5deg);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
        }

        #chat-submit:disabled {
            background: linear-gradient(135deg, #cccccc, #dddddd);
            cursor: not-allowed;
            box-shadow: none;
        }

        #chat-submit i {
            font-size: 18px;
            transform: translateX(1px);
        }

        /* Updated toggle button for sidebar design */
        #chat-toggle {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            border: none;
            border-radius: 8px 0 0 8px;
            width: 50px;
            height: 120px;
            box-shadow: -3px 0 15px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 8px;
            z-index: 998;
            transition: var(--transition-fast);
            border-left: 2px solid var(--gold);
            writing-mode: vertical-rl;
            text-orientation: mixed;
            padding: 15px 0;
        }

        #chat-toggle.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        /* Removed circular border animation, added side tab hover effect */
        #chat-toggle:hover {
            transform: translateY(-50%) translateX(-5px);
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, var(--secondary), var(--primary));
        }

        #chat-toggle i {
            font-size: 24px;
            writing-mode: horizontal-tb;
        }

        /* Updated notification badge position for side tab */
        #chat-toggle-notification {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--gold);
            color: var(--dark);
            border-radius: 50%;
            min-width: 22px;
            height: 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
            visibility: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            border: 2px solid var(--white);
        }

        /* Responsive adjustments for tablets and mobile */
        @media (max-width: 1024px) {
            #chat-container {
                width: 380px;
            }

            /* Adjusted side tab for tablets */
            #chat-toggle {
                width: 45px;
                height: 110px;
            }
        }

        @media (max-width: 768px) {
            #chat-container {
                width: 100%;
                max-width: 400px;
                height: 100dvh;
                height: -webkit-fill-available;
            }

            /* Adjusted side tab for mobile */
            #chat-toggle {
                width: 42px;
                height: 100px;
            }

            #chat-toggle i {
                font-size: 22px;
            }

            /* Reduced button size to give more room for input */
            #chat-submit {
                width: 45px;
                height: 45px;
                flex-shrink: 0;
            }

            #chat-submit i {
                font-size: 18px;
            }

            #chat-input {
                font-size: 16px;
                padding: 12px 16px;
                border-radius: 22px;
                min-height: 45px;
                height: 45px;
                /* Ensure input takes available space */
                flex: 1;
                min-width: 100px;
            }

            #chat-form {
                padding: 15px;
                gap: 10px;
                /* Ensure form doesn't overflow */
                box-sizing: border-box;
                width: 100%;
                min-height: 75px;
            }
        }

        @media (max-width: 480px) {
            #chat-container {
                width: 100%;
                max-width: 100%;
                border-left: none;
                height: 100dvh;
                height: -webkit-fill-available;
            }

            /* Keep side tab design on small mobile, just smaller */
            #chat-toggle {
                width: 40px;
                height: 90px;
                top: 50%;
                transform: translateY(-50%);
            }

            #chat-toggle:hover {
                transform: translateY(-50%) translateX(-5px);
            }

            /* Further reduced button size for very small screens */
            #chat-submit {
                width: 42px;
                height: 42px;
                flex-shrink: 0;
            }

            #chat-submit i {
                font-size: 16px;
            }

            #chat-input {
                font-size: 16px;
                padding: 12px 14px;
                border-radius: 21px;
                min-height: 42px;
                height: 42px;
                /* Ensure input is visible on smallest screens */
                flex: 1;
                min-width: 80px;
            }

            #chat-form {
                padding: 12px;
                gap: 8px;
                /* Ensure proper sizing on small screens */
                box-sizing: border-box;
                width: 100%;
                min-height: 66px;
            }
        }

        /* Status indicator */
        .message .status {
            position: relative;
            padding-left: 15px;
        }

        .message .status::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--gray);
        }

        /* Gold status color for success */
        .message .status.success::before {
            background-color: var(--gold);
        }

        /* School branding stamp */
        #chat-container::after {
            content: '';
            position: absolute;
            bottom: 80px;
            right: 20px;
            width: 50px;
            height: 50px;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            z-index: 0;
            opacity: 0.05;
            background-image: radial-gradient(circle, var(--gold) 20%, transparent 21%),
                radial-gradient(circle, var(--gold) 20%, transparent 21%),
                radial-gradient(circle, transparent 75%, var(--gold) 75%),
                radial-gradient(circle, transparent 75%, var(--gold) 75%);
            background-size: 10px 10px;
            pointer-events: none;
        }

        /* Extra decorative patterns */
        #chat-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(45deg, rgba(255, 255, 255, 0.05) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.05) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(255, 255, 255, 0.05) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(255, 255, 255, 0.05) 75%);
            background-size: 20px 20px;
            opacity: 0.3;
            pointer-events: none;
        }

        /* Typing indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            margin-top: 5px;
        }

        .typing-indicator span {
            height: 8px;
            width: 8px;
            margin: 0 1px;
            background-color: var(--gray);
            border-radius: 50%;
            display: inline-block;
            opacity: 0.4;
        }

        .typing-indicator span:nth-child(1) {
            animation: pulse 1s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation: pulse 1s infinite 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation: pulse 1s infinite 0.4s;
        }
    </style>
</head>

<body>
    <!-- Added overlay for mobile backdrop -->
    <div id="chat-overlay"></div>

    <!-- Chat Toggle Button -->
    <button id="chat-toggle">
        <i class="fas fa-comments"></i>
        <div id="chat-toggle-notification">0</div>
    </button>

    <!-- Chat Interface -->
    <div id="chat-container" class="closed">
        <div id="chat-header">
            <div id="chat-header-title">Chat</div>
            <div id="chat-header-right">
                <div id="chat-notification">0</div>
                <i class="fas fa-times close-chat"></i>
            </div>
        </div>

        <select id="chat-type-selector">
            <option value="community">Community Chat</option>
            <option value="announcements">Announcements</option>
        </select>

        <div id="announcement-notice">
            Only administrators can post to the announcement channel.
        </div>

        <div id="chat-messages"></div>

        <form id="chat-form">
            <input type="text" id="chat-input" placeholder="Type a message..." autocomplete="off">
            <button type="submit" id="chat-submit">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <script>
        const CURRENT_USER = <?php echo json_encode($currentUsername); ?>;

        let currentChatType = 'community';
        let notificationCount = 0;
        let pollingInterval = null;
        let lastMessageId = 0;
        let displayedMessageIds = new Set();

        console.log('[v0] Current user:', CURRENT_USER);

        document.addEventListener('DOMContentLoaded', function() {
            initChat();
        });

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();

            if (message === '') return;

            const username = CURRENT_USER;

            console.log('[v0] Sending message as:', username);

            // Clear input field
            input.value = '';

            // Prepare form data
            const formData = new FormData();
            formData.append('message', message);
            formData.append('username', username);

            // Send to server
            fetch(getSendUrl(), {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // For announcement channel, check if user is allowed to post
                    if (currentChatType === 'announcements' && data.status === 'error') {
                        const messagesContainer = document.getElementById('chat-messages');
                        const errorMessage = document.createElement('div');
                        errorMessage.className = 'message received';
                        errorMessage.innerHTML = `
                            <div class="sender">System</div>
                            <div class="message-content">${escapeHtml(data.message || "Only administrators can post to the announcement channel.")}</div>
                            <div class="time">${formatTime(new Date())}</div>
                        `;
                        messagesContainer.appendChild(errorMessage);
                    }

                    setTimeout(() => {
                        checkForNewMessages();
                    }, 300);
                })
                .catch(error => {
                    console.error('[v0] Error sending message:', error);
                });
        }

        function checkForNewMessages() {
            const url = getLoadUrl();
            if (!url) return;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const messagesContainer = document.getElementById('chat-messages');
                    const isChatClosed = document.getElementById('chat-container').classList.contains('closed');
                    
                    let newMessagesCount = 0;

                    // Process each message from the server
                    data.forEach(message => {
                        if (message.sender === 'System' || message.sender === 'system') {
                            return;
                        }

                        // Create a unique identifier for the message
                        const messageId = message.id || `${message.sender}-${message.time}-${message.message}`;
                        
                        // Skip if we've already displayed this message
                        if (displayedMessageIds.has(messageId)) {
                            return;
                        }

                        // Mark this message as displayed
                        displayedMessageIds.add(messageId);
                        newMessagesCount++;

                        // Create and append the new message
                        const isCurrentUser = message.sender === CURRENT_USER;
                        const messageClass = isCurrentUser ? 'sent' : 'received';
                        
                        const messageElement = document.createElement('div');
                        messageElement.className = `message ${messageClass}`;
                        messageElement.setAttribute('data-message-id', messageId);
                        messageElement.innerHTML = `
                            ${!isCurrentUser ? `<div class="sender">${escapeHtml(message.sender)}</div>` : ''}
                            <div class="message-content">${escapeHtml(message.message)}</div>
                            <div class="time">${message.time}</div>
                        `;
                        
                        messagesContainer.appendChild(messageElement);

                        // Update lastMessageId if this message has an ID
                        if (message.id && message.id > lastMessageId) {
                            lastMessageId = message.id;
                        }
                    });

                    // Only scroll and update notifications if there were new messages
                    if (newMessagesCount > 0) {
                        console.log('[v0] Appended', newMessagesCount, 'new message(s)');
                        
                        // Scroll to bottom if chat is open
                        if (!isChatClosed) {
                            scrollToBottom();
                        } else {
                            // Update notification count if chat is closed
                            incrementNotification(newMessagesCount);
                        }
                    }
                })
                .catch(error => {
                    console.error('[v0] Error checking for new messages:', error);
                });
        }

        function startPolling() {
            // Clear any existing interval first
            if (pollingInterval) {
                clearInterval(pollingInterval);
            }

            // Check for new messages every 800ms
            pollingInterval = setInterval(() => {
                checkForNewMessages();
            }, 800);

            console.log('[v0] Started polling for new messages');
        }

        function incrementNotification(count = 1) {
            notificationCount += count;

            // Update header notification
            const notification = document.getElementById('chat-notification');
            notification.textContent = notificationCount;
            notification.classList.add('show');

            // Update toggle button notification
            const toggleNotification = document.getElementById('chat-toggle-notification');
            toggleNotification.textContent = notificationCount;
            toggleNotification.classList.add('show');
        }

        function resetNotifications() {
            notificationCount = 0;

            // Reset header notification
            const notification = document.getElementById('chat-notification');
            notification.textContent = '0';
            notification.classList.remove('show');

            // Reset toggle button notification
            const toggleNotification = document.getElementById('chat-toggle-notification');
            toggleNotification.textContent = '0';
            toggleNotification.classList.remove('show');
        }

        function scrollToBottom() {
            const messagesContainer = document.getElementById('chat-messages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // New function to format time in UTC+8
        function formatTime(date) {
            // Convert to UTC+8
            const utc8Date = new Date(date.getTime() + (8 * 60 * 60 * 1000));

            return utc8Date.toLocaleString('en-US', {
                month: 'numeric',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                hour12: true,
                timeZone: 'UTC'
            });
        }

        function initChat() {
            // Chat toggle button
            document.getElementById('chat-toggle').addEventListener('click', toggleChat);

            document.querySelector('.close-chat').addEventListener('click', function(e) {
                e.stopPropagation();
                closeChat();
            });

            document.getElementById('chat-overlay').addEventListener('click', closeChat);

            // Chat type selector
            document.getElementById('chat-type-selector').addEventListener('change', function() {
                currentChatType = this.value;

                lastMessageId = 0;
                displayedMessageIds.clear();

                // Show/hide appropriate notices
                const announcementNotice = document.getElementById('announcement-notice');
                announcementNotice.style.display = currentChatType === 'announcements' ? 'block' : 'none';

                // Clear and reload messages
                document.getElementById('chat-messages').innerHTML = '';
                loadInitialMessages();
            });

            // Message form submission
            document.getElementById('chat-form').addEventListener('submit', function(e) {
                e.preventDefault();
                sendMessage();
            });

            // Load initial messages
            loadInitialMessages();

            // Start polling for new messages
            startPolling();
        }

        function toggleChat() {
            const chatContainer = document.getElementById('chat-container');

            if (chatContainer.classList.contains('closed')) {
                openChat();
            } else {
                closeChat();
            }
        }

        function openChat() {
            const chatContainer = document.getElementById('chat-container');
            const chatToggle = document.getElementById('chat-toggle');
            const chatOverlay = document.getElementById('chat-overlay');

            chatContainer.classList.remove('closed');
            chatToggle.classList.add('hidden');

            // Show overlay on mobile devices
            if (window.innerWidth <= 768) {
                chatOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Reset notification count
            resetNotifications();

            // Scroll to bottom
            scrollToBottom();
        }

        function closeChat() {
            const chatContainer = document.getElementById('chat-container');
            const chatToggle = document.getElementById('chat-toggle');
            const chatOverlay = document.getElementById('chat-overlay');

            chatContainer.classList.add('closed');
            chatToggle.classList.remove('hidden');
            chatOverlay.classList.remove('active');
            
            document.body.style.overflow = '';
        }

        function getLoadUrl() {
            if (currentChatType === 'community') return 'load_messages.php';
            if (currentChatType === 'announcements') return 'load_messages2.php';
            return null;
        }

        function getSendUrl() {
            if (currentChatType === 'community') return 'send_message.php';
            if (currentChatType === 'announcements') return 'send_message2.php';
            return null;
        }

        function loadInitialMessages() {
            const url = getLoadUrl();
            if (!url) return;

            const messagesContainer = document.getElementById('chat-messages');
            messagesContainer.innerHTML = '<div class="message received"><div class="sender">System</div><div class="message-content">Loading messages...</div></div>';

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    messagesContainer.innerHTML = '';
                    
                    // Add all messages and track them
                    data.forEach(message => {
                        if (message.sender === 'System' || message.sender === 'system') {
                            return;
                        }

                        const messageId = message.id || `${message.sender}-${message.time}-${message.message}`;
                        displayedMessageIds.add(messageId);

                        const isCurrentUser = message.sender === CURRENT_USER;
                        const messageClass = isCurrentUser ? 'sent' : 'received';
                        
                        const messageElement = document.createElement('div');
                        messageElement.className = `message ${messageClass}`;
                        messageElement.setAttribute('data-message-id', messageId);
                        messageElement.innerHTML = `
                            ${!isCurrentUser ? `<div class="sender">${escapeHtml(message.sender)}</div>` : ''}
                            <div class="message-content">${escapeHtml(message.message)}</div>
                            <div class="time">${message.time}</div>
                        `;
                        
                        messagesContainer.appendChild(messageElement);

                        // Update lastMessageId
                        if (message.id && message.id > lastMessageId) {
                            lastMessageId = message.id;
                        }
                    });

                    scrollToBottom();
                    console.log('[v0] Loaded', data.length, 'initial messages');
                })
                .catch(error => {
                    console.error('[v0] Error loading initial messages:', error);
                    messagesContainer.innerHTML = '<div class="message received"><div class="sender">System</div><div class="message-content">Failed to load messages. Please refresh the page.</div></div>';
                });
        }
    </script>
</body>

</html>
