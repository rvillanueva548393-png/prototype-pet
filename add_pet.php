<?php
session_start();
$success_message = "";

// MOCK FORM SUBMISSION LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // In a real app, you would INSERT this into your `pets` database table here.
    $pet_name = $_POST['pet_name'];
    
    // Simulate saving and show a success message
    $success_message = "Awesome! " . htmlspecialchars($pet_name) . "'s profile has been created. The AI is ready to find matches!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Add Pet</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF8A5B; 
            --primary-hover: #e07449;
            --bg-color: #FCF9F5; 
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --input-bg: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 90px; }

        /* TOP HEADER */
        .header {
            background: white; padding: 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10;
        }
        .header h1 { font-size: 18px; font-weight: 800; flex: 1; text-align: center; }
        .back-btn { text-decoration: none; color: var(--text-main); font-size: 20px; font-weight: bold; width: 30px; }
        .spacer { width: 30px; } /* To balance the back button */

        /* FORM CONTAINER */
        .container { padding: 20px; }

        .success-msg {
            background-color: #D4EDDA; color: #155724; padding: 15px; border-radius: 12px;
            font-size: 14px; font-weight: 700; margin-bottom: 20px; text-align: center;
            border: 1px solid #C3E6CB;
        }

        /* PHOTO UPLOAD UI */
        .photo-upload {
            display: flex; flex-direction: column; align-items: center; margin-bottom: 25px;
        }
        .photo-circle {
            width: 100px; height: 100px; background-color: #EBEBEB; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 40px;
            color: var(--text-light); border: 2px dashed #CCC; margin-bottom: 10px; cursor: pointer;
        }
        .photo-upload span { font-size: 12px; font-weight: 700; color: var(--primary); cursor: pointer; }

        /* INPUT FIELDS */
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; }
        .input-group input, .input-group select {
            width: 100%; padding: 15px; border: 1.5px solid #EBEBEB; border-radius: 12px;
            font-size: 15px; background-color: var(--input-bg); outline: none; transition: 0.3s;
        }
        .input-group input:focus, .input-group select:focus { border-color: var(--primary); }

        .row { display: flex; gap: 15px; }
        .row .input-group { flex: 1; }

        /* SELECTABLE PILLS FOR AI MATCHING (Temperament/Needs) */
        .pills-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .pill-checkbox { display: none; }
        .pill-label {
            background: white; border: 1.5px solid #EBEBEB; padding: 10px 15px; border-radius: 20px;
            font-size: 13px; font-weight: 600; color: var(--text-light); cursor: pointer; transition: 0.2s;
        }
        /* When the hidden checkbox is checked, style the label to look active */
        .pill-checkbox:checked + .pill-label {
            background: var(--primary); border-color: var(--primary); color: white; box-shadow: 0 4px 10px rgba(255, 138, 91, 0.3);
        }

        /* BOTTOM FLOATING BUTTON */
        .bottom-bar {
            position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 15px 20px;
            box-shadow: 0 -4px 15px rgba(0,0,0,0.05);
        }
        .btn-primary {
            width: 100%; background-color: var(--primary); color: white; border: none;
            padding: 16px; border-radius: 15px; font-size: 16px; font-weight: 800;
            cursor: pointer; transition: 0.3s;
        }
        .btn-primary:hover { background-color: var(--primary-hover); }

    </style>
</head>
<body>

    <div class="header">
        <a href="home.php" class="back-btn">←</a>
        <h1>Add Pet Profile</h1>
        <div class="spacer"></div>
    </div>

    <div class="container">
        
        <?php if (!empty($success_message)): ?>
            <div class="success-msg"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="add_pet.php">
            
            <div class="photo-upload">
                <div class="photo-circle">📷</div>
                <span>Upload Pet Photo</span>
            </div>

            <div class="input-group">
                <label for="pet_name">Pet Name</label>
                <input type="text" id="pet_name" name="pet_name" placeholder="e.g. Max, Bantay, Luna" required>
            </div>

            <div class="row">
                <div class="input-group">
                    <label for="pet_type">Species</label>
                    <select id="pet_type" name="pet_type">
                        <option value="dog">Dog 🐕</option>
                        <option value="cat">Cat 🐈</option>
                        <option value="bird">Bird 🦜</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="pet_breed">Breed</label>
                    <input type="text" id="pet_breed" name="pet_breed" placeholder="e.g. Aspin">
                </div>
            </div>

            <div class="row">
                <div class="input-group">
                    <label for="pet_age">Age (Years)</label>
                    <input type="number" id="pet_age" name="pet_age" placeholder="e.g. 3">
                </div>
                <div class="input-group">
                    <label for="pet_weight">Weight (kg)</label>
                    <input type="number" id="pet_weight" name="pet_weight" placeholder="e.g. 15">
                </div>
            </div>

            <div class="input-group">
                <label>Temperament & Special Needs (Select all that apply)</label>
                <p style="font-size: 11px; color: var(--text-light); margin-bottom: 10px;">Our AI uses this to find the best sitter match.</p>
                
                <div class="pills-container">
                    <input type="checkbox" id="need_meds" name="needs[]" value="meds" class="pill-checkbox">
                    <label for="need_meds" class="pill-label">💊 Needs Medication</label>

                    <input type="checkbox" id="need_anxiety" name="needs[]" value="anxiety" class="pill-checkbox">
                    <label for="need_anxiety" class="pill-label">🥺 Separation Anxiety</label>

                    <input type="checkbox" id="need_energy" name="needs[]" value="energy" class="pill-checkbox">
                    <label for="need_energy" class="pill-label">⚡ High Energy</label>

                    <input type="checkbox" id="need_friendly" name="needs[]" value="friendly" class="pill-checkbox">
                    <label for="need_friendly" class="pill-label">🧸 Friendly with Kids</label>

                    <input type="checkbox" id="need_senior" name="needs[]" value="senior" class="pill-checkbox">
                    <label for="need_senior" class="pill-label">👴 Senior Care</label>
                </div>
            </div>

            <div class="input-group">
                <label for="vet_notes">Vet Notes / Special Instructions</label>
                <input type="text" id="vet_notes" name="vet_notes" placeholder="Any allergies or diet restrictions?">
            </div>

            <div class="bottom-bar">
                <button type="submit" class="btn-primary">Save Pet Profile</button>
            </div>
        </form>
    </div>

</body>
</html>