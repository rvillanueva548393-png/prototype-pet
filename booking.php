<?php
session_start();

// MOCK BOOKING SUBMISSION LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Redirect straight to the My Bookings screen after payment!
    header("Location: my_bookings.php?status=booked");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPaw-Tel - Checkout</title>
    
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
        body { background-color: var(--bg-color); color: var(--text-main); padding-bottom: 150px; }

        /* HEADER */
        .header {
            background: white; padding: 20px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10;
        }
        .header h1 { font-size: 18px; font-weight: 800; flex: 1; text-align: center; }
        .back-btn { text-decoration: none; color: var(--text-main); font-size: 20px; font-weight: bold; width: 30px; }
        .spacer { width: 30px; }

        .container { padding: 20px; }

        /* SITTER SUMMARY */
        .sitter-summary {
            background: white; padding: 20px; border-radius: 20px; display: flex; gap: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px;
        }
        .sitter-img { width: 80px; height: 80px; border-radius: 15px; object-fit: cover; }
        .sitter-info { flex: 1; }
        .sitter-info h2 { font-size: 16px; font-weight: 800; margin-bottom: 5px; }
        .sitter-info p { font-size: 13px; color: var(--text-light); margin-bottom: 8px; font-weight: 600; }
        .sitter-price { font-size: 18px; font-weight: 800; color: var(--primary); }
        .sitter-price span { font-size: 12px; color: var(--text-light); font-weight: 600; }

        /* BOOKING FORM */
        .booking-section {
            background: white; padding: 20px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .booking-section h3 { font-size: 16px; font-weight: 800; margin-bottom: 15px; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: var(--text-light); margin-bottom: 8px; }
        .form-group input {
            width: 100%; padding: 12px 15px; border-radius: 12px; border: 1.5px solid #EBEBEB;
            font-size: 14px; color: var(--text-main); outline: none; transition: 0.2s; font-family: 'Nunito', sans-serif;
        }
        .form-group input:focus { border-color: var(--primary); }

        /* PRICE BREAKDOWN */
        .price-breakdown {
            background: white; padding: 20px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .price-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 12px; font-weight: 600; color: var(--text-light); }
        .price-row.total {
            border-top: 1.5px dashed #EBEBEB; padding-top: 15px; margin-top: 5px; margin-bottom: 0;
            font-size: 18px; font-weight: 800; color: var(--text-main);
        }

        /* CHECKOUT BOTTOM BAR */
        .checkout-bar {
            position: fixed; bottom: 65px; left: 0; width: 100%; background: white; padding: 15px 20px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.08); z-index: 10; border-top-left-radius: 20px; border-top-right-radius: 20px;
        }
        .checkout-total { display: flex; flex-direction: column; }
        .checkout-total span { font-size: 12px; color: var(--text-light); font-weight: 700; }
        .checkout-total h2 { font-size: 22px; font-weight: 800; color: var(--text-main); }
        
        .btn-primary {
            background: var(--primary); color: white; border: none; padding: 14px 28px;
            border-radius: 30px; font-size: 16px; font-weight: 800; cursor: pointer; transition: 0.2s;
        }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 10px rgba(255, 138, 91, 0.3); }

        /* UNIFIED BOTTOM NAV */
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

        /* PAYMENT MODAL STYLES */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;
        }
        .modal-content {
            background: white; padding: 25px; border-radius: 20px; width: 90%; max-width: 350px;
            text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .modal-content h2 { font-size: 18px; font-weight: 800; margin-bottom: 10px; color: var(--text-main); }
        .modal-content p { font-size: 13px; color: var(--text-light); margin-bottom: 20px; }
        .payment-options { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        .pay-btn {
            padding: 15px; border-radius: 12px; border: 1.5px solid #EBEBEB; background: white;
            font-size: 14px; font-weight: 800; cursor: pointer; transition: 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        /* Brand Colors */
        .pay-btn.gcash { color: #007DFE; border-color: #007DFE; }
        .pay-btn.maya { color: #16D254; border-color: #16D254; }
        .pay-btn.credit { color: #3E3E3E; }
        .pay-btn.cash { color: var(--primary); border-color: var(--primary); }
        .pay-btn:hover { background: #F9F9F9; transform: translateY(-2px); }
        .btn-cancel { background: none; border: none; color: var(--text-light); font-weight: 800; cursor: pointer; font-size: 14px; }
    </style>
</head>
<body>

    <div class="header">
        <a href="home.php" class="back-btn">←</a>
        <h1>Request to Book</h1>
        <div class="spacer"></div>
    </div>

    <form id="booking-form" method="POST" action="booking.php">
        <div class="container">
            
            <div class="sitter-summary">
                <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=150&q=80" class="sitter-img" alt="Sitter">
                <div class="sitter-info">
                    <h2>Pawsitive Care by Neil</h2>
                    <p>⭐ 4.9 (128 reviews)</p>
                    <div class="sitter-price" id="base-price" data-price="45">₱45 <span>/night</span></div>
                </div>
            </div>

            <div class="booking-section">
                <h3>Select Dates</h3>
                <div class="form-group">
                    <label>Drop-off Date</label>
                    <input type="date" id="checkin" required>
                </div>
                <div class="form-group">
                    <label>Pick-up Date</label>
                    <input type="date" id="checkout" required>
                </div>
            </div>

            <div class="price-breakdown">
                <div class="price-row">
                    <span>₱45 x <span id="night-count">0</span> nights</span>
                    <span id="nights-total">₱0.00</span>
                </div>
                <div class="price-row">
                    <span>Platform Fee (10%)</span>
                    <span id="fee-total">₱0.00</span>
                </div>
                <div class="price-row total">
                    <span>Total (PHP)</span>
                    <span id="grand-total">₱0.00</span>
                </div>
            </div>

        </div>

        <div class="checkout-bar">
            <div class="checkout-total">
                <span>Total Price</span>
                <h2 id="bottom-grand-total">₱0.00</h2>
            </div>
            <button type="button" class="btn-primary" onclick="showPaymentModal()">Confirm & Pay</button>
        </div>
    </form>

    <div id="payment-modal" class="modal-overlay">
        <div class="modal-content" id="modal-box">
            <h2>Select Payment Method</h2>
            <p>How would you like to pay for this booking?</p>
            <div class="payment-options">
                <button type="button" class="pay-btn gcash" onclick="processPayment('GCash')">💳 Pay with GCash</button>
                <button type="button" class="pay-btn maya" onclick="processPayment('Maya')">💳 Pay with Maya</button>
                <button type="button" class="pay-btn credit" onclick="processPayment('Credit Card')">🏧 Credit/Debit Card</button>
                <button type="button" class="pay-btn cash" onclick="processPayment('Cash')">💵 Cash on Meetup</button>
            </div>
            <button type="button" class="btn-cancel" onclick="closePaymentModal()">Cancel</button>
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
        // Setup default dates for today and 3 days from now
        document.addEventListener('DOMContentLoaded', function() {
            let today = new Date();
            let future = new Date();
            future.setDate(today.getDate() + 3);

            let checkin = document.getElementById('checkin');
            let checkout = document.getElementById('checkout');

            checkin.valueAsDate = today;
            checkout.valueAsDate = future;

            // Run calculation immediately
            calculatePrice();

            // Recalculate if user changes dates
            checkin.addEventListener('change', calculatePrice);
            checkout.addEventListener('change', calculatePrice);
        });

        function calculatePrice() {
            let checkinDate = new Date(document.getElementById('checkin').value);
            let checkoutDate = new Date(document.getElementById('checkout').value);
            
            // Calculate difference in days
            let timeDiff = checkoutDate.getTime() - checkinDate.getTime();
            let daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24));

            // Prevent negative or zero days
            if (daysDiff <= 0 || isNaN(daysDiff)) {
                daysDiff = 1; 
            }

            let basePrice = parseFloat(document.getElementById('base-price').getAttribute('data-price'));
            
            // Math
            let nightsTotal = basePrice * daysDiff;
            let platformFee = nightsTotal * 0.10; // 10% fee
            let grandTotal = nightsTotal + platformFee;

            // Update UI with Pesos (₱)
            document.getElementById('night-count').innerText = daysDiff;
            document.getElementById('nights-total').innerText = "₱" + nightsTotal.toFixed(2);
            document.getElementById('fee-total').innerText = "₱" + platformFee.toFixed(2);
            document.getElementById('grand-total').innerText = "₱" + grandTotal.toFixed(2);
            document.getElementById('bottom-grand-total').innerText = "₱" + grandTotal.toFixed(2);
        }

        // Payment Modal Logic
        function showPaymentModal() {
            document.getElementById('payment-modal').style.display = 'flex';
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').style.display = 'none';
        }

        function processPayment(method) {
            // Show a realistic processing screen
            const modalBox = document.getElementById('modal-box');
            modalBox.innerHTML = `
                <h2 style="color: #4DB6AC;">Processing...</h2>
                <p>Connecting securely to ${method}...</p>
                <div style="font-size: 40px; margin: 20px 0;">⏳</div>
            `;
            
            // Wait 1.5 seconds, then actually submit the form to redirect to the next page!
            setTimeout(() => {
                document.getElementById('booking-form').submit(); 
            }, 1500);
        }
    </script>
</body>
</html>