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

// 1. Fetch the donor record dynamically using the passed URL parameter id
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $donor_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "SELECT * FROM donors WHERE donor_id = '$donor_id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $donor = mysqli_fetch_assoc($result);
    } else {
        die("<div style='padding:25px; color:#c0392b; background:#fdecea; font-family:sans-serif; text-align:center;'>Error: Donor record not found.</div>");
    }
} else {
    header("Location: donors.php");
    exit();
}

// 2. Process form submission to update donor properties
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_donor'])) {
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $city        = mysqli_real_escape_string($conn, trim($_POST['city']));
    $status      = mysqli_real_escape_string($conn, $_POST['status']);

    $update_query = "UPDATE donors SET 
                        name = '$name', 
                        email = '$email', 
                        blood_group = '$blood_group', 
                        gender = '$gender', 
                        phone = '$phone', 
                        city = '$city', 
                        status = '$status' 
                     WHERE donor_id = '$donor_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Donor record updated successfully!'); window.location.href='donors.php';</script>";
        exit();
    } else {
        $msg = "Error updating profile: " . mysqli_error($conn);
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Edit Donor Profile</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { 
    --red: #C0392B; 
    --blue: #2980B9; 
    --blue-hover: #216A9B; 
    --gray-100: #F3F4F6; 
    --gray-700: #374151;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 40px 20px; }
  .form-box { background: white; width: 100%; max-width: 500px; padding: 35px 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
  .header-tag { text-align: center; color: var(--red); font-size: 24px; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; justify-content: center; gap: 10px; }
  .form-group { margin-bottom: 18px; }
  .form-group label { display: block; font-size: 13.5px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
  .form-control { width: 100%; padding: 11px 14px; border: 1px solid #D1D5DB; border-radius: 6px; outline: none; font-size: 14px; color: #222; }
  .form-control:focus { border-color: var(--blue); }
  
  .btn-group { display: flex; gap: 12px; margin-top: 25px; }
  .btn-submit { flex: 1; background: var(--blue); color: white; border: none; padding: 12px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.2s; }
  .btn-submit:hover { background: var(--blue-hover); }
  .btn-cancel { display: block; text-align: center; text-decoration: none; background: #e5e7eb; color: #4b5563; padding: 12px 20px; font-size: 15px; font-weight: 600; border-radius: 6px; transition: background 0.2s; }
  .btn-cancel:hover { background: #d1d5db; }
  
  .alert { padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid #C0392B; background: #FDECEA; color: #C0392B; }
</style>
</head>
<body>

<div class="form-box">
    <div class="header-tag"><i class="fas fa-user-edit"></i> Edit Donor Record</div>
    
    <?php if(!empty($msg)): ?>
        <div class="alert"><i class="fas fa-info-circle"></i> <?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_donor.php?id=<?php echo $donor['donor_id']; ?>">
        
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($donor['name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($donor['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Blood Group</label>
            <select name="blood_group" class="form-control" required>
                <?php
                $bg_options = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                foreach ($bg_options as $option) {
                    $selected = (($donor['blood_group'] ?? '') === $option) ? 'selected' : '';
                    echo "<option value='$option' $selected>$option</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="Male" <?php echo (($donor['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo (($donor['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo (($donor['gender'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Contact Phone Number</label>
            <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($donor['phone'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>City / Location</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($donor['city'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Active" <?php echo (($donor['status'] ?? '') === 'Active') ? 'selected' : ''; ?>>Active</option>
                <option value="Pending" <?php echo (($donor['status'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Inactive" <?php echo (($donor['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>

        <div class="btn-group">
            <a href="donors.php" class="btn-cancel">Cancel</a>
            <button type="submit" name="update_donor" class="btn-submit">Save Adjustments</button>
        </div>
    </form>
</div>

</body>
</html>