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
<title>LifeStream — Donor Appointments Management</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root {
    --red:       #C0392B;
    --red-light: #E74C3C;
    --red-pale:  #FDECEA;
    --green:     #27AE60;
    --green-pale:#E9F7EF;
    --amber:     #E67E22;
    --amber-pale:#FEF5E7;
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
  }
  .sidebar .menu a:hover {
    background: #fff5f5;
    color: var(--red);
  }
  .sidebar .menu a.active {
    background: var(--red);
    color: var(--white);
  }
  
  .main { 
    margin-left: var(--sidebar-w); 
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    padding: 25px;
    width: calc(100% - var(--sidebar-w));
  }
  
  .table-wrap { 
    overflow-x: auto; 
    width: 100%; 
    background: var(--white);
    border-radius: 10px;
    box-shadow: var(--shadow);
  }
  table { width: 100%; border-collapse: collapse; }
  th { 
    background: var(--white);
    color: var(--gray-500);
    padding: 14px 12px;
    font-size: 12.5px;
    text-align: left;
    border-bottom: 2px solid var(--gray-100);
    text-transform: uppercase;
    font-weight: 600;
  }
  td { padding: 14px 12px; border-bottom: 1px solid var(--gray-100); font-size: 13px; }
  
  .pill { display: inline-block; font-size: 11px; font-weight: 600; border-radius: 99px; padding: 3px 10px; text-transform: uppercase; }
  .pill.approved { background: var(--green-pale); color: var(--green); }
  .pill.pending  { background: var(--amber-pale); color: var(--amber); }
  .pill.cancelled { background: var(--red-pale);   color: var(--red); }
  
  .btn {
    display: inline-flex; align-items: center; padding: 10px 16px;
    font-size: 13px; font-weight: 600; border-radius: var(--radius);
    text-decoration: none; cursor: pointer;
  }
  .btn-danger { background: var(--red); color: #fff; }
  .btn-success { background: var(--green); color: #fff; padding: 5px 10px; font-size: 11.5px; }
  .btn-outline { background: transparent; border: 1px solid var(--gray-300); color: var(--gray-700); padding: 5px 10px; font-size: 11.5px; }

  @media(max-width:992px){
    .main { margin-left: 0; padding: 15px; width: 100%; }
    .sidebar { position: relative; width: 100%; height: auto; }
  }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🩸 LifeStream</div>
    <div class="menu">
        <a href="dashboard.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
        <a href="donors.php"><i class="fas fa-user"></i> <span>Donors</span></a>
        <a href="donations.php"><i class="fas fa-hand-holding-medical"></i> <span>Donations</span></a>
        <a href="inventory.php"><i class="fas fa-tint"></i> <span>Blood Inventory</span></a>
        <a href="requests.php"><i class="fas fa-notes-medical"></i> <span>Blood Requests</span></a>
        <a href="appointments.php" class="active"><i class="fas fa-calendar-check"></i> <span>Appointments</span></a>
        <a href="reports.php"><i class="fas fa-chart-pie"></i> <span>Reports</span></a>
        <a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a>
    </div>
</div>

<div class="main">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:25px;">
        <div>
            <h1 style="font-size:32px; font-weight:700; color:#222; margin-bottom:6px;">Donation Appointments</h1>
            <p style="color:#777; font-size:14.5px;">Track, approve, and manage scheduled blood donation appointments</p>
        </div>
     
    </div>

    <div style="background:#fff; padding:16px; border-radius:10px; box-shadow:var(--shadow); display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <input type="text" id="searchAppt" placeholder="Search appointments..." style="width:100%; max-width:400px; padding:11px 14px; border:1px solid #ddd; border-radius:6px; outline:none; font-size:14px;">
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Donor Details</th>
                    <th>Blood Type</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Safe Structural Evaluation Fallback
            $table_exists = mysqli_query($conn, "SHOW TABLES LIKE 'appointments'");
            $result = false;
            
            if($table_exists && mysqli_num_rows($table_exists) > 0) {
                // Determine whether the appointments table relies on internal user inputs or joins tables
                $columns_check = mysqli_query($conn, "SHOW COLUMNS FROM appointments LIKE 'donor_name'");
                
                if($columns_check && mysqli_num_rows($columns_check) > 0) {
                    $result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY id DESC");
                    // Fallback to appointment_id if primary key name differs
                    if(!$result) { $result = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_id DESC"); }
                } else {
                    // Check if your primary key column inside the donors table is labeled 'id' or 'donor_id'
                    $donor_pk_check = mysqli_query($conn, "SHOW COLUMNS FROM donors LIKE 'id'");
                    $pk_field = ($donor_pk_check && mysqli_num_rows($donor_pk_check) > 0) ? 'id' : 'donor_id';
                    
                    // Check if your name field is labeled 'name' or 'full_name'
                    $donor_name_check = mysqli_query($conn, "SHOW COLUMNS FROM donors LIKE 'name'");
                    $name_field = ($donor_name_check && mysqli_num_rows($donor_name_check) > 0) ? 'name' : 'full_name';

                    $query_string = "SELECT a.*, d.{$name_field} AS donor_name, d.blood_group 
                                     FROM appointments a 
                                     LEFT JOIN donors d ON a.donor_id = d.{$pk_field} 
                                     ORDER BY a.id DESC";
                    
                    $result = mysqli_query($conn, $query_string);
                    
                    // Last structural retry if appointment table sorting relies on appointment_id key
                    if(!$result) {
                        $query_string = "SELECT a.*, d.{$name_field} AS donor_name, d.blood_group 
                                         FROM appointments a 
                                         LEFT JOIN donors d ON a.donor_id = d.{$pk_field} 
                                         ORDER BY a.appointment_id DESC";
                        $result = mysqli_query($conn, $query_string);
                    }
                }
            }

            // Safe verification check: This prevents the fatal type crash from occurring if the syntax completely fails
            if($result && mysqli_num_rows($result) > 0) {
                $i = 1;
                while($row = mysqli_fetch_assoc($result)) {
                    $name = htmlspecialchars($row['donor_name'] ?? $row['full_name'] ?? $row['name'] ?? ('Donor ID: '.($row['donor_id'] ?? 'N/A')));
                    $bg = htmlspecialchars($row['blood_group'] ?? 'N/A');
                    $date = !empty($row['appointment_date']) ? date('M d, Y', strtotime($row['appointment_date'])) : 'N/A';
                    $time = htmlspecialchars($row['time_slot'] ?? $row['appointment_time'] ?? 'N/A');
                    $status = ucfirst(strtolower($row['status'] ?? 'Pending'));
            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><strong><?php echo $name; ?></strong></td>
                    <td><span style="color:var(--red); font-weight:700;"><?php echo $bg; ?></span></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $time; ?></td>
                    <td>
                        <?php
                        if($status == 'Approved' || $status == 'Confirmed') echo "<span class='pill approved'>Approved</span>";
                        elseif($status == 'Cancelled' || $status == 'Rejected') echo "<span class='pill cancelled'>Cancelled</span>";
                        else echo "<span class='pill pending'>Pending</span>";
                        ?>
                    </td>
                    <td style="text-align: center;">
    <a href="view_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline" style="padding: 5px 12px; font-size: 12px; text-decoration: none;">
        <i class="fas fa-eye"></i> View
    </a>
</td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:35px; color:var(--gray-500);">
                        <?php 
                        if(!$result) {
                            echo "<strong>Database Query Configuration Error:</strong> " . htmlspecialchars(mysqli_error($conn));
                        } else {
                            echo "No active donor appointments recorded in the database context.";
                        }
                        ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById("searchAppt").addEventListener("keyup", function() {
    var filter = this.value.toUpperCase();
    document.querySelectorAll("tbody tr").forEach(function(row) {
        // Prevent filtering the 'No active records' message out cleanly
        if(row.cells.length > 1) {
            row.style.display = row.innerText.toUpperCase().indexOf(filter) > -1 ? "" : "none";
        }
    });
});
</script>
</body>
</html>