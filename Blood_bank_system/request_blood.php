<?php
session_start();
// Security gateway check
if(!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
include('config/db.php');

$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id']; 
    $patient_name = mysqli_real_escape_string($conn, trim($_POST['patient_name']));
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $units_needed = mysqli_real_escape_string($conn, $_POST['units_needed']);
    $hospital_details = mysqli_real_escape_string($conn, trim($_POST['hospital_details']));
    $status = 'Pending';

    // Insert request row directly into our database layout
    $query = "INSERT INTO blood_requests (user_id, patient_name, blood_group, units_needed, hospital_details, status) 
              VALUES ('$user_id', '$patient_name', '$blood_group', '$units_needed', '$hospital_details', '$status')";

    if (mysqli_query($conn, $query)) {
        $msg = "Your emergency blood request has been submitted successfully for admin verification.";
        $msg_class = "alert-success";
    } else {
        $msg = "Database Error: " . mysqli_error($conn);
        $msg_class = "alert-danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Request Blood Emergency</title>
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
  textarea.form-control { resize: vertical; height: 80px; font-family: inherit; }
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
    <h2><i class="fas fa-hand-holding-water" style="color:var(--red);"></i> Request Blood</h2>
    <p class="subtitle">Please fill out the patient request details completely below.</p>

    <?php if(!empty($msg)): ?>
        <div class="alert <?php echo $msg_class; ?>"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="request_blood.php">
        <div class="form-group">
            <label>Patient Full Name</label>
            <input type="text" name="patient_name" class="form-control" placeholder="Enter recipient's name" required>
        </div>
        
        <div class="form-group">
            <label>Required Blood Group</label>
            <select name="blood_group" class="form-control" required>
                <option value="">-- Select type --</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>
        </div>

        <div class="form-group">
            <label>Units Needed (Bottles)</label>
            <input type="number" name="units_needed" class="form-control" min="1" max="10" placeholder="e.g. 2" required>
        </div>

        <div class="form-group">
            <label>Hospital & Requirement Details</label>
            <textarea name="hospital_details" class="form-control" placeholder="Specify hospital name, room number, or medical reason..." required></textarea>
        </div>

        <button type="submit" class="btn-submit">Submit Blood Request</button>
    </form>
    
    <a href="user_home.php" class="back-link"><i class="fas fa-arrow-left"></i> Return to Dashboard</a>
</div>

</body>
</html>