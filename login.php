<?php
// Start a mock session to simulate being logged in
session_start();

$error_message = "";

// MOCK AUTHENTICATION LOGIC (No Database Required)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hardcoded user credentials for prototype testing
    $valid_email = "jaspher@email.com";
    $valid_password = "password123";

    if ($email === $valid_email && $password === $valid_password) {
        // Success! Set a session and redirect to the home page
        $_SESSION['user_name'] = "Jaspher"; // Change to "Sarah" if you want to match the email, but let's keep it fun and generic
        header("Location: home.php");
        exit();
    } else {
        // Fail! Show an error message
        $error_message = "Invalid email or password. Try jaspher@email.com / password123";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Welcome</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF8A5B; /* Orange */
            --primary-hover: #e07449;
            --bg-color: #FCF9F5; /* Cream */
            --text-main: #3E3E3E;
            --text-light: #8E8E8E;
            --input-bg: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); height: 100vh; display: flex; flex-direction: column; }

        /* HERO IMAGE SECTION */
        .hero-section {
            height: 45vh;
            background-image: url('https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=800&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        /* Dark overlay to make top status bar items visible if this were a real app */
        .hero-overlay {
            position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.6) 100%);
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }

        .app-title {
            position: absolute; bottom: 20px; left: 20px; color: white; z-index: 2;
        }
        .app-title h1 { font-size: 32px; font-weight: 800; line-height: 1.1; }
        .app-title p { font-size: 16px; font-weight: 600; opacity: 0.9; }

        /* LOGIN FORM SECTION */
        .form-section {
            flex: 1; padding: 30px 25px; display: flex; flex-direction: column; justify-content: center;
        }
        
        .welcome-text { margin-bottom: 25px; }
        .welcome-text h2 { font-size: 24px; font-weight: 800; color: var(--text-main); }
        .welcome-text p { color: var(--text-light); font-size: 14px; margin-top: 5px; }

        .error-msg {
            color: #D8000C; background-color: #FFBABA; padding: 10px; 
            border-radius: 8px; font-size: 12px; margin-bottom: 15px; font-weight: 600;
        }

        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; font-size: 12px; font-weight: 700; color: var(--text-light); margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .input-group input {
            width: 100%; padding: 15px; border: 1.5px solid #EBEBEB; border-radius: 12px;
            font-size: 16px; background-color: var(--input-bg); outline: none; transition: border 0.3s;
        }
        .input-group input:focus { border-color: var(--primary); }

        .forgot-password { text-align: right; margin-bottom: 25px; }
        .forgot-password a { color: var(--primary); font-size: 13px; font-weight: 700; text-decoration: none; }

        .btn-primary {
            width: 100%; background-color: var(--primary); color: white; border: none;
            padding: 16px; border-radius: 15px; font-size: 16px; font-weight: 800;
            cursor: pointer; box-shadow: 0 4px 15px rgba(255, 138, 91, 0.3); transition: background 0.3s;
        }
        .btn-primary:hover { background-color: var(--primary-hover); }

        .signup-link { text-align: center; margin-top: 20px; font-size: 14px; color: var(--text-light); }
        .signup-link a { color: var(--primary); font-weight: 800; text-decoration: none; }

        /* ROLE TOGGLE (For Capstone Context) */
        .role-toggle {
            display: flex; background: #EBEBEB; border-radius: 12px; margin-bottom: 20px; padding: 4px;
        }
        .role-btn {
            flex: 1; text-align: center; padding: 10px; font-size: 14px; font-weight: 700;
            color: var(--text-light); cursor: pointer; border-radius: 10px; transition: 0.3s;
        }
        .role-btn.active { background: white; color: var(--primary); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }

    </style>
</head>
<body>

    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="app-title">
            <h1>SmartPaw-Tel</h1>
            <p>Peace of mind, every time.</p>
        </div>
    </div>

    <div class="form-section">
        <div class="welcome-text">
            <h2>Welcome!</h2>
            <p>Login to find the perfect match for your pet.</p>
        </div>

        <div class="role-toggle">
            <div class="role-btn active" onclick="toggleRole(this)">Pet Owner</div>
            <div class="role-btn" onclick="toggleRole(this)">Pet Sitter</div>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="error-msg"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="jaspher@email.com" required>
            </div>
            
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="password123" required>
            </div>

            <div class="forgot-password">
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-primary">Login</button>
        </form>

        <div class="signup-link">
            Don't have an account? <a href="#">Sign Up</a>
        </div>
    </div>

    <script>
        // Simple script to toggle active state on role buttons
        function toggleRole(element) {
            document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');
        }
    </script>
</body>
</html>