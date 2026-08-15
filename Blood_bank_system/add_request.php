<?php
session_start();
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
include('config/db.php');

$msg = "";
$msg_type = "";

// Process form submission to log a new blood request entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_request'])) {
    $patient_name = mysqli_real_escape_string($conn, trim($_POST['patient_name']));
    $blood_group  = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $units        = mysqli_real_escape_string($conn, trim($_POST['units']));
    $hospital     = mysqli_real_escape_string($conn, trim($_POST['hospital']));
    $reason       = mysqli_real_escape_string($conn, trim($_POST['reason']));
    $required_date = mysqli_real_escape_string($conn, $_POST['required_date']);
    
    // Default status for a new request entry is set to 'Pending'
    $status = "Pending"; 

    $insert_query = "INSERT INTO blood_requests (patient_name, blood_group, units, hospital, reason, required_date, status) 
                     VALUES ('$patient_name', '$blood_group', '$units', '$hospital', '$reason', '$required_date', '$status')";
    
    if (mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Blood request logged successfully!'); window.location.href='requests.php';</script>";
        exit();
    } else {
        $msg = "Error creating request record: " . mysqli_error($conn);
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Raise Blood Request</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { 
    --red: #C0392B; 
    --red-hover: #A63226;
    --blue: #2980B9; 
    --gray-100: #F3F4F6; 
    --gray-700: #374151;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 40px 20px; }
  .form-box { background: white; width: 100%; max-width: 520px; padding: 35px 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
  .header-tag { text-align: center; color: var(--red); font-size: 24px; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; justify-content: center; gap: 10px; }
  .form-group { margin-bottom: 18px; }
  .form-group label { display: block; font-size: 13.5px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
  .form-control { width: 100%; padding: 11px 14px; border: 1px solid #D1D5DB; border-radius: 6px; outline: none; font-size: 14px; color: #222; font-family: inherit; }
  .form-control:focus { border-color: var(--blue); }
  
  .btn-group { display: flex; gap: 12px; margin-top: 25px; }
  .btn-submit { flex: 1; background: var(--red); color: white; border: none; padding: 12px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.2s; }
  .btn-submit:hover { background: var(--red-hover); }
  .btn-cancel { display: block; text-align: center; text-decoration: text; background: #e5e7eb; color: #4b5563; padding: 12px 20px; font-size: 15px; font-weight: 600; border-radius: 6px; transition: background 0.2s; text-decoration: none; }
  .btn-cancel:hover { background: #d1d5db; }
  
  .alert { padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid #C0392B; background: #FDECEA; color: #C0392B; }
</style>
</head>
<body>

<div class="form-box">
    <div class="header-tag"><i class="fas fa-notes-medical"></i> Raise Blood Request</div>
    
    <?php if(!empty($msg)): ?>
        <div class="alert"><i class="fas fa-info-circle"></i> <?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="add_request.php">
        
        <div class="form-group">
            <label>Patient Full Name</label>
            <input type="text" name="patient_name" class="form-control" placeholder="Enter patient name" required>
        </div>

        <div class="form-group">
            <label>Required Blood Group</label>
            <select name="blood_group" class="form-control" required>
                <option value="">-- Choose Blood Type --</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>
        </div>

        <div class="form-group">
            <label>Required Volume (Units)</label>
            <input type="number" name="units" class="form-control" min="1" max="10" placeholder="e.g. 2" required>
        </div>

        <div class="form-group">
            <label>Hospital Details</label>
            <input type="text" name="hospital" class="form-control" placeholder="e.g. City General Hospital, Ward 4" required>
        </div>

        <div class="form-group">
            <label>Needed By Date</label>
            <input type="date" name="required_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label>Medical Indication / Reason</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Emergency surgery requirement" style="resize: none;" required></textarea>
        </div>

        <div class="btn-group">
            <a href="requests.php" class="btn-cancel">Cancel</a>
            <button type="submit" name="submit_request" class="btn-submit">Submit Blood Request</button>
        </div>
    </form>
</div>

</body>
</html>