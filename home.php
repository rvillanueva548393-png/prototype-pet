<?php
session_start();

// MOCK DATA: List of Sitters for the Home Page
$sitters = [
    [
        "id" => 1,
        "name" => "Pawsitive Care by Neil",
        "rating" => "4.9",
        "reviews" => "128",
        "location" => "Davao City (2.5km away)",
        "price" => "45",
        "image" => "https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=400&q=80",
        "tags" => ["Boarding", "Special Care"]
    ],
    [
        "id" => 2,
        "name" => "Happy Tails Home Sitting",
        "rating" => "4.8",
        "reviews" => "84",
        "location" => "Tagum City (12km away)",
        "price" => "52",
        "image" => "https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=400&q=80",
        "tags" => ["Daycare", "House Sitting"]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Home</title>
    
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
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 90px; }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #FF8A5B, #FF6B6B);
            padding: 30px 20px 20px 20px; color: white; border-bottom-left-radius: 25px; border-bottom-right-radius: 25px;
            box-shadow: 0 4px 15px rgba(255, 138, 91, 0.2); margin-bottom: 20px;
        }
        .header h1 { font-size: 22px; font-weight: 800; margin-bottom: 5px; }
        .header p { font-size: 14px; opacity: 0.9; font-weight: 600; }

        /* SEARCH & FILTER AREA */
        .search-area { padding: 0 20px; margin-bottom: 20px; display: flex; gap: 10px; }
        .search-bar {
            flex: 1; background: white; border-radius: 15px; padding: 12px 20px;
            display: flex; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1.5px solid #EBEBEB;
        }
        .search-bar input { border: none; outline: none; width: 100%; font-size: 14px; font-family: 'Nunito', sans-serif; margin-left: 10px; }
        
        .btn-filter {
            background: white; border: 1.5px solid #EBEBEB; padding: 0 15px; border-radius: 15px;
            cursor: pointer; font-weight: 800; color: var(--primary); box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex; align-items: center; justify-content: center; font-size: 20px; transition: 0.2s;
        }
        .btn-filter:hover { border-color: var(--primary); background: #FFF9F6; }

        .container { padding: 0 20px; }
        .section-title { font-size: 18px; font-weight: 800; margin-bottom: 15px; }

        /* SITTER CARDS */
        .sitter-card {
            background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px; transition: 0.3s;
        }
        .sitter-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .sitter-img { width: 100%; height: 180px; object-fit: cover; }
        .sitter-content { padding: 15px 20px; }
        .sitter-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px; }
        .sitter-name { font-size: 16px; font-weight: 800; color: var(--text-main); }
        .sitter-rating { font-size: 13px; font-weight: 800; color: #FFA000; display: flex; align-items: center; gap: 4px; }
        .sitter-location { font-size: 13px; color: var(--text-light); margin-bottom: 10px; font-weight: 600; }
        
        .sitter-tags { display: flex; gap: 8px; margin-bottom: 15px; }
        .tag { background: #FFF3E0; color: #F57C00; font-size: 11px; padding: 4px 10px; border-radius: 12px; font-weight: 800; }

        .sitter-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1.5px dashed #EBEBEB; padding-top: 15px; }
        .sitter-price { font-size: 18px; font-weight: 800; color: var(--primary); }
        .sitter-price span { font-size: 12px; color: var(--text-light); font-weight: 600; }
        
        .btn-book {
            background: var(--primary); color: white; text-decoration: none; padding: 10px 20px;
            border-radius: 20px; font-size: 14px; font-weight: 800; transition: 0.2s;
        }
        .btn-book:hover { background: var(--primary-hover); }

        /* MASTER BOTTOM NAV (5 BUTTONS) */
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

        /* AI FILTER MODAL STYLES */
        .filter-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1000; align-items: flex-end; justify-content: center;
        }
        .filter-content {
            background: white; width: 100%; max-width: 500px; height: 85vh; border-top-left-radius: 25px; border-top-right-radius: 25px;
            padding: 25px 20px; overflow-y: auto; box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
            animation: slideUp 0.3s ease-out; padding-bottom: 90px;
        }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }

        .filter-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; position: sticky; top: 0; background: white; padding-bottom: 10px; z-index: 10; border-bottom: 1px solid #EBEBEB;}
        .filter-header h2 { font-size: 18px; font-weight: 800; color: var(--text-main); display: flex; align-items: center; gap: 8px;}
        .filter-header .close-btn { font-size: 24px; cursor: pointer; color: var(--text-light); }

        .filter-section { margin-bottom: 20px; }
        .filter-section h3 { font-size: 14px; font-weight: 800; margin-bottom: 12px; color: var(--text-main); }

        /* Selectable Chips */
        .chip-group { display: flex; flex-wrap: wrap; gap: 10px; }
        .chip {
            padding: 8px 16px; border: 1.5px solid #EBEBEB; border-radius: 20px; font-size: 13px; font-weight: 700;
            color: var(--text-light); cursor: pointer; transition: 0.2s; background: white;
        }
        .chip.active { background: var(--primary); color: white; border-color: var(--primary); }

        /* Checkboxes & Inputs */
        .check-item { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 14px; font-weight: 600; color: var(--text-main); }
        .check-item input { width: 18px; height: 18px; accent-color: var(--primary); }
        .filter-input { width: 100%; padding: 12px; border-radius: 12px; border: 1.5px solid #EBEBEB; font-size: 14px; outline: none; font-family: 'Nunito', sans-serif;}

        /* Slider */
        .price-display { font-size: 16px; font-weight: 800; color: var(--primary); margin-bottom: 10px; }
        .slider { width: 100%; accent-color: var(--primary); }

        /* Apply Button Bar */
        .filter-footer {
            position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 15px 20px;
            box-shadow: 0 -4px 15px rgba(0,0,0,0.05); display: none; gap: 15px; z-index: 1001;
        }
        .btn-outline { flex: 1; padding: 14px; border-radius: 25px; border: 1.5px solid #EBEBEB; background: white; color: var(--text-main); font-weight: 800; cursor: pointer; text-align: center;}
        .btn-ai { flex: 2; padding: 14px; border-radius: 25px; border: none; background: linear-gradient(135deg, #FF8A5B, #FF6B6B); color: white; font-weight: 800; cursor: pointer; text-align: center; display: flex; justify-content: center; align-items: center; gap: 8px; font-size: 15px;}
    </style>
</head>
<body>

    <div class="header">
        <h1>Hi, Pet Parent! 👋</h1>
        <p>Find the perfect sitter for your furry friend.</p>
    </div>

    <div class="search-area">
        <div class="search-bar">
            <span>🔍</span>
            <input type="text" placeholder="Search for sitters, daycare...">
        </div>
        <button class="btn-filter" onclick="openFilter()">⚙️</button>
    </div>

    <div class="container">
        <h2 class="section-title">Top Rated Sitters Nearby</h2>
        
        <?php foreach($sitters as $sitter): ?>
            <div class="sitter-card">
                <img src="<?php echo $sitter['image']; ?>" class="sitter-img" alt="<?php echo $sitter['name']; ?>">
                <div class="sitter-content">
                    <div class="sitter-header">
                        <h3 class="sitter-name"><?php echo $sitter['name']; ?></h3>
                        <div class="sitter-rating">⭐ <?php echo $sitter['rating']; ?> <span style="color:var(--text-light); font-weight:600;">(<?php echo $sitter['reviews']; ?>)</span></div>
                    </div>
                    <div class="sitter-location">📍 <?php echo $sitter['location']; ?></div>
                    
                    <div class="sitter-tags">
                        <?php foreach($sitter['tags'] as $tag): ?>
                            <span class="tag"><?php echo $tag; ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="sitter-footer">
                        <div class="sitter-price">₱<?php echo $sitter['price']; ?> <span>/night</span></div>
                        <a href="booking.php" class="btn-book">Book Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="ai-filter-modal" class="filter-overlay">
        <div class="filter-content">
            <div class="filter-header">
                <h2>✨ AI Smart Match Filter</h2>
                <span class="close-btn" onclick="closeFilter()">×</span>
            </div>

            <div class="filter-section">
                <h3>1. Accepted Pet Types</h3>
                <div class="chip-group">
                    <div class="chip active" onclick="toggleChip(this)">Dog</div>
                    <div class="chip" onclick="toggleChip(this)">Cat</div>
                </div>
            </div>

            <div class="filter-section">
                <h3>2. Accepted Pet Size</h3>
                <div class="chip-group">
                    <div class="chip" onclick="toggleChip(this)">Small (0-15 lbs)</div>
                    <div class="chip active" onclick="toggleChip(this)">Medium (16-40 lbs)</div>
                    <div class="chip" onclick="toggleChip(this)">Large (41+ lbs)</div>
                </div>
            </div>

            <div class="filter-section">
                <h3>3. Sitter Experience & Capability</h3>
                <label class="check-item"><input type="checkbox"> Can handle aggressive pets</label>
                <label class="check-item"><input type="checkbox" checked> Special care / Medical experience</label>
            </div>

            <div class="filter-section">
                <h3>4. Location</h3>
                <input type="text" class="filter-input" placeholder="Enter City or Address" value="Davao City">
            </div>

            <div class="filter-section">
                <h3>5. Services Needed</h3>
                <div class="chip-group">
                    <div class="chip active" onclick="toggleChip(this)">Boarding (Sitter's Home)</div>
                    <div class="chip" onclick="toggleChip(this)">Daycare</div>
                    <div class="chip" onclick="toggleChip(this)">House Sitting</div>
                </div>
            </div>

            <div class="filter-section">
                <h3>6. Max Price Rate (Per Night)</h3>
                <div class="price-display" id="price-val">₱800</div>
                <input type="range" min="150" max="2500" value="800" class="slider" oninput="updatePrice(this.value)">
            </div>

            <div class="filter-section">
                <h3>7. Availability</h3>
                <div class="chip-group">
                    <div class="chip active" onclick="toggleChip(this)">Available Now</div>
                    <div class="chip" onclick="toggleChip(this)">Specific Dates</div>
                </div>
            </div>
            
            <div style="height: 30px;"></div>
        </div>

        <div class="filter-footer" id="filter-footer">
            <button class="btn-outline" onclick="closeFilter()">Clear</button>
            <button class="btn-ai" onclick="runAiMatch()">
                <span id="ai-btn-text">Find Perfect Match</span>
            </button>
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="home.php" class="nav-item active">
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
        // --- AI FILTER LOGIC ---
        function openFilter() {
            document.getElementById('ai-filter-modal').style.display = 'flex';
            document.getElementById('filter-footer').style.display = 'flex';
        }

        function closeFilter() {
            document.getElementById('ai-filter-modal').style.display = 'none';
            document.getElementById('filter-footer').style.display = 'none';
        }

        function toggleChip(element) {
            element.classList.toggle('active');
        }

        function updatePrice(val) {
            document.getElementById('price-val').innerText = "₱" + val;
        }

        function runAiMatch() {
            let btnText = document.getElementById('ai-btn-text');
            let originalText = btnText.innerText;
            
            // Simulate AI Processing for Capstone presentation!
            btnText.innerText = "⏳ Scanning Profiles...";
            
            setTimeout(() => {
                btnText.innerText = "✨ Analyzing Reviews...";
            }, 1200);

            setTimeout(() => {
                // Close modal and show success alert!
                closeFilter();
                alert("SmartPaw-Tel AI found perfect sitters matching your exact criteria!");
                btnText.innerText = originalText; // Reset text for next time
            }, 2500);
        }
    </script>
</body>
</html>