<?php
session_start();
include('config/db.php');

$error_msg = "";
$submitted_email = ""; // Variable to hold the email if login fails

// Check for POST request directly
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    
    // Save the email so the user doesn't have to retype it
    $submitted_email = htmlspecialchars($email);

    // Query checking the donors table
    $query = "SELECT * FROM donors WHERE email='$email' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $donor_data = mysqli_fetch_assoc($result);
        
        // Match columns safely dynamically based on your table schemas
        $_SESSION['user_id']  = $donor_data['id'] ?? $donor_data['donor_id'];
        $_SESSION['username'] = $donor_data['name'] ?? $donor_data['full_name'];
        $_SESSION['email']    = $donor_data['email'];
        $_SESSION['role']     = 'user';

        // Redirect standard donors safely to user_home.php
        header("Location: user_home.php");
        exit();
    } else {
        $error_msg = "Invalid email address or password configuration.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Donor Portal Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { 
    --blue: #2980B9; 
    --blue-hover: #216A9B; 
    --gray-100: #F3F4F6; 
  }
  body { 
    font-family: 'Segoe UI', sans-serif; 
    background: var(--gray-100); 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    min-height: 100vh; 
    margin: 0; 
  }
  .login-box { 
    background: white; 
    width: 100%; 
    max-width: 400px; 
    padding: 35px 30px; 
    border-radius: 8px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.06); 
  }
  .header-tag { 
    text-align: center; 
    color: var(--blue); 
    font-size: 24px; 
    font-weight: 700; 
    margin-bottom: 25px; 
  }
  .form-group { 
    margin-bottom: 20px; 
  }
  .form-group label { 
    display: block; 
    font-size: 13.5px; 
    font-weight: 600; 
    color: #374151; 
    margin-bottom: 6px; 
  }
  .form-control { 
    width: 100%; 
    padding: 11px 14px; 
    border: 1px solid #D1D5DB; 
    border-radius: 6px; 
    outline: none; 
    font-size: 14px; 
    box-sizing: border-box; 
  }
  .form-control:focus { 
    border-color: var(--blue); 
  }
  .btn-submit { 
    width: 100%; 
    background: var(--blue); 
    color: white; 
    border: none; 
    padding: 12px; 
    font-size: 15px; 
    font-weight: 600; 
    border-radius: 6px; 
    cursor: pointer; 
    margin-top: 5px; 
  }
  .btn-submit:hover { 
    background: var(--blue-hover); 
  }
  .back-btn { 
    display: block; 
    text-align: center; 
    margin-top: 25px; 
    font-size: 13.5px; 
    color: #6B7280; 
    text-decoration: none; 
  }
  .alert { 
    background: #FDECEA; 
    color: #C0392B; 
    padding: 12px; 
    border-radius: 6px; 
    font-size: 13.5px; 
    margin-bottom: 20px; 
    border-left: 4px solid #C0392B; 
  }
</style>
</head>
<body>

<div class="login-box">
    <div class="header-tag"><i class="fas fa-user-circle"></i> Donor Portal</div>
    
    <?php if(!empty($error_msg)): ?>
        <div class="alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="user_login.php">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" value="<?php echo $submitted_email; ?>" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-submit">Sign In with Email</button>
    </form>
    
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Return to main gateway</a>
</div>

</body>
</html>