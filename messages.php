<?php
session_start();

// MOCK DATA: Recent Conversations
$chats = [
    [
        "id" => 1,
        "name" => "Pawsitive Care by Neil",
        "last_msg" => "Neil is doing great! I just sent you a Paw-date update. 📸",
        "time" => "10:42 AM",
        "unread" => 2,
        "image" => "https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=150&q=80"
    ],
    [
        "id" => 2,
        "name" => "Happy Tails Home Sitting",
        "last_msg" => "Thank you! I will see you and Luna next weekend.",
        "time" => "Yesterday",
        "unread" => 0,
        "image" => "https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=150&q=80"
    ],
    [
        "id" => 3,
        "name" => "Safe Paws Davao",
        "last_msg" => "Are you still looking for a sitter for the holidays?",
        "time" => "Mon",
        "unread" => 0,
        "image" => "https://images.unsplash.com/photo-1537151608804-ea2f1ea14a15?auto=format&fit=crop&w=150&q=80"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Messages</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF8A5B; 
            --primary-hover: #e07449;
            --bg-color: #FCF9F5; 
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --card-bg: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); height: 100vh; overflow: hidden; position: relative; }

        /* HEADER */
        .header {
            background: white; padding: 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10;
        }
        .header h1 { font-size: 18px; font-weight: 800; flex: 1; text-align: center; }
        .back-btn { text-decoration: none; color: var(--text-main); font-size: 20px; font-weight: bold; width: 30px; cursor: pointer;}
        .spacer { width: 30px; text-align: right; font-size: 18px; color: var(--primary); }

        /* INBOX VIEW */
        #inbox-view { height: calc(100vh - 130px); overflow-y: auto; padding-bottom: 80px; }
        .search-bar { padding: 15px 20px; }
        .search-bar input {
            width: 100%; padding: 12px 20px; border-radius: 20px; border: none;
            background: #EBEBEB; font-size: 14px; outline: none; font-family: 'Nunito', sans-serif;
        }
        
        .chat-item {
            display: flex; align-items: center; padding: 15px 20px; background: white;
            border-bottom: 1px solid #F0F0F0; cursor: pointer; transition: 0.2s;
        }
        .chat-item:hover { background: #FAFAFA; }
        .chat-avatar { width: 55px; height: 55px; border-radius: 50%; object-fit: cover; margin-right: 15px; }
        .chat-details { flex: 1; overflow: hidden; }
        .chat-header { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .chat-name { font-size: 15px; font-weight: 800; color: var(--text-main); }
        .chat-time { font-size: 11px; color: var(--text-light); font-weight: 600; }
        .chat-preview { font-size: 13px; color: var(--text-light); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-preview.bold { color: var(--text-main); font-weight: 700; }
        
        .unread-badge {
            background: var(--primary); color: white; font-size: 10px; font-weight: 800;
            padding: 2px 7px; border-radius: 10px; margin-left: 10px;
        }

        /* LIVE CHAT VIEW (Hidden by default) */
        #chat-view {
            position: absolute; top: 0; left: 100%; width: 100%; height: 100vh;
            background: var(--bg-color); transition: 0.3s ease-in-out; z-index: 20;
            display: flex; flex-direction: column;
        }
        #chat-view.active { left: 0; }
        
        .chat-area { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
        
        .bubble { max-width: 75%; padding: 12px 16px; font-size: 14px; line-height: 1.4; border-radius: 20px; position: relative; }
        .bubble-received { background: white; color: var(--text-main); align-self: flex-start; border-bottom-left-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .bubble-sent { background: var(--primary); color: white; align-self: flex-end; border-bottom-right-radius: 5px; box-shadow: 0 2px 5px rgba(255, 138, 91, 0.2); }
        .timestamp { font-size: 10px; color: var(--text-light); align-self: center; margin: 10px 0; font-weight: 600; }

        .chat-input-area {
            background: white; padding: 15px 20px; display: flex; align-items: center; gap: 10px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }
        .chat-input-area input {
            flex: 1; padding: 12px 20px; border-radius: 25px; border: 1.5px solid #EBEBEB;
            font-size: 14px; outline: none; font-family: 'Nunito', sans-serif;
        }
        .btn-send {
            background: var(--primary); color: white; border: none; width: 45px; height: 45px;
            border-radius: 50%; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center;
        }

        /* BOTTOM NAV */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 10px 20px;
            display: flex; justify-content: space-around; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); z-index: 5;
        }
        .nav-item { text-align: center; color: var(--text-light); font-size: 10px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .nav-item.active { color: var(--primary); font-weight: 700; }
        .nav-icon { font-size: 22px; line-height: 1; }
    </style>
</head>
<body>

    <div id="inbox-view">
        <div class="header">
            <div class="back-btn" style="visibility: hidden;">←</div> <h1>Messages</h1>
            <div class="spacer">⚙️</div>
        </div>

        <div class="search-bar">
            <input type="text" placeholder="Search messages...">
        </div>

        <?php foreach($chats as $chat): ?>
            <div class="chat-item" onclick="openChat('<?php echo htmlspecialchars($chat['name']); ?>')">
                <img src="<?php echo $chat['image']; ?>" class="chat-avatar" alt="Avatar">
                <div class="chat-details">
                    <div class="chat-header">
                        <span class="chat-name"><?php echo $chat['name']; ?></span>
                        <span class="chat-time"><?php echo $chat['time']; ?></span>
                    </div>
                    <div class="chat-preview <?php echo $chat['unread'] > 0 ? 'bold' : ''; ?>">
                        <?php echo $chat['last_msg']; ?>
                        <?php if($chat['unread'] > 0): ?>
                            <span class="unread-badge"><?php echo $chat['unread']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="chat-view">
        <div class="header">
            <div class="back-btn" onclick="closeChat()">←</div>
            <h1 id="active-chat-name">Sitter Name</h1>
            <div class="spacer">📞</div>
        </div>

        <div class="chat-area" id="chat-box">
            <div class="timestamp">Today, 9:30 AM</div>
            <div class="bubble bubble-received">Hi Jaspher! Just letting you know I arrived at your place. Neil was so happy to see me! 🐕</div>
            <div class="bubble bubble-sent">That's wonderful! Thank you so much Neil. Are his treats on the counter?</div>
            <div class="timestamp">Today, 10:42 AM</div>
            <div class="bubble bubble-received">Yes, I found them! Neil is doing great. I just sent you a Paw-date update. 📸</div>
        </div>

        <div class="chat-input-area">
            <span style="font-size: 22px; color: var(--text-light); cursor: pointer;">📎</span>
            <input type="text" id="msg-input" placeholder="Type a message..." onkeypress="handleKeyPress(event)">
            <button class="btn-send" onclick="sendMessage()">➤</button>
        </div>
    </div>

<nav class="bottom-nav">
    <a href="home.php" class="nav-item">
        <div class="nav-icon">🏠</div> Home
    </a>
    <a href="map.php" class="nav-item">
        <div class="nav-icon">📍</div> Map
    </a>
    <a href="my_bookings.php" class="nav-item">
        <div class="nav-icon">📅</div> Bookings
    </a>
    <a href="messages.php" class="nav-item">
        <div class="nav-icon">💬</div> Messages
    </a>
    <a href="add_pet.php" class="nav-item">
        <div class="nav-icon">👤</div> Profile
    </a>
</nav>

    <script>
        function openChat(name) {
            document.getElementById('active-chat-name').innerText = name;
            document.getElementById('chat-view').classList.add('active');
            // Scroll to bottom of chat
            var chatBox = document.getElementById('chat-box');
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function closeChat() {
            document.getElementById('chat-view').classList.remove('active');
        }

        function sendMessage() {
            var input = document.getElementById('msg-input');
            var text = input.value.trim();
            
            if (text !== "") {
                var chatBox = document.getElementById('chat-box');
                
                // Create new message bubble
                var newBubble = document.createElement('div');
                newBubble.className = 'bubble bubble-sent';
                newBubble.innerText = text;
                
                chatBox.appendChild(newBubble);
                input.value = ""; // Clear input
                
                // Scroll to bottom
                chatBox.scrollTop = chatBox.scrollHeight;

                // Simulate Sitter typing back after 2 seconds
                setTimeout(() => {
                    var replyBubble = document.createElement('div');
                    replyBubble.className = 'bubble bubble-received';
                    replyBubble.innerText = "Okay, got it! 👍";
                    chatBox.appendChild(replyBubble);
                    chatBox.scrollTop = chatBox.scrollHeight;
                }, 2000);
            }
        }

        function handleKeyPress(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        }
    </script>
</body>
</html>