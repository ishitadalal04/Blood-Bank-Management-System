<?php
session_start();
include('config/db.php');

$msg = "";
$msg_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    
    // Securely collect and sanitize the new fields
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));

    // Check if the user email is already registered in the system
    $check_query = "SELECT * FROM donors WHERE email='$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $msg = "This email address is already registered. Try logging in.";
        $msg_type = "error";
    } else {
        // Insert details into the table and explicitly set status to 'Active'
        $insert_query = "INSERT INTO donors (name, email, password, blood_group, gender, phone, city, status) 
                         VALUES ('$name', '$email', '$password', '$blood_group', '$gender', '$phone', '$city', 'Active')";
        
        if (mysqli_query($conn, $insert_query)) {
            $msg = "Registration successful! You can now log in below.";
            $msg_type = "success";
        } else {
            $msg = "Error creating account: " . mysqli_error($conn);
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Create Account</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { --blue: #2980B9; --blue-hover: #216A9B; --gray-100: #F3F4F6; }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px 0; }
  .reg-box { background: white; width: 100%; max-width: 420px; padding: 35px 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); margin: 20px 0; }
  .header-tag { text-align: center; color: var(--blue); font-size: 24px; font-weight: 700; margin-bottom: 25px; }
  .form-group { margin-bottom: 18px; }
  .form-group label { display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
  .form-control { width: 100%; padding: 11px 14px; border: 1px solid #D1D5DB; border-radius: 6px; outline: none; font-size: 14px; }
  .form-control:focus { border-color: var(--blue); }
  .btn-submit { width: 100%; background: var(--blue); color: white; border: none; padding: 12px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; margin-top: 10px; }
  .btn-submit:hover { background: var(--blue-hover); }
  .link-text { display: block; text-align: center; margin-top: 20px; font-size: 13.5px; color: #6B7280; text-decoration: none; }
  .link-text a { color: var(--blue); text-decoration: none; font-weight: 600; }
  .alert { padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid; }
  .alert.error { background: #FDECEA; color: #C0392B; border-left-color: #C0392B; }
  .alert.success { background: #E8F8F5; color: #117A65; border-left-color: #117A65; }
</style>
</head>
<body>

<div class="reg-box">
    <div class="header-tag"><i class="fas fa-user-plus"></i> Donor Registration</div>
    
    <?php if(!empty($msg)): ?>
        <div class="alert <?php echo $msg_type; ?>"><i class="fas fa-info-circle"></i> <?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="user_register.php">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
        </div>
        <div class="form-group">
            <label>Your Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>
        <div class="form-group">
            <label>Blood Group</label>
            <select name="blood_group" class="form-control" required>
                <option value="">Select blood type</option>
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
            <label>Gender</label>
            <select name="gender" class="form-control" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Contact Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="e.g. 9876543210" required>
        </div>

        <div class="form-group">
            <label>City / Location</label>
            <input type="text" name="city" class="form-control" placeholder="e.g. Pune" required>
        </div>

        <div class="form-group">
            <label>Create Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create your account password" required>
        </div>
        <button type="submit" class="btn-submit">Register Account</button>
    </form>
    
    <p class="link-text">Already have an account? <a href="user_login.php">Log In here</a></p>
</div>

</body>
</html>