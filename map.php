<?php
// MOCK DATA: Sitter locations in Davao City
$sitters = [
    [
        "id" => 1,
        "name" => "Shiba Inu Davao",
        "lat" => 7.0736, // Davao City coordinates
        "lng" => 125.6110,
        "price" => '₱45',
        "rating" => 4.9,
        "match_score" => 98,
        "image" => "https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=150&q=80"
    ],
    [
        "id" => 2,
        "name" => "La Luna Ecoland Pet Pawlor and Hotel",
        "lat" => 7.0620,
        "lng" => 125.5940,
        "price" => '₱52',
        "rating" => 4.8,
        "match_score" => 92,
        "image" => "https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=150&q=80"
    ],
    [
        "id" => 3,
        "name" => "Tails and Whiskers Maa",
        "lat" => 7.0850,
        "lng" => 125.6250,
        "price" => '₱38',
        "rating" => 4.7,
        "match_score" => 85,
        "image" => "https://images.unsplash.com/photo-1537151608804-ea2f1ea14a15?auto=format&fit=crop&w=150&q=80"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Map View</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --primary: #FF8A5B; 
            --bg-color: #FCF9F5; 
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --badge-bg: #4DB6AC; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); height: 100vh; display: flex; flex-direction: column; overflow: hidden; }

        /* FLOATING SEARCH BAR OVER MAP */
        .top-search-bar {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 500px; z-index: 1000;
            background: white; border-radius: 30px; display: flex; align-items: center;
            padding: 12px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .top-search-bar input { border: none; outline: none; flex: 1; font-size: 14px; padding-left: 10px; font-weight: 600; }
        .back-btn { text-decoration: none; color: var(--text-main); font-weight: bold; margin-right: 10px; font-size: 18px; }

        /* MAP CONTAINER */
        #map { flex: 1; width: 100%; z-index: 1; }

        /* CUSTOM MAP POPUP (Matches your UI) */
        .leaflet-popup-content-wrapper { border-radius: 15px; padding: 0; overflow: hidden; }
        .leaflet-popup-content { margin: 0; width: 220px !important; }
        .map-card { display: flex; flex-direction: column; background: white; }
        .map-card-img { width: 100%; height: 100px; object-fit: cover; }
        .map-card-info { padding: 12px; }
        .map-card-title { font-size: 14px; font-weight: 800; color: var(--text-main); margin-bottom: 4px; }
        .map-card-meta { display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-light); }
        .map-card-price { font-size: 16px; font-weight: 800; color: var(--primary); }
        .map-badge { background: var(--badge-bg); color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px; font-weight: 700; }

  /* BOTTOM NAV */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 10px 20px;
            display: flex; justify-content: space-around; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); z-index: 5;
        }
        .nav-item { text-align: center; color: var(--text-light); font-size: 10px; text-decoration: none; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .nav-item.active { color: var(--primary); font-weight: 700; }
        .nav-icon { font-size: 22px; line-height: 1; }
        .icon-home { -webkit-mask-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>'); }
        .icon-map { -webkit-mask-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/></svg>'); }
        .icon-calendar { -webkit-mask-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg>'); }
        .icon-msg { -webkit-mask-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>'); }
    </style>
</head>
<body>

    <div class="top-search-bar">
        <a href="home.php" class="back-btn">←</a>
        <span style="color: #ccc; margin-right: 5px;">📍</span>
        <input type="text" value="Davao City, Philippines" readonly>
    </div>

    <div id="map"></div>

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

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // 1. Initialize Map centered on Davao City (Lat: 7.0736, Lng: 125.6110)
        var map = L.map('map', { zoomControl: false }).setView([7.0736, 125.6110], 13);

        // 2. Add beautiful, minimal map tiles (CartoDB Positron for a modern look)
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO',
            maxZoom: 19
        }).addTo(map);

        // 3. Import Sitter Data from PHP into JavaScript
        var sitters = <?php echo json_encode($sitters); ?>;

        // 4. Custom Icon (Orange dot matching your theme)
        var customIcon = L.divIcon({
            className: 'custom-pin',
            html: '<div style="background-color: #FF8A5B; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });

        // 5. Loop through sitters and place markers
        sitters.forEach(function(sitter) {
            var marker = L.marker([sitter.lat, sitter.lng], {icon: customIcon}).addTo(map);
            
            // 6. Create the HTML for the beautiful popup card
            var popupContent = `
                <div class="map-card">
                    <img src="${sitter.image}" class="map-card-img" alt="${sitter.name}">
                    <div class="map-card-info">
                        <div class="map-card-title">${sitter.name}</div>
                        <div class="map-card-meta">
                            <span>⭐ ${sitter.rating}</span>
                            <span class="map-badge">${sitter.match_score}% Match</span>
                        </div>
                        <div style="margin-top: 8px;">
                            <span class="map-card-price">${sitter.price}</span> <span style="font-size:10px; color:#8E8E8E;">/night</span>
                        </div>
                    </div>
                </div>
            `;
            
            marker.bindPopup(popupContent);
        });
    </script>
</body>
</html>