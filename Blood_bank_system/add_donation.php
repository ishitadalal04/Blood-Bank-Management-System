<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include('config/db.php');

$msg = "";
$msg_type = "";

// 1. Process submission to create a new donation entry record
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_donation'])) {
    $donor_id      = mysqli_real_escape_string($conn, $_POST['donor_id']);
    $units         = intval($_POST['units']);
    $donation_date = mysqli_real_escape_string($conn, $_POST['donation_date']);

    // Fetch the blood group of the selected donor
    $donor_query = "SELECT blood_group FROM donors WHERE donor_id = '$donor_id' LIMIT 1";
    $donor_result = mysqli_query($conn, $donor_query);
    
    if ($donor_result && mysqli_num_rows($donor_result) > 0) {
        $donor_data = mysqli_fetch_assoc($donor_result);
        $blood_group = trim($donor_data['blood_group']);

        // Begin transaction logic to update log and inventory simultaneously
        mysqli_begin_transaction($conn);

        try {
            // A. Insert entry into your donations log table (REMOVED 'status' field to prevent query failure)
            $insert_query = "INSERT INTO donations (donor_id, blood_group, units, donation_date) 
                             VALUES ('$donor_id', '$blood_group', '$units', '$donation_date')";
            
            if (!mysqli_query($conn, $insert_query)) {
                throw new Exception("Failed to insert donation log: " . mysqli_error($conn));
            }

            // B. Direct Update: Force an update on the row matching the exact blood type group identifier string
            $update_inventory = "UPDATE blood_inventory 
                                 SET units_available = IFNULL(units_available, 0) + $units 
                                 WHERE BINARY TRIM(blood_group) = '$blood_group'";
            
            if (!mysqli_query($conn, $update_inventory)) {
                throw new Exception("Failed to update blood stock levels: " . mysqli_error($conn));
            }

            // Commit operations safely
            mysqli_commit($conn);
            
            echo "<script>alert('Donation log saved and inventory updated successfully!'); window.location.href='donations.php';</script>";
            exit();

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $msg = $e->getMessage();
            $msg_type = "error";
        }
    } else {
        $msg = "Error: Could not retrieve a valid blood type configuration for this donor profile.";
        $msg_type = "error";
    }
}

// 2. Fetch active donors to fill out selection dropdown choices
$donors_list = mysqli_query($conn, "SELECT donor_id, name, blood_group FROM donors WHERE status = 'Active' ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Log Donation Entry</title>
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
  .btn-cancel { display: block; text-align: center; text-decoration: none; background: #e5e7eb; color: #4b5563; padding: 12px 20px; font-size: 15px; font-weight: 600; border-radius: 6px; transition: background 0.2s; }
  .btn-cancel:hover { background: #d1d5db; }
  
  .alert { padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid #C0392B; background: #FDECEA; color: #C0392B; }
</style>
</head>
<body>

<div class="form-box">
    <div class="header-tag"><i class="fas fa-hand-holding-medical"></i> Log Blood Donation</div>
    
    <?php if(!empty($msg)): ?>
        <div class="alert"><i class="fas fa-info-circle"></i> <?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        
        <div class="form-group">
            <label>Select Registered Active Donor</label>
            <select name="donor_id" class="form-control" required>
                <option value="">-- Choose Donor Profile --</option>
                <?php
                if ($donors_list && mysqli_num_rows($donors_list) > 0) {
                    while ($donor = mysqli_fetch_assoc($donors_list)) {
                        echo "<option value='".htmlspecialchars($donor['donor_id'])."'>".htmlspecialchars($donor['name'])." [".htmlspecialchars($donor['blood_group'])."]</option>";
                    }
                } else {
                    echo "<option value='' disabled>No active verified donors located</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Volume Collected (Units / ml Bags)</label>
            <input type="number" name="units" class="form-control" min="1" max="5" placeholder="e.g. 1" required>
        </div>

        <div class="form-group">
            <label>Donation Date</label>
            <input type="date" name="donation_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="btn-group">
            <a href="donations.php" class="btn-cancel">Cancel</a>
            <button type="submit" name="save_donation" class="btn-submit">Submit Entry</button>
        </div>
    </form>
</div>

</body>
</html>