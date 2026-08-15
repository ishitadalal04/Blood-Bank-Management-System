<?php
session_start();
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}
include('config/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>LifeStream — Blood Bank & Donor Management System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  /* ── Tokens ── */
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
    --radius:    8px;
    --shadow:    0 1px 4px rgba(0,0,0,.08);
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--gray-100); color: var(--gray-700); display: flex; min-height: 100vh; }
  
  /* ── Sidebar ── */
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
  
  /* ── Main Layout Workspace Canvas ── */
  .main { 
    margin-left: var(--sidebar-w); 
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    padding: 30px;
  }
  
  /* ── Pages ── */
  .page{
    display: none;
    padding: 10px 0;
    max-width: 1400px;
    width: 100%;
  }
  .page.active { display: block; }
  
  /* ── Table Elements Layout ── */
  .table-wrap { overflow-x: auto; width: 100%; }
  table { 
    width: 100%; 
    border-collapse: collapse; 
    background: var(--white);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
  }
  th { 
    background: var(--white);
    color: var(--gray-500);
    padding: 18px;
    font-size: 13px;
    text-align: left;
    border-bottom: 2px solid var(--gray-100);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
  }
  td { 
    padding: 18px;
    border-bottom: 1px solid var(--gray-100);
    color: var(--gray-700);
    font-size: 13.5px;
  }
  tr:hover td { background: #fafafa; }
  
  /* ── Badges & Status Pills ── */
  .pill {
    display: inline-block; font-size: 11px; font-weight: 600;
    border-radius: 99px; padding: 3px 10px;
  }
  .pill.available { background: var(--green-pale); color: var(--green); }
  .pill.expiring  { background: var(--amber-pale); color: var(--amber); }
  .pill.critical  { background: var(--red-pale);   color: var(--red); }
  
  /* ── Action Control Buttons ── */
  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    border: none; border-radius: var(--radius); padding: 10px 18px;
    font-size: 13.5px; font-weight: 600; cursor: pointer; transition: opacity .15s;
    text-decoration: none;
  }
  .btn:hover { opacity: .85; }
  .btn-danger { background: var(--red); color: #fff; }
  .btn-primary { background: var(--blue); color: #fff; }
  .btn-outline { background: transparent; border: 1px solid var(--gray-300); color: var(--gray-700); }
  .btn-sm { padding: 6px 12px; font-size: 12px; }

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
        <a href="donors.php" class="active">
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
    <div class="page active">
        
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:25px;">
            <div>
                <h1 style="font-size:36px; font-weight:700; color:#222; margin-bottom:6px;">
                    Donor Management
                </h1>
                <p style="color:#777; font-size:15px;">
                    Manage all registered blood donors
                </p>
            </div>
            <a href="add_donor.php" class="btn btn-danger">
               + Add Donor
            </a>
        </div>

        <?php
        $result = mysqli_query($conn,"SELECT * FROM donors ORDER BY donor_id DESC");
        if(!$result)
        {
            die(mysqli_error($conn));
        }
        $total = mysqli_num_rows($result);
        ?>

        <div style="background:#fff; padding:18px; border-radius:10px; box-shadow:var(--shadow); display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
            <div style="display:flex; align-items:center; gap:0;">
                <input
                    type="text"
                    id="searchDonor"
                    placeholder="Search donor..."
                    style="width:350px; padding:12px; border:1px solid #ddd; border-right:none; border-radius:6px 0 0 6px; outline:none;">
                <button style="background:#C0392B; color:white; border:none; padding:12px 16px; border-radius:0 6px 6px 0; cursor:pointer; font-size:16px;">
                    🔍
                </button>
            </div>
            <div style="font-size:16px; color:#555;">
                Total Donors : <strong style="color:#222;"><?php echo $total; ?></strong>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Blood Group</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if(mysqli_num_rows($result) > 0) {
                    $i = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name'] ?? 'N/A'); ?></strong></td>
                        <td><span style="font-weight:700; color:var(--red);"><?php echo htmlspecialchars($row['blood_group'] ?? 'N/A'); ?></span></td>
                        
                        <td>
                            <?php 
                            echo (isset($row['gender']) && !empty($row['gender'])) 
                                ? htmlspecialchars($row['gender']) 
                                : '<span style="color:var(--gray-500); font-style:italic;">Not Specified</span>'; 
                            ?>
                        </td>
                        
                        <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['city'] ?? 'N/A'); ?></td>
                        <td>
                        <?php
                        $donor_status = $row['status'] ?? 'Inactive';
                        if($donor_status == "Active") {
                            echo "<span class='pill available'>Active</span>";
                        } elseif($donor_status == "Pending") {
                            echo "<span class='pill expiring'>Pending</span>";
                        } else {
                            echo "<span class='pill critical'>Inactive</span>";
                        }
                        ?>
                        </td>
                        <td>
                            <a href="edit_donor.php?id=<?php echo $row['donor_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete_donor.php?id=<?php echo $row['donor_id']; ?>" onclick="return confirm('Delete this donor?');" class="btn btn-sm btn-outline">Delete</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:25px;">No Donors Found</td>
                    </tr>
                <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer style="text-align:center; padding:15px; margin-top: auto; color:#777;">
        © 2026 LifeStream Blood Bank Management System
    </footer>
</div>

<script>
document.getElementById("searchDonor").addEventListener("keyup", function() {
    var filter = this.value.toUpperCase();
    var tr = document.querySelectorAll("tbody tr");
    tr.forEach(function(row){
        let txt = row.innerText.toUpperCase();
        row.style.display = txt.indexOf(filter) > -1 ? "" : "none";
    });
});
</script>

<?php
if(isset($conn))
{
    mysqli_close($conn);
}
?>
</body>
</html>