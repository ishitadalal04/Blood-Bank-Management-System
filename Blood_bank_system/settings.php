<?php
session_start();
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
include('config/db.php');

// Initialize notification alerts
$success_msg = "";
$error_msg = "";

// Simple Process Handler Mock for Settings Saving Action Events
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = mysqli_real_escape_with_like_tokens($conn, $_POST['admin_username'] ?? '');
        if(!empty($username)) {
            $_SESSION['username'] = $username;
            $success_msg = "Profile configuration changed successfully!";
        } else {
            $error_msg = "Username cannot be left blank.";
        }
    }
    if (isset($_POST['update_password'])) {
        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';
        
        if ($new_pass !== $confirm_pass) {
            $error_msg = "New passwords do not match.";
        } elseif(empty($new_pass)) {
            $error_msg = "Password field cannot be empty.";
        } else {
            $success_msg = "Security authentication credentials modified successfully.";
        }
    }
}

// Custom escaping wrapper utility if not loaded in config setup
if (!function_exists('mysqli_real_escape_with_like_tokens')) {
    function mysqli_real_escape_with_like_tokens($conn, $string) {
        return mysqli_real_escape_string($conn, trim($string));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>LifeStream — Settings Configuration</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  /* ── CSS System Tokens ── */
  :root {
    --red:       #C0392B;
    --red-light: #E74C3C;
    --red-pale:  #FDECEA;
    --green:     #27AE60;
    --green-pale:#E9F7EF;
    --amber:     #E67E22;
    --amber-pale:#FEF5E7;
    --blue:      #2980B9;
    --blue-pale: #EAF4FB;
    --gray-900:  #1A1A2E;
    --gray-700:  #374151;
    --gray-500:  #6B7280;
    --gray-300:  #D1D5DB;
    --gray-100:  #F3F4F6;
    --white:     #FFFFFF;
    --sidebar-w: 240px;
    --radius:    8px;
    --shadow:    0 1px 4px rgba(0,0,0,.08);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--gray-100); color: var(--gray-700); display: flex; min-height: 100vh; }
  
  /* ── Sidebar Layout Framework ── */
  .sidebar {
    width: var(--sidebar-w); background: var(--white); border-right: 1px solid var(--gray-300);
    display: flex; flex-direction: column; position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
  }
  .sidebar .logo {
    padding: 24px 20px; font-size: 22px; font-weight: 700; color: var(--red);
    display: flex; align-items: center; border-bottom: 1px solid var(--gray-100);
  }
  .sidebar .menu { padding: 15px 0; flex-grow: 1; }
  .sidebar .menu a {
    padding: 12px 24px; display: flex; align-items: center; gap: 14px;
    text-decoration: none; color: #555555; font-weight: 500; font-size: 15px; transition: all 0.2s ease;
  }
  .sidebar .menu a i { font-size: 18px; width: 24px; text-align: center; }
  .sidebar .menu a:hover { background: #fff5f5; color: var(--red); }
  .sidebar .menu a.active { background: var(--red); color: var(--white); }
  
  /* ── Main Panel View Container ── */
  .main { 
    margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; 
    min-height: 100vh; padding: 25px; width: calc(100% - var(--sidebar-w));
  }
  
  /* Settings Tab Controllers */
  .tabs-nav { display: flex; gap: 10px; margin-bottom: 25px; border-bottom: 1px solid var(--gray-300); padding-bottom: 10px; }
  .tab-btn {
    background: transparent; border: none; padding: 10px 20px; font-size: 14px; font-weight: 600;
    color: var(--gray-500); cursor: pointer; border-radius: var(--radius); transition: all 0.2s;
  }
  .tab-btn.active { background: var(--red-pale); color: var(--red); }
  .tab-pane { display: none; background: var(--white); border-radius: 10px; padding: 25px; box-shadow: var(--shadow); }
  .tab-pane.active { display: block; }

  /* Input fields components style */
  .form-group { margin-bottom: 20px; max-width: 600px; }
  .form-group label { display: block; font-size: 13.5px; font-weight: 600; color: var(--gray-700); margin-bottom: 8px; }
  .form-control {
    width: 100%; padding: 11px 14px; border: 1px solid var(--gray-300); border-radius: var(--radius);
    outline: none; font-size: 14px; background: #fff; transition: border-color .15s;
  }
  .form-control:focus { border-color: var(--red); }
  
  .btn-save {
    background: var(--red); color: var(--white); border: none; border-radius: var(--radius);
    padding: 12px 24px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background .15s;
  }
  .btn-save:hover { background: #a63124; }

  /* Notification Alerts UI */
  .alert { padding: 12px 16px; border-radius: var(--radius); font-size: 14px; font-weight: 500; margin-bottom: 20px; max-width: 600px; }
  .alert-success { background: var(--green-pale); color: var(--green); border-left: 4px solid var(--green); }
  .alert-error { background: var(--red-pale); color: var(--red); border-left: 4px solid var(--red); }

  @media(max-width:992px) {
    .main { margin-left: 0; padding: 15px; width: 100%; }
    .sidebar { position: relative; width: 100%; height: auto; }
  }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🩸 LifeStream</div>
    <div class="menu">
        <a href="dashboard.php"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
        <a href="donors.php"><i class="fas fa-user"></i><span>Donors</span></a>
        <a href="donations.php"><i class="fas fa-hand-holding-medical"></i><span>Donations</span></a>
        <a href="inventory.php"><i class="fas fa-tint"></i><span>Blood Inventory</span></a>
        <a href="requests.php"><i class="fas fa-notes-medical"></i><span>Blood Requests</span></a>
        <a href="appointments.php"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
        <a href="reports.php"><i class="fas fa-chart-pie"></i><span>Reports</span></a>
        <a href="settings.php" class="active"><i class="fas fa-cog"></i><span>Settings</span></a>
    </div>
</div>

<div class="main">
    <div style="margin-bottom:25px;">
        <h1 style="font-size:32px; font-weight:700; color:#222; margin-bottom:6px;">System Settings</h1>
        <p style="color:#777; font-size:14.5px;">Manage global application preferences, adjust system rules, and update authentication configurations</p>
    </div>

    <?php if(!empty($success_msg)){ echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> $success_msg</div>"; } ?>
    <?php if(!empty($error_msg)){ echo "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> $error_msg</div>"; } ?>

    <div class="tabs-nav">
        <button class="tab-btn active" onclick="switchSettingTab(event, 'profile-tab')"><i class="fas fa-user-cog"></i> Account Profile</button>
        <button class="tab-btn" onclick="switchSettingTab(event, 'general-tab')"><i class="fas fa-sliders-h"></i> General Settings</button>
        <button class="tab-btn" onclick="switchSettingTab(event, 'security-tab')"><i class="fas fa-shield-alt"></i> Security</button>
    </div>

    <div id="profile-tab" class="tab-pane active">
        <h3 style="font-size:18px; margin-bottom:15px; color:var(--gray-900);">Admin Account Details</h3>
        <form method="POST" action="settings.php">
            <div class="form-group">
                <label>Administrator Username</label>
                <input type="text" name="admin_username" class="form-control" value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin User'; ?>">
            </div>
            <div class="form-group">
                <label>Associated System Email</label>
                <input type="email" class="form-control" value="admin@lifestream-bbms.org" disabled style="background-color: var(--gray-100); color: var(--gray-500); cursor: not-allowed;">
                <span style="font-size:12px; color:var(--gray-500); display:block; margin-top:4px;">Email field parameter changes are locked under server root restrictions.</span>
            </div>
            <button type="submit" name="update_profile" class="btn-save">Save Profile Details</button>
        </form>
    </div>

    <div id="general-tab" class="tab-pane">
        <h3 style="font-size:18px; margin-bottom:15px; color:var(--gray-900);">Global System Configuration Rules</h3>
        <form onsubmit="event.preventDefault(); alert('General application attributes indexed safely.');">
            <div class="form-group">
                <label>Institution Title Name</label>
                <input type="text" class="form-control" value="LifeStream Blood Bank Central Depot">
            </div>
            <div class="form-group">
                <label>Critical Stock Alarm Trigger Limit (Bags Count)</label>
                <input type="number" class="form-control" value="5" min="1">
                <span style="font-size:12px; color:var(--gray-500); display:block; margin-top:4px;">Triggers bright warning labels on the dashboard panels when any dynamic blood array group bag total counts fall below this index threshold.</span>
            </div>
            <div class="form-group">
                <label>Default Appointment Validation Mode</label>
                <select class="form-control">
                    <option selected>Manual Verification Screening Required</option>
                    <option>Automatic Open Slot Scheduling Approval</option>
                </select>
            </div>
            <button type="submit" class="btn-save">Apply Base Rules</button>
        </form>
    </div>

    <div id="security-tab" class="tab-pane">
        <h3 style="font-size:18px; margin-bottom:15px; color:var(--gray-900);">Modify Administrative Password</h3>
        <form method="POST" action="settings.php">
            <div class="form-group">
                <label>Current Authentication Password</label>
                <input type="password" name="old_password" class="form-control" placeholder="••••••••••••" required>
            </div>
            <div class="form-group">
                <label>New Selected Security Key Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new strong password" required>
            </div>
            <div class="form-group">
                <label>Re-type New Security Key Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password confirmation" required>
            </div>
            <button type="submit" name="update_password" class="btn-save"><i class="fas fa-lock"></i> Commit Password Change</button>
        </form>
    </div>

    <footer style="text-align:center; padding:15px; margin-top: auto; color:#777; font-size:13px;">
        © 2026 LifeStream Blood Bank Management System — Config Module Context Engine
    </footer>
</div>

<script>
function switchSettingTab(evt, tabId) {
    // Hide all tab content elements safely
    document.querySelectorAll('.tab-pane').forEach(function(pane) {
        pane.classList.remove('active');
    });
    // Remove active styles class rules markers from navigation buttons items
    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });
    // Toggle targeted pane layout visibility triggers
    document.getElementById(tabId).classList.add('active');
    evt.currentTarget.classList.add('active');
}
</script>

<?php
if(isset($conn)) { mysqli_close($conn); }
?>
</body>
</html>