<?php
// Enable error reporting for debugging (REMOVE these lines once the code is live)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'user_header.php'; // Includes common functions, session start, and sets $u_id (User ID)

// --- 1. VALIDATION AND SETUP ---
if (!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    alert("Error: Invalid booking request.");
    return redirect("user_view_my_bookings.php");
}

// Ensure $u_id is set. This is a crucial security check.
if (!isset($u_id) || empty($u_id)) {
    alert("Session expired. Please log in again.");
    return redirect("login.php"); // Assuming you have a login page
}

$booking_id = htmlspecialchars($_GET['booking_id']);

// --- 2. FETCH INVOICE DATA ---
// Selects all necessary data from booking, vaccine, hospital, and user tables.
$q = "
    SELECT 
        b.booking_id, b.booking_date, b.booking_time, b.status, b.date_time AS booking_timestamp,
        v.vaccine_name, v.cost,
        h.name AS hospital_name, h.place AS hospital_place, h.phone AS hospital_phone,
        u.first_name, u.last_name, u.email, u.phone AS user_phone, u.place AS user_place
    FROM 
        booking b 
    INNER JOIN 
        vaccines v ON b.vaccine_id = v.vaccine_id 
    INNER JOIN 
        hospitals h ON v.hospital_id = h.hospital_id 
    INNER JOIN 
        user u ON b.user_id = u.user_id 
    WHERE 
        b.booking_id = '$booking_id' 
        AND b.user_id = '$u_id' 
";

$res = select($q);

// --- 3. SECURITY AND STATUS CHECK ---
if (!is_array($res) || count($res) == 0) {
    alert("Invoice not found or access denied.");
    return redirect("user_view_my_bookings.php");
}

$invoice = $res[0];

// Only generate invoice if it's paid, accepted, or vaccinated.
if (!in_array($invoice['status'], ['Accept', 'Paid', 'Vaccinated', 'Pending Payment'])) {
    alert("Invoice not yet finalized. Current status: " . $invoice['status']);
    return redirect("user_view_my_bookings.php");
}

// Generate a simple unique invoice number
$invoice_number = "INV-" . date('Ym', strtotime($invoice['booking_timestamp'] ?? 'now')) . "-" . str_pad($booking_id, 5, '0', STR_PAD_LEFT);
$total_cost = (float)$invoice['cost'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $invoice_number; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .invoice-box { max-width: 800px; margin: 30px auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); background: #fff; }
        .invoice-header, .invoice-footer { text-align: center; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .invoice-table th, .invoice-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .invoice-table th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .billing-details { margin-top: 20px; margin-bottom: 20px; border: 1px solid #ddd; padding: 10px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="invoice-header">
        <h2>TAX INVOICE</h2>
    </div>
    <hr>

    <table width="100%">
        <tr>
            <td width="50%" style="vertical-align: top;">
                <p><strong>Invoice No:</strong> <?php echo $invoice_number; ?></p>
                <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
                <p><strong>Date Issued:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
            </td>
            <td width="50%" class="text-right" style="vertical-align: top;">
                <h4><?php echo htmlspecialchars($invoice['hospital_name']); ?></h4>
                <p>Place: <?php echo htmlspecialchars($invoice['hospital_place']); ?><br>
                   Phone: <?php echo htmlspecialchars($invoice['hospital_phone']); ?></p>
            </td>
        </tr>
    </table>
    
    <div class="billing-details">
        <h4>Billed To:</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($invoice['first_name'] . " " . $invoice['last_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($invoice['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($invoice['user_phone']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($invoice['user_place']); ?></p>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="65%">Description</th>
                <th width="15%" class="text-right">Unit Price (₹)</th>
                <th width="15%" class="text-right">Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    Vaccination Appointment for: <strong><?php echo htmlspecialchars($invoice['vaccine_name']); ?></strong><br>
                    <small>Scheduled: <?php echo htmlspecialchars($invoice['booking_date']); ?> @ <?php echo htmlspecialchars($invoice['booking_time']); ?></small>
                </td>
                <td class="text-right"><?php echo number_format($total_cost, 2); ?></td>
                <td class="text-right"><?php echo number_format($total_cost, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <table width="100%" style="margin-top: 20px;">
        <tr>
            <td width="70%" style="vertical-align: top;">
                <p><strong>Status:</strong> <span style="color: green; font-weight: bold;"><?php echo htmlspecialchars($invoice['status']); ?></span></p>
            </td>
            <td width="30%">
                <table width="100%" class="text-right">
                    <tr><td>Subtotal:</td><td>₹<?php echo number_format($total_cost, 2); ?></td></tr>
                    <tr><td>Tax/Fees (0% assumed):</td><td>₹0.00</td></tr>
                    <tr style="border-top: 1px solid #000; font-weight: bold;">
                        <td>TOTAL:</td>
                        <td>₹<?php echo number_format($total_cost, 2); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    
    <div class="invoice-footer">
        <p class="mt-4"><em>Thank you for choosing <?php echo htmlspecialchars($invoice['hospital_name']); ?> for your vaccination.</em></p>
        <button onclick="window.print()" class="btn btn-secondary mt-3 no-print">Print Invoice</button>
    </div>
</div>

</body>
</html>
<?php include 'footer.php' ?>