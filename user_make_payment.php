<?php include 'user_header.php';

// **CRITICAL FIX 1**: Ensure $u_id is globally available (from the header/session)
if (!isset($u_id)) {
    $u_id = $_SESSION['u_id'] ?? null; 
}
$user_id = $u_id; 

// --- Initial GET Check (For Display/Initial Load) ---

if (!isset($_GET['booking_id']) || !isset($_GET['amount'])) {
    echo "<script>alert('Error: Missing booking details for payment.');</script>";
    return redirect("user_view_my_bookings.php"); 
}

// Safely define variables from the URL for initial load and form setup
$booking_id_for_display = $_GET['booking_id'];
$amount_for_display = floatval($_GET['amount']); 
$formatted_amount = number_format($amount_for_display, 2);


// --- Payment Submission Logic (POST) ---
if (isset($_POST['confirm_payment'])) {
    // FIX 2: Get the booking_id and amount DIRECTLY from the hidden POST fields
    $booking_id = $_POST['booking_id'];
    $amount = floatval($_POST['amount']); // Convert back to float for SQL
    
    // Simple validation (can be expanded)
    if (strlen($_POST['card_number']) < 16 || strlen($_POST['cvv']) < 3) {
        echo "<script>alert('Please enter valid card details.');</script>";
        // Do NOT redirect
    } 
    elseif (!$user_id) { // Ensure user is still logged in
        echo "<script>alert('Session Error: User not logged in.');</script>";
    }
    else {
        // --- START OF SIMULATED PAYMENT LOGIC ---
        $is_payment_successful = true; 
        
        if ($is_payment_successful) {
            
            // 1. Record the transaction in the new payments table
            $payment_method = 'Card Payment';
            $ref_id = 'SIM_REF_' . time(); 
            
            // **CRITICAL FIX 3**: Use the correct POST variables in the query
            $q_payment = "
                INSERT INTO payments 
                (booking_id, user_id, amount, transaction_date, payment_method, transaction_ref, status) 
                VALUES 
                ('$booking_id', '$user_id', '$amount', NOW(), '$payment_method', '$ref_id', 'Completed')";
            
            if (insert($q_payment)) {
                
                // 2. Update the booking status to 'Paid'
                $q_booking_update = "UPDATE booking SET status='Paid' WHERE booking_id='$booking_id'";
                update($q_booking_update);
                
                echo "<script>alert('Payment of ₹" . number_format($amount, 2) . " was successful! Your booking is confirmed.');</script>";
                return redirect("user_view_my_bookings.php");
                
            } else {
                 // The database insert failed. Check table/column names in payments table!
                 echo "<script>alert('Database Error: Could not record payment. Check your payments table structure.');</script>";
            }
            
        } else {
            echo "<script>alert('Payment failed. Please check your card details and try again.');</script>";
        }
        // --- END OF SIMULATED PAYMENT LOGIC ---
    }
}
?>

<div class="main-banner header-text" id="top">
</div>

<center>
    <h1>Secure Payment Gateway</h1>
    
    <div class="card bg-info text-white mb-4" style="width: 500px; padding: 15px; border-radius: 8px;">
        <p style="color: black;" class="mb-0">Payment For: Vaccine Appointment Booking</p>
        <h2 class="mt-2">Total Amount: ₹<?php echo $formatted_amount; ?></h2>
    </div>

    <form method="post" class="form" style="width: 500px">
        <input type="hidden" name="booking_id" value="<?php echo $booking_id_for_display; ?>">
        <input type="hidden" name="amount" value="<?php echo $amount_for_display; ?>">

        <div class="form-group text-left">
            <label style="color: black;">Card Holder Name:</label>
            <input type="text" name="card_name" class="form-control" placeholder="Name on Card" required>
        </div>
        
        <div class="form-group text-left">
            <label style="color: black;">Card Number:</label>
            <input type="text" name="card_number" class="form-control" 
                   pattern="[0-9]{16}" maxlength="16" placeholder="XXXX XXXX XXXX XXXX" required>
        </div>

        <div class="form-group row">
            <div class="col-6 text-left">
                <label style="color: black;">Expiry Date (MM/YY):</label>
                <input type="text" name="expiry" class="form-control" 
                        pattern="(0[1-9]|1[0-2])\/[0-9]{2}" maxlength="5" placeholder="MM/YY" required>
            </div>
            <div class="col-6 text-left">
                <label style="color: black;">CVV:</label>
                <input type="text" name="cvv" class="form-control" 
                        pattern="[0-9]{3,4}" maxlength="4" placeholder="XXX" required>
            </div>
        </div>

        <div class="form-group mt-4">
            <button type="submit" name="confirm_payment" class="btn btn-success btn-lg btn-block">
                <i class="fa fa-lock"></i> Pay Securely ₹<?php echo $formatted_amount; ?>
            </button>
        </div>
        
        <p class="mt-3" style="color: gray; font-size: 0.9em;">
            Your payment is secured by SSL encryption.
        </p>
        
    </form>
</center>
<?php include 'footer.php' ?>