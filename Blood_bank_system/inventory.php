<?php
session_start();
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
include('config/db.php');

/* ---------------- Fetch Blood Inventory Quantities ---------------- */
$inventory = [
    'A+'  => 0, 'A-'  => 0,
    'B+'  => 0, 'B-'  => 0,
    'AB+' => 0, 'AB-' => 0,
    'O+'  => 0, 'O-'  => 0
];

// FIXED: Changed SUM(quantity) to SUM(units_available) to match your real database schema columns
$result = mysqli_query($conn, "SELECT blood_group, SUM(units_available) AS total_units FROM blood_inventory GROUP BY blood_group");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $bg = strtoupper(trim($row['blood_group']));
        if(array_key_exists($bg, $inventory)) {
            $inventory[$bg] = (int)$row['total_units'];
        }
    }
}

// Calculate Total Stock across all categories
$total_stock = array_sum($inventory);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>LifeStream — Blood Inventory Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
    --sidebar-w: 260px;
    --radius:    12px;
    --shadow:    0 4px 15px rgba(0,0,0,.04);
  }
  
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--gray-100); color: var(--gray-700); display: flex; min-height: 100vh; }
  
  /* ── Sidebar Component Layout ── */
  .sidebar {
    width: var(--sidebar-w);
    background: var(--white);
    border-right: 1px solid var(--gray-300);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 100;
  }
  .sidebar .logo {
    padding: 24px 20px;
    font-size: 22px;
    font-weight: 700;
    color: var(--red);
    display: flex;
    align-items: center;
    border-bottom: 1px solid var(--gray-100);
  }
  .sidebar .menu {
    padding: 15px 0;
    flex-grow: 1;
  }
  .sidebar .menu a {
    padding: 12px 24px;
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    color: #555555;
    font-weight: 500;
    font-size: 15px;
    transition: all 0.2s ease;
  }
  .sidebar .menu a i {
    font-size: 18px;
    width: 24px;
    text-align: center;
  }
  .sidebar .menu a:hover {
    background: #fff5f5;
    color: var(--red);
  }
  .sidebar .menu a.active {
    background: var(--red);
    color: var(--white);
  }
  
  /* ── Main Panel Control Area ── */
  .main { 
    margin-left: var(--sidebar-w); 
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    padding: 30px;
  }
  
  .page {
    max-width: 1400px;
    width: 100%;
    margin: 0 auto;
  }

  /* ── Inventory Presentation Grid Cards ── */
  .inventory-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 25px;
  }
  .inv-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--shadow);
    border-top: 4px solid var(--red);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .inv-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,.06);
  }
  .inv-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }
  .inv-blood-type {
    font-size: 28px;
    font-weight: 800;
    color: var(--gray-900);
  }
  .inv-icon-drop {
    font-size: 32px;
    color: var(--red);
  }
  .inv-volume {
    font-size: 22px;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 5px;
  }
  .inv-bar-bg {
    background: var(--gray-100);
    border-radius: 99px;
    height: 10px;
    overflow: hidden;
    margin-top: 12px;
  }
  .inv-bar-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--red) 0%, var(--red-light) 100%);
    transition: width 0.6s ease;
  }
  
  /* Status Pill Indicators */
  .pill {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    text-transform: uppercase;
  }
  .pill.stable { background: var(--green-pale); color: var(--green); }
  .pill.low { background: var(--amber-pale); color: var(--amber); }
  .pill.critical { background: var(--red-pale); color: var(--red); }

  .btn-danger-custom {
    background-color: var(--red);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: opacity 0.15s;
  }
  .btn-danger-custom:hover {
    opacity: 0.9;
    color: white;
  }

  @media(max-width:992px){
    .main { margin-left: 0; padding: 20px; }
    .sidebar { position: relative; width: 100%; height: auto; }
  }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        🩸 LifeStream
    </div>
    <div class="menu">
        <a href="dashboard.php">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
        <a href="donors.php">
            <i class="fas fa-user"></i>
            <span>Donors</span>
        </a>
        <a href="donations.php">
            <i class="fas fa-hand-holding-medical"></i>
            <span>Donations</span>
        </a>
        <a href="inventory.php" class="active">
            <i class="fas fa-tint"></i>
            <span>Blood Inventory</span>
        </a>
        <a href="requests.php">
            <i class="fas fa-notes-medical"></i>
            <span>Blood Requests</span>
        </a>
        <a href="appointments.php">
            <i class="fas fa-calendar-check"></i>
            <span>Appointments</span>
        </a>
        <a href="reports.php">
            <i class="fas fa-chart-pie"></i>
            <span>Reports</span>
        </a>
        <a href="settings.php">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </div>
    
    <div style="position:absolute; bottom:20px; left:20px; right:20px; border-top:1px solid #eee; padding-top:20px;">
        <div style="display:flex; align-items:center; gap:12px;">
            <div style="width:45px; height:45px; border-radius:50%; background:#d63031; color:white; display:flex; justify-content:center; align-items:center; font-size:18px; font-weight:bold;">
                <?php echo isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'],0,1)) : 'A'; ?>
            </div>
            <div>
                <div style="font-size:15px; font-weight:600; color:#222;">
                    <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin User'; ?>
                </div>
                <div style="color:#888; font-size:13px;">
                    Administrator
                </div>
            </div>
        </div>
    </div>
</div>

<div class="main">
    <div class="page">
        
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:30px;">
            <div>
                <h1 style="font-size:36px; font-weight:700; color:#222; margin-bottom:6px;">
                    Blood Stock Inventory
                </h1>
                <p style="color:#777; font-size:15px;">
                    Real-time monitoring of available blood products grouped by blood type
                </p>
            </div>
            <div style="text-align: right;">
                <div style="background: var(--white); padding: 10px 20px; border-radius: var(--radius); box-shadow: var(--shadow); font-weight: 700; font-size: 16px;">
                    Total Stock: <span style="color: var(--red); font-size: 20px;"><?php echo $total_stock; ?> Units</span>
                </div>
            </div>
        </div>

        <div class="inventory-grid">
            <?php 
            foreach($inventory as $blood_type => $units) {
                // Determine capacity health metrics percentages for visual progress bars
                // Assumed baseline max capacity threshold limit for visualization = 100 Units
                $max_capacity = 100;
                $percentage = min(($units / $max_capacity) * 100, 100);
                
                // Track visual safe alerts status coloring
                if($units >= 40) {
                    $status_pill = "<span class='pill stable'>Stable Stock</span>";
                } elseif($units > 15 && $units < 40) {
                    $status_pill = "<span class='pill low'>Low Stock</span>";
                } else {
                    $status_pill = "<span class='pill critical'>Critical Level</span>";
                }
            ?>
                <div class="inv-card">
                    <div class="inv-header">
                        <span class="inv-blood-type"><?php echo $blood_type; ?></span>
                        <i class="fas fa-tint inv-icon-drop"></i>
                    </div>
                    <div class="inv-volume">
                        <?php echo $units; ?> <span style="font-size:14px; font-weight:500; color:var(--gray-500);">Units Available</span>
                    </div>
                    <div>
                        <?php echo $status_pill; ?>
                    </div>
                    <div class="inv-bar-bg">
                        <div class="inv-bar-fill" style="width: <?php echo $percentage; ?>%;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 11px; color: var(--gray-500); margin-top: 6px;">
                        <span>0 Units</span>
                        <span>Max Cap (100)</span>
                    </div>
                </div>
            <?php 
            } 
            ?>
        </div>

    </div>

    <footer style="text-align:center; padding:20px; margin-top: 60px; color:#777; border-top: 1px solid #eaeaea;">
        © 2026 LifeStream Blood Bank Management System
    </footer>
</div>

</body>
</html>