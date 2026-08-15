<?php
session_start();
include('config/db.php');

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // Match criteria against the administrative users list
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='admin' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        $_SESSION['user_id'] = $user_data['id'] ?? $user_data['user_id'];
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['role'] = 'admin';

        header("Location: dashboard.php");
        exit();
    } else {
        $error_msg = "Administrative credentials not verified.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Administrative Authentication</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { --red: #C0392B; --red-hover: #A63124; --gray-100: #F3F4F6; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
  .login-box { background: white; width: 100%; max-width: 400px; padding: 35px 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
  .header-tag { text-align: center; color: var(--red); font-size: 24px; font-weight: 700; margin-bottom: 25px; }
  .form-group { margin-bottom: 20px; }
  .form-group label { display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
  .form-control { width: 100%; padding: 11px 14px; border: 1px solid #D1D5DB; border-radius: 6px; outline: none; font-size: 14px; }
  .form-control:focus { border-color: var(--red); }
  .btn-submit { width: 100%; background: var(--red); color: white; border: none; padding: 12px; font-size: 15px; font-weight: 600; border-radius: 6px; cursor: pointer; margin-top: 10px; }
  .btn-submit:hover { background: var(--red-hover); }
  .back-btn { display: block; text-align: center; margin-top: 20px; font-size: 13.5px; color: #6B7280; text-decoration: none; }
  .alert { background: #FDECEA; color: var(--red); padding: 12px; border-radius: 6px; font-size: 13.5px; margin-bottom: 20px; border-left: 4px solid var(--red); }
</style>
</head>
<body>

<div class="login-box">
    <div class="header-tag"><i class="fas fa-user-shield"></i> Admin Workspace</div>
    
    <?php if(!empty($error_msg)): ?>
        <div class="alert"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>Admin Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter system username" required>
        </div>
        <div class="form-group">
            <label>Admin Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn-submit">Login into System</button>
    </form>
    
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Return to main gateway</a>
</div>

</body>
</html>