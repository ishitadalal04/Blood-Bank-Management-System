<?php
session_start();
// Security Check: If a generic guest attempts entry, send them back to login terminal
if(!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
include('config/db.php');

$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect active user id out of explicit session context securely
    $donor_id = $_SESSION['user_id']; 
    $appt_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $time_slot = mysqli_real_escape_string($conn, $_POST['time_slot']);
    $status = 'Pending'; // Default initial state status for review entries

    // Determine the exact primary sorting key name inside your appointments table schema
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM appointments LIKE 'appointment_date'");
    
    if($col_check && mysqli_num_rows($col_check) > 0) {
        // Option A: Standard structural architecture tracking schema fields natively
        $query = "INSERT INTO appointments (donor_id, appointment_date, time_slot, status) 
                  VALUES ('$donor_id', '$appt_date', '$time_slot', '$status')";
    } else {
        // Option B: Fallback structural mapping schema matching standard custom layouts
        $query = "INSERT INTO appointments (donor_id, date, time_slot, status) 
                  VALUES ('$donor_id', '$appt_date', '$time_slot', '$status')";
    }

    if (mysqli_query($conn, $query)) {
        $msg = "Success! Your donation slot appointment has been successfully requested.";
        $msg_class = "alert-success";
    } else {
        $msg = "Database Error encountered during transaction processing: " . mysqli_error($conn);
        $msg_class = "alert-danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Schedule Donation Slot</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { --red: #C0392B; --red-hover: #A93226; --gray-100: #F3F4F6; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); margin: 0; padding: 40px 20px; display: flex; justify-content: center; }
  .form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 450px; }
  h2 { color: #222; font-size: 22px; margin-bottom: 8px; font-weight: 700; text-align: center; }
  p.subtitle { color: #666; text-align: center; font-size: 14px; margin-bottom: 24px; }
  .form-group { margin-bottom: 18px; }
  label { display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
  .form-control { width: 100%; padding: 11px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; outline: none; box-sizing: border-box; }
  .form-control:focus { border-color: var(--red); }
  .btn-submit { width: 100%; background: var(--red); color: white; border: none; padding: 12px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; margin-top: 10px; }
  .btn-submit:hover { background: var(--red-hover); }
  .back-link { display: block; text-align: center; margin-top: 20px; font-size: 13.5px; color: #6B7280; text-decoration: none; }
  .alert { padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid; }
  .alert-success { background: #E9F7EF; color: #27AE60; border-color: #27AE60; }
  .alert-danger { background: #FDECEA; color: #C0392B; border-color: #C0392B; }
</style>
</head>
<body>

<div class="form-container">
    <h2><i class="fas fa-calendar-alt" style="color:var(--red);"></i> Book Donation Slot</h2>
    <p class="subtitle">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Donor'); ?></strong>! Choose a time context slot.</p>

    <?php if(!empty($msg)): ?>
        <div class="alert <?php echo $msg_class; ?>"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="book_appointment.php">
        <div class="form-group">
            <label>Select Target Date</label>
            <input type="date" name="appointment_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Preferred Time Slot</label>
            <select name="time_slot" class="form-control" required>
                <option value="">-- Choose a window --</option>
                <option value="09:00 AM - 11:00 AM">09:00 AM - 11:00 AM (Morning Session)</option>
                <option value="11:00 AM - 01:00 PM">11:00 AM - 01:00 PM (Midday Session)</option>
                <option value="02:00 PM - 04:00 PM">02:00 PM - 04:00 PM (Afternoon Session)</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Submit Appointment Request</button>
    </form>
    
    <a href="user_home.php" class="back-link"><i class="fas fa-arrow-left"></i> Return to Dashboard</a>
</div>

</body>
</html>