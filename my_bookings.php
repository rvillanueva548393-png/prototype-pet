<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - My Bookings</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF8A5B; 
            --primary-hover: #e07449;
            --bg-color: #FCF9F5; 
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --card-bg: #FFFFFF;
            --success: #4DB6AC;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 90px; }

        /* HEADER */
        .header {
            background: white; padding: 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10;
        }
        .header h1 { font-size: 18px; font-weight: 800; flex: 1; text-align: center; }
        .back-btn { text-decoration: none; color: var(--text-main); font-size: 20px; font-weight: bold; width: 30px; visibility: hidden; }
        .spacer { width: 30px; }

        /* TABS */
        .tabs {
            display: flex; background: white; border-bottom: 2px solid #EBEBEB; margin-bottom: 20px;
        }
        .tab {
            flex: 1; text-align: center; padding: 15px 0; font-size: 15px; font-weight: 800;
            color: var(--text-light); cursor: pointer; transition: 0.3s;
        }
        .tab.active { color: var(--primary); border-bottom: 3px solid var(--primary); }

        .container { padding: 0 20px; }

        /* BOOKING CARDS */
        .booking-card {
            background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px; border: 1.5px solid transparent; transition: 0.3s;
        }
        .booking-card.active-job { border-color: var(--primary); background: #FFFDFB; }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1.5px dashed #EBEBEB; padding-bottom: 15px; }
        .dates { font-size: 13px; font-weight: 800; color: var(--text-main); }
        .status-badge {
            padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase;
        }
        .status-active { background: rgba(255, 138, 91, 0.1); color: var(--primary); }
        .status-completed { background: rgba(77, 182, 172, 0.1); color: var(--success); }

        .sitter-info { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .sitter-img { width: 60px; height: 60px; border-radius: 12px; object-fit: cover; }
        .sitter-details h3 { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
        .sitter-details p { font-size: 13px; color: var(--text-light); font-weight: 600; }
        .price { font-size: 16px; font-weight: 800; color: var(--text-main); margin-top: 5px; }

        .btn-action {
            display: block; width: 100%; text-align: center; background: var(--primary); color: white;
            padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 800; text-decoration: none;
            transition: 0.2s;
        }
        .btn-action:hover { background: var(--primary-hover); }
        .btn-secondary {
            background: #EBEBEB; color: var(--text-main);
        }

        /* MASTER BOTTOM NAV */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 10px 15px;
            display: flex; justify-content: space-around; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); z-index: 100;
        }
        .nav-item { 
            text-align: center; color: #8E8E8E; font-size: 11px; text-decoration: none; 
            display: flex; flex-direction: column; align-items: center; gap: 4px; 
        }
        .nav-item.active { color: #FF8A5B; font-weight: 800; }
        .nav-icon { font-size: 22px; line-height: 1; filter: grayscale(100%); opacity: 0.5; transition: 0.2s; }
        .nav-item.active .nav-icon { filter: grayscale(0%); opacity: 1; }

        /* Tab Content Hiding */
        #completed-content { display: none; }
    </style>
</head>
<body>

    <div class="header">
        <a href="#" class="back-btn">←</a>
        <h1>My Bookings</h1>
        <div class="spacer"></div>
    </div>

    <div class="tabs">
        <div class="tab active" onclick="switchTab('upcoming')" id="tab-upcoming">Upcoming / Active</div>
        <div class="tab" onclick="switchTab('completed')" id="tab-completed">Completed</div>
    </div>

    <div class="container">
        
        <div id="upcoming-content">
            <div class="booking-card active-job">
                <div class="card-header">
                    <span class="dates">Today - Oct 15</span>
                    <span class="status-badge status-active">Active Now</span>
                </div>
                <div class="sitter-info">
                    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=150&q=80" class="sitter-img" alt="Sitter">
                    <div class="sitter-details">
                        <h3>Pawsitive Care by Neil</h3>
                        <p>Sitting for Max (Dog)</p>
                        <div class="price">₱135.00</div>
                    </div>
                </div>
                <a href="paw_dates.php" class="btn-action">View Live Paw-Dates 📸</a>
            </div>

            <div class="booking-card">
                <div class="card-header">
                    <span class="dates">Dec 20 - Dec 24</span>
                    <span class="status-badge" style="background:#FFF3E0; color:#F57C00;">Upcoming</span>
                </div>
                <div class="sitter-info">
                    <img src="https://images.unsplash.com/photo-1537151608804-ea2f1ea14a15?auto=format&fit=crop&w=150&q=80" class="sitter-img" alt="Sitter">
                    <div class="sitter-details">
                        <h3>Safe Paws Davao</h3>
                        <p>Sitting for Max (Dog)</p>
                        <div class="price">₱156.00</div>
                    </div>
                </div>
                <a href="messages.php" class="btn-action btn-secondary">Message Sitter</a>
            </div>
        </div>

        <div id="completed-content">
            <div class="booking-card">
                <div class="card-header">
                    <span class="dates">Aug 10 - Aug 12</span>
                    <span class="status-badge status-completed">Completed</span>
                </div>
                <div class="sitter-info">
                    <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=150&q=80" class="sitter-img" alt="Sitter">
                    <div class="sitter-details">
                        <h3>Happy Tails Home Sitting</h3>
                        <p>Sitting for Max (Dog)</p>
                        <div class="price">₱320.00</div>
                    </div>
                </div>
                <a href="#" class="btn-action btn-secondary">Leave a Review ⭐</a>
            </div>
        </div>

    </div>

    <nav class="bottom-nav">
        <a href="home.php" class="nav-item">
            <div class="nav-icon">🏠</div> Home
        </a>
        <a href="map.php" class="nav-item">
            <div class="nav-icon">📍</div> Map
        </a>
        <a href="my_bookings.php" class="nav-item active">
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
        function switchTab(tabName) {
            // Reset Tabs
            document.getElementById('tab-upcoming').classList.remove('active');
            document.getElementById('tab-completed').classList.remove('active');
            
            // Hide Content
            document.getElementById('upcoming-content').style.display = 'none';
            document.getElementById('completed-content').style.display = 'none';

            // Activate Selected Tab
            document.getElementById('tab-' + tabName).classList.add('active');
            document.getElementById(tabName + '-content').style.display = 'block';
        }
    </script>
</body>
</html>