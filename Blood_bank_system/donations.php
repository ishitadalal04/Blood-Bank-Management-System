<?php
session_start();
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
include('config/db.php');

// 1. Total Donations Count
$totalDonationsQuery = mysqli_query($conn,"SELECT COUNT(*) AS total FROM donations");
if(!$totalDonationsQuery)
{
    die("Query Failed: " . mysqli_error($conn));
}
$row = mysqli_fetch_assoc($totalDonationsQuery);
$totalDonations = $row['total'];

// 2. LIVE METRIC DATA AGGREGATIONS
// Completed Donations (Since all direct entries are processed logs)
$successfulDonations = $totalDonations;

// Pending Donations set to 0 safely (handled inside requests.php dashboard instead)
$pendingDonations = 0;

// Aggregate Total Blood Units Collected Across System Lifetime
$unitsQuery = mysqli_query($conn, "SELECT SUM(units) AS total FROM donations");
$unitsRow = mysqli_fetch_assoc($unitsQuery);
$bloodUnits = ($unitsRow['total'] != null) ? $unitsRow['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Donations | LifeStream Blood Bank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/style.css">
<style>
body{
    background:#f5f6fa;
    font-family:'Segoe UI',sans-serif;
    color:#333;
    margin: 0;
    padding: 0;
}

/* --- FIXED LEFT SIDEBAR --- */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #ffffff;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.03);
    z-index: 1000;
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

/* --- MAIN LAYOUT WINDOW --- */
.main-content {
    margin-left: 260px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.container-fluid{
    padding:30px;
}
.topbar{
    background:#fff;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    margin-bottom:25px;
}
.topbar-title{
    font-size:28px;
    font-weight:700;
}
.topbar-actions{
    display:flex;
    align-items:center;
    gap:15px;
}
.icon-btn{
    border:none;
    background:#f2f2f2;
    width:42px;
    height:42px;
    border-radius:50%;
    cursor:pointer;
    position:relative;
}
.dot{
    position:absolute;
    width:8px;
    height:8px;
    background:red;
    border-radius:50%;
    top:10px;
    right:10px;
}
.card{
    border:none;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;
}
.card:hover{
    transform:translateY(-5px);
}
.card-body{
    padding:25px;
}
.card h6{
    color:#777;
    font-size:15px;
    margin-bottom:12px;
}
.card h2{
    font-size:38px;
    font-weight:bold;
}
.card p{
    margin-top:10px;
}
.card-header{
    background:#fff;
    border:none;
    padding:20px;
}
.card-header h4{
    font-weight:bold;
}
.btn-danger{
    background:#C0392B;
    border:none;
}
.btn-danger:hover{
    background:#a93226;
}
.btn-primary{
    background:#0d6efd;
}
.btn{
    border-radius:8px;
}
.form-control{
    height:45px;
    border-radius:8px;
}
.table{
    background:#fff;
    border-radius:10px;
    overflow:hidden;
}
.table thead{
    background:#C0392B;
    color:#fff;
}
.table thead th{
    border:none;
    padding:15px;
    font-size:14px;
}
.table td{
    padding:15px;
    vertical-align:middle;
}
.table tbody tr:hover{
    background:#f7f7f7;
}
footer{
    margin-top:40px;
    text-align:center;
    color:#777;
    padding:20px;
}
@media(max-width:992px){
.main-content {
    margin-left: 0;
}
.sidebar {
    position: relative;
    width: 100%;
    height: auto;
}
.topbar{
    flex-direction:column;
    gap:15px;
}
.topbar-title{
    font-size:22px;
}
.card{
    margin-bottom:20px;
}
}
</style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-tint me-2"></i> LifeStream
        </div>
        
        <div class="menu">
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
            <a href="donors.php"><i class="fas fa-user"></i> <span>Donors</span></a>
            <a href="donations.php" class="active"><i class="fas fa-hand-holding-medical"></i> <span>Donations</span></a>
            <a href="inventory.php"><i class="fas fa-tint"></i> <span>Blood Inventory</span></a>
            <a href="requests.php"><i class="fas fa-notes-medical"></i> <span>Blood Requests</span></a>
            <a href="appointments.php"><i class="fas fa-calendar-check"></i> <span>Appointments</span></a>
            <a href="reports.php"><i class="fas fa-chart-pie"></i> <span>Reports</span></a>
            <a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a>
        </div>
    </div>

    <div class="main-content">
        
        <header class="topbar">
            <div class="topbar-title">
                Donation Management
            </div>
            <div class="topbar-actions">
                <button class="icon-btn">
                    <i class="fas fa-bell"></i>
                    <span class="dot"></span>
                </button>
                <div class="d-flex align-items-center gap-3">
                    <strong>
                        <?php
                        echo isset($_SESSION['username'])
                        ? htmlspecialchars($_SESSION['username'])
                        : "Administrator";
                        ?>
                    </strong>
                    <a href="logout.php" class="btn btn-danger">
                        Logout
                    </a>
                </div>
            </div>
        </header>

        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6>Total Donations</h6>
                            <h2><?php echo $totalDonations; ?></h2>
                            <p class="text-success">
                                <i class="fas fa-arrow-up"></i> All Records
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6>Completed</h6>
                            <h2><?php echo $successfulDonations; ?></h2>
                            <p class="text-primary">Completed Donations</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6>Pending</h6>
                            <h2><?php echo $pendingDonations; ?></h2>
                            <p class="text-danger">Waiting Approval</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6>Blood Units</h6>
                            <h2><?php echo $bloodUnits; ?></h2>
                            <p class="text-secondary">Units Collected</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <br>
            
            <div class="card shadow border-0 mt-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-hand-holding-medical text-danger"></i> Donation Records
                    </h4>
                    <a href="add_donation.php" class="btn btn-danger">
                        <i class="fas fa-plus"></i> Add Donation
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" id="searchDonation" class="form-control" placeholder="Search Donation...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-danger">
                                <tr>
                                    <th>#</th>
                                    <th>Donor Name</th>
                                    <th>Blood Group</th>
                                    <th>Units</th>
                                    <th>Donation Date</th>
                                    <th width="180">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            // Fetches the data with an INNER JOIN to handle the name resolution
                            $sql = "SELECT d.*, dn.name 
                                    FROM donations d 
                                    INNER JOIN donors dn ON d.donor_id = dn.donor_id 
                                    ORDER BY d.donation_id DESC";
                                    
                            $result = mysqli_query($conn, $sql);
                            if(!$result){
                                die("Query Failed: " . mysqli_error($conn));
                            }
                            
                            if (mysqli_num_rows($result) > 0) {
                                $i = 1;
                                while($row = mysqli_fetch_assoc($result)) {
                            ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight:600; color:#222;"><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><span class="badge bg-light text-danger border border-danger font-weight-bold" style="font-size:13px; font-weight:700;"><?php echo htmlspecialchars($row['blood_group']); ?></span></td>
                                        <td style="font-weight:600;"><?php echo htmlspecialchars($row['units']); ?> Units</td>
                                        <td><?php echo date("d M Y", strtotime($row['donation_date'])); ?></td>
                                        <td>
                                            <a href="edit_donation.php?id=<?php echo $row['donation_id']; ?>" class="btn btn-sm btn-primary me-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="delete_donation.php?id=<?php echo $row['donation_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this donation record?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center p-5">
                                        <h5>No Donation Records Found</h5>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <footer class="text-center mt-5 mb-3 text-secondary">
                © 2026 LifeStream Blood Bank Management System
            </footer>
        </div> </div> <?php
mysqli_close($conn);
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("searchDonation").addEventListener("keyup",function(){
    let filter=this.value.toUpperCase();
    let rows=document.querySelectorAll("tbody tr");
    rows.forEach(function(row){
        let txt=row.innerText.toUpperCase();
        row.style.display=txt.indexOf(filter)>-1?"":"none";
    });
});
</script>
</body>
</html>