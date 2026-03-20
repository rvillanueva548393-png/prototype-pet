<?php
session_start();
$success_message = "";

// MOCK FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // In a real app, this data (photo path, notes, gps location) goes into the `paw_dates` table.
    $success_message = "Paw-date sent successfully! Your Sitter Reliability Score has increased.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Paw-dates</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF8A5B; 
            --primary-hover: #e07449;
            --bg-color: #FCF9F5; 
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --input-bg: #FFFFFF;
            --success-color: #4DB6AC; /* Teal */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 90px; }

        /* HEADER */
        .header {
            background: white; padding: 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10;
        }
        .header h1 { font-size: 18px; font-weight: 800; flex: 1; text-align: center; }
        .back-btn { text-decoration: none; color: var(--text-main); font-size: 20px; font-weight: bold; width: 30px; }
        .spacer { width: 30px; }

        .container { padding: 20px; }

        .success-msg {
            background-color: #E0F2F1; color: #00695C; padding: 15px; border-radius: 12px;
            font-size: 14px; font-weight: 700; margin-bottom: 20px; text-align: center;
            border: 1px solid #B2DFDB; display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        /* CURRENT JOB INFO */
        .job-card {
            background: white; padding: 15px; border-radius: 15px; display: flex; justify-content: space-between;
            align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px;
        }
        .job-details h3 { font-size: 16px; font-weight: 800; }
        .job-details p { font-size: 12px; color: var(--text-light); font-weight: 600; }
        .reliability-badge {
            background: rgba(77, 182, 172, 0.1); color: var(--success-color); padding: 5px 10px;
            border-radius: 10px; font-size: 12px; font-weight: 800; text-align: center;
        }

        /* UPLOAD BOX */
        .upload-section { margin-bottom: 20px; }
        .upload-section label { display: block; font-size: 14px; font-weight: 800; margin-bottom: 10px; }
        
        .upload-box {
            width: 100%; height: 200px; background-color: var(--input-bg); border: 2px dashed #D8B08C;
            border-radius: 15px; display: flex; flex-direction: column; align-items: center; justify-content: center;
            cursor: pointer; transition: 0.3s; position: relative; overflow: hidden;
        }
        .upload-box:hover { background-color: #F7EEE4; }
        .upload-icon { font-size: 40px; margin-bottom: 10px; }
        .upload-text { font-size: 14px; font-weight: 700; color: var(--text-light); }
        
        /* Hidden file input */
        #photo_upload { display: none; }
        
        /* Image Preview */
        #preview-img {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover; display: none; border-radius: 15px;
        }

        /* GPS LOCATION */
        .gps-section {
            background: white; padding: 15px; border-radius: 15px; border: 1.5px solid #EBEBEB;
            margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;
        }
        .gps-info { display: flex; align-items: center; gap: 10px; }
        .gps-info span { font-size: 20px; }
        .gps-text { font-size: 13px; font-weight: 700; color: var(--text-main); }
        .gps-status { font-size: 11px; color: var(--text-light); }
        .btn-gps {
            background: var(--input-bg); border: 1.5px solid var(--primary); color: var(--primary);
            padding: 8px 12px; border-radius: 8px; font-size: 12px; font-weight: 800; cursor: pointer;
        }

        /* NOTES TEXTAREA */
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 14px; font-weight: 800; margin-bottom: 10px; }
        .input-group textarea {
            width: 100%; height: 100px; padding: 15px; border: 1.5px solid #EBEBEB; border-radius: 12px;
            font-size: 14px; background-color: var(--input-bg); outline: none; resize: none; font-family: 'Nunito', sans-serif;
        }
        .input-group textarea:focus { border-color: var(--primary); }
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

    <div class="header">
        <a href="home.php" class="back-btn">←</a>
        <h1>Daily Paw-date</h1>
        <div class="spacer"></div>
    </div>

    <div class="container">
        
        <?php if (!empty($success_message)): ?>
            <div class="success-msg">✅ <?php echo $success_message; ?></div>
        <?php endif; ?>

        <div class="job-card">
            <div class="job-details">
                <h3>Sitting for Neil</h3>
                <p>Day 2 of 3</p>
            </div>
            <div class="reliability-badge">
                Reliability<br><span style="font-size: 16px;">99%</span>
            </div>
        </div>

        <form method="POST" action="paw_dates.php">
            
            <div class="upload-section">
                <label>Snap a Photo 📸</label>
                <div class="upload-box" onclick="document.getElementById('photo_upload').click();">
                    <div class="upload-icon">📷</div>
                    <div class="upload-text">Tap to upload photo</div>
                    <img id="preview-img" src="" alt="Preview">
                </div>
                <input type="file" id="photo_upload" name="photo_upload" accept="image/*" onchange="simulateUpload()">
            </div>

            <div class="gps-section">
                <div class="gps-info">
                    <span>📍</span>
                    <div>
                        <div class="gps-text" id="gps-location">Location Not Verified</div>
                        <div class="gps-status" id="gps-status-text">Required for owner peace of mind</div>
                    </div>
                </div>
                <button type="button" class="btn-gps" onclick="fetchGPS()">Verify GPS</button>
            </div>

            <div class="input-group">
                <label>Update Notes 📝</label>
                <textarea name="notes" placeholder="How is Neil doing? Did he eat? Go for a walk?" required></textarea>
            </div>

            <div class="bottom-bar">
                <button type="submit" class="btn-primary" id="submit-btn">Send Paw-date to Owner</button>
            </div>
        </form>
    </div>

    <script>
        // Simulates taking a photo by loading a random happy dog image when the hidden file input is clicked
        function simulateUpload() {
            const preview = document.getElementById('preview-img');
            const fileInput = document.getElementById('photo_upload');
            
            if (fileInput.files.length > 0) {
                // For prototype purposes, we'll just show a mock dog image instead of the real file 
                // to make it look professional immediately.
                preview.src = "https://images.unsplash.com/photo-1537151608804-ea2f1ea14a15?auto=format&fit=crop&w=800&q=80";
                preview.style.display = "block";
            }
        }

        // Simulates fetching device GPS coordinates and resolving to a Davao City address
        function fetchGPS() {
            const locationText = document.getElementById('gps-location');
            const statusText = document.getElementById('gps-status-text');
            const btn = document.querySelector('.btn-gps');

            locationText.innerText = "Locating...";
            btn.innerText = "⏳";
            
            // Simulate network delay
            setTimeout(() => {
                locationText.innerText = "Ecoland, Davao City";
                locationText.style.color = "#4DB6AC"; // Teal success color
                statusText.innerText = "GPS Verified ✅";
                statusText.style.color = "#4DB6AC";
                btn.style.display = "none"; // Hide button once verified
            }, 1500);
        }
    </script>
</body>
</html>