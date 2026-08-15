<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include('config/db.php');

/* ---------------- Dashboard Statistics ---------------- */
$totalDonors = 0;
$totalBloodUnits = 0;
$pendingRequests = 0;
$todayDonations = 0;

/* Total Donors */
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM donors");
if($result){
    $row = mysqli_fetch_assoc($result);
    $totalDonors = $row['total'];
}

/* Blood Units - FIXED: Changed 'quantity' to match your actual database column 'units_available' */
$result = mysqli_query($conn, "SELECT SUM(units_available) AS total FROM blood_inventory");
if($result){
    $row = mysqli_fetch_assoc($result);
    $totalBloodUnits = $row['total'] ?? 0;
}

/* Pending Requests */
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM blood_requests WHERE status='Pending'");
if($result){
    $row = mysqli_fetch_assoc($result);
    $pendingRequests = $row['total'];
}

/* Today's Donations */
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM donations WHERE DATE(donation_date)=CURDATE()");
if($result){
    $row = mysqli_fetch_assoc($result);
    $todayDonations = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LifeStream Blood Bank - Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
body{
    background:#f5f7fb;
    font-family:'Segoe UI',sans-serif;
    color:#333;
    margin: 0;
    padding: 0;
}

/* --- FIXED LEFT SIDEBAR --- */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background: #ffffff;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.03);
    z-index:1000;
    display: flex;
    flex-direction: column;
    border-right: 1px solid #eaeaea;
}
.sidebar .logo {
    padding: 24px 20px;
    font-size: 22px;
    font-weight: 700;
    color: #dc3545;
    display: flex;
    align-items: center;
    border-bottom: 1px solid #f5f5f5;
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
    color: #dc3545;
}
.sidebar .menu a.active {
    background: #dc3545;
    color: #ffffff;
}

.main{
    margin-left:260px; 
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.topbar{
    background:#fff;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
}
.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #222;
}
.logout {
    text-decoration: none;
    background: #dc3545;
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
    font-weight: 500;
    transition: 0.2s;
}
.logout:hover {
    background: #bd2130;
    color: white;
}
.content{
    padding:30px;
    width: 100%;
}
.stat-card{
    border:none;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.05);
    transition:.3s;
    background: #ffffff;
}
.stat-card:hover{
    transform:translateY(-6px);
}
.card-icon{
    width:65px;
    height:65px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:white;
}
.bg-red{ background:#dc3545; }
.bg-blue{ background:#0d6efd; }
.bg-green{ background:#198754; }
.bg-orange{ background:#fd7e14; }

@media(max-width:992px){
    .main { margin-left: 0; }
    .sidebar { position: relative; width: 100%; height: auto; }
    .topbar { flex-direction: column; gap: 15px; }
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        🩸 LifeStream
    </div>
    <div class="menu">
        <a href="dashboard.php" class="active">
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
        <a href="inventory.php">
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
    
    <div class="topbar">
        <div>
            <div class="page-title">Dashboard</div>
            <div style="color:#777; font-size:14px; margin-top:5px;">
                Welcome back, <strong><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?></strong>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:20px;">
            <div style="position:relative;">
                <i class="fas fa-search" style="position:absolute; left:15px; top:13px; color:#888;"></i>
                <input type="text" placeholder="Search..." style="width:250px; padding:10px 15px 10px 40px; border:1px solid #ddd; border-radius:30px; outline:none;">
            </div>
            <div style="position:relative; font-size:22px; cursor:pointer;">
                <i class="fas fa-bell"></i>
                <span style="position:absolute; top:-5px; right:-8px; width:10px; height:10px; background:red; border-radius:50%;"></span>
            </div>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="content">
        <h2 style="margin-bottom:25px; color:#222; font-weight:700;">Dashboard Overview</h2>
        
        <div class="container-fluid px-0 mt-4">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Donors</h6>
                                <h2 class="fw-bold mb-1"><?php echo $totalDonors; ?></h2>
                                <small class="text-success"><i class="bi bi-arrow-up"></i> Registered Donors</small>
                            </div>
                            <div class="card-icon bg-red">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Blood Units</h6>
                                <h2 class="fw-bold mb-1"><?php echo $totalBloodUnits; ?></h2>
                                <small class="text-secondary">Available Units</small>
                            </div>
                            <div class="card-icon bg-blue">
                                <i class="bi bi-droplet-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Pending Requests</h6>
                                <h2 class="fw-bold mb-1"><?php echo $pendingRequests; ?></h2>
                                <small class="text-danger">Need Approval</small>
                            </div>
                            <div class="card-icon bg-orange">
                                <i class="bi bi-clipboard2-pulse-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Today's Donations</h6>
                                <h2 class="fw-bold mb-1"><?php echo $todayDonations; ?></h2>
                                <small class="text-success"><i class="bi bi-heart-pulse-fill"></i> Today's Activity</small>
                            </div>
                            <div class="card-icon bg-green">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-6 col-md-3">
                <a href="add_donor.php" style="text-decoration:none; background:#ffffff; padding:25px; border-radius:15px; display:block; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.04); transition:.3s; color:#222;">
                    <i class="fas fa-user-plus" style="font-size:40px; color:#d63031; margin-bottom:15px;"></i>
                    <h3 style="font-size: 18px; font-weight: 700;">Add Donor</h3>
                    <p style="margin-top:8px; color:#777; font-size:14px; margin-bottom:0;">Register New Donor</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="inventory.php" style="text-decoration:none; background:#ffffff; padding:25px; border-radius:15px; display:block; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.04); color:#222;">
                    <i class="fas fa-tint" style="font-size:40px; color:#d63031; margin-bottom:15px;"></i>
                    <h3 style="font-size: 18px; font-weight: 700;">Blood Inventory</h3>
                    <p style="margin-top:8px; color:#777; font-size:14px; margin-bottom:0;">Manage Blood Stock</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="requests.php" style="text-decoration:none; background:#ffffff; padding:25px; border-radius:15px; display:block; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.04); color:#222;">
                    <i class="fas fa-notes-medical" style="font-size:40px; color:#d63031; margin-bottom:15px;"></i>
                    <h3 style="font-size: 18px; font-weight: 700;">Blood Requests</h3>
                    <p style="margin-top:8px; color:#777; font-size:14px; margin-bottom:0;">View Requests</p>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="reports.php" style="text-decoration:none; background:#ffffff; padding:25px; border-radius:15px; display:block; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,.04); color:#222;">
                    <i class="fas fa-chart-line" style="font-size:40px; color:#d63031; margin-bottom:15px;"></i>
                    <h3 style="font-size: 18px; font-weight: 700;">Reports</h3>
                    <p style="margin-top:8px; color:#777; font-size:14px; margin-bottom:0;">View Analytics</p>
                </a>
            </div>
        </div>

        <footer style="margin-top:50px; background:#fff; padding:20px; border-radius:15px; text-align:center; color:#777; box-shadow:0 10px 30px rgba(0,0,0,.04);">
            <p style="font-size:15px; margin-bottom:0;">
                © 2026 <strong style="color:#d63031;">LifeStream Blood Bank Management System</strong>
            </p>
            <p style="margin-top:8px; font-size:13px; margin-bottom:0;">
                Developed using PHP, MySQL, HTML5, CSS3 & JavaScript
            </p>
        </footer>
        
    </div></div><?php
mysqli_close($conn);
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>