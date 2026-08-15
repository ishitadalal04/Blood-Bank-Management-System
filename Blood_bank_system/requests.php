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
<title>LifeStream — Blood Requests Management</title>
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
  
  /* ── Main Panel View Container ── */
  .main { 
    margin-left: var(--sidebar-w); 
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    padding: 25px; 
    width: calc(100% - var(--sidebar-w));
  }
  
  .page {
    width: 100%;
    margin: 0 auto;
  }
  
  /* ── Table Layout Structure ── */
  .table-wrap { 
    overflow-x: auto; 
    width: 100%; 
    background: var(--white);
    border-radius: 10px;
    box-shadow: var(--shadow);
  }
  table { 
    width: 100%; 
    border-collapse: collapse; 
    table-layout: auto; 
  }
  th { 
    background: var(--white);
    color: var(--gray-500);
    padding: 14px 12px; 
    font-size: 12.5px;
    text-align: left;
    border-bottom: 2px solid var(--gray-100);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .04em;
    white-space: nowrap;
  }
  td { 
    padding: 14px 12px; 
    border-bottom: 1px solid var(--gray-100);
    color: var(--gray-700);
    font-size: 13px;
    vertical-align: middle;
  }
  tr:hover td { background: #fafafa; }
  
  /* ── Priority Dots Indicators ── */
  .priority-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    font-size: 12.5px;
  }
  .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
  }
  .dot.critical { background: var(--red); box-shadow: 0 0 0 3px var(--red-pale); }
  .dot.normal   { background: var(--amber); box-shadow: 0 0 0 3px var(--amber-pale); }
  .dot.low      { background: var(--green); box-shadow: 0 0 0 3px var(--green-pale); }

  /* Status Pills Tags */
  .pill {
    display: inline-block; font-size: 11px; font-weight: 600;
    border-radius: 99px; padding: 3px 10px;
    text-transform: uppercase;
    white-space: nowrap;
  }
  .pill.approved { background: var(--green-pale); color: var(--green); }
  .pill.pending  { background: var(--amber-pale); color: var(--amber); }
  .pill.rejected { background: var(--red-pale);   color: var(--red); }
  
  /* ── Button Action Utilities ── */
  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    border: none; border-radius: var(--radius); padding: 10px 16px;
    font-size: 13px; font-weight: 600; cursor: pointer; transition: opacity .15s;
    text-decoration: none;
    white-space: nowrap;
  }
  .btn:hover { opacity: .85; }
  .btn-danger { background: var(--red); color: #fff; }
  .btn-success { background: var(--green); color: #fff; }
  .btn-outline { background: transparent; border: 1px solid var(--gray-300); color: var(--gray-700); }
  .btn-sm { padding: 5px 10px; font-size: 11.5px; border-radius: 4px; }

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
        <a href="requests.php" class="active"><i class="fas fa-notes-medical"></i> <span>Blood Requests</span></a>
        <a href="appointments.php"><i class="fas fa-calendar-check"></i> <span>Appointments</span></a>
        <a href="reports.php"><i class="fas fa-chart-pie"></i> <span>Reports</span></a>
        <a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a>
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
                <div style="color:#888; font-size:13px;">Administrator</div>
            </div>
        </div>
    </div>
</div>

<div class="main">
    <div class="page">
        
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:25px;">
            <div>
                <h1 style="font-size:32px; font-weight:700; color:#222; margin-bottom:6px;">Blood Requests</h1>
                <p style="color:#777; font-size:14.5px;">Monitor and fulfill urgent clinical requests from area medical centers</p>
            </div>
            <a href="add_request.php" class="btn btn-danger">+ Create Request</a>
        </div>

        <?php
        // Safe Structural Setup Loop to adapt column schemas automatically
        $result = mysqli_query($conn, "SELECT * FROM blood_requests ORDER BY id DESC");
        
        // Fallback condition if the database relies on request_id key tracking instead of id
        if(!$result) {
            $result = mysqli_query($conn, "SELECT * FROM blood_requests ORDER BY request_id DESC");
        }
        
        if(!$result) {
            die("<div style='background:#FDECEA; color:#C0392B; padding:15px; border-radius:6px;'><strong>Database Query Error:</strong> " . mysqli_error($conn) . "</div>");
        }
        $total_requests = mysqli_num_rows($result);
        ?>

        <div style="background:#fff; padding:16px; border-radius:10px; box-shadow:var(--shadow); display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; gap: 15px;">
            <div style="display:flex; align-items:center; flex-grow: 1; max-width: 500px;">
                <input
                    type="text"
                    id="searchRequest"
                    placeholder="Search by patient name, hospital, or blood type..."
                    style="width:100%; padding:11px 14px; border:1px solid #ddd; border-right:none; border-radius:6px 0 0 6px; outline:none; font-size:14px;">
                <button style="background:#C0392B; color:white; border:none; padding:11px 16px; border-radius:0 6px 6px 0; cursor:pointer; font-size:15px;">🔍</button>
            </div>
            <div style="font-size:15px; color:#555; white-space: nowrap;">
                Total Open Requests: <strong style="color:#222;"><?php echo $total_requests; ?></strong>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Blood Type</th>
                        <th>Units Req.</th>
                        <th>Hospital Source</th>
                        <th>Priority</th>
                        <th>Req. Date</th>
                        <th>Status</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if($total_requests > 0) {
                    $i = 1;
                    while($row = mysqli_fetch_assoc($result)) {
                        // Dynamic Fallbacks for table structural mapping
                        $record_id = $row['id'] ?? $row['request_id'] ?? $i;
                        $quantity  = $row['units_needed'] ?? $row['quantity'] ?? '0';
                        $hospital  = $row['hospital_details'] ?? $row['hospital'] ?? 'N/A';
                        
                        // Parse local priority parameters dynamically
                        $priority = ucfirst(strtolower($row['priority'] ?? 'Normal'));
                        $dot_class = 'normal';
                        if($priority == 'Critical' || $priority == 'High') { $dot_class = 'critical'; }
                        elseif($priority == 'Low') { $dot_class = 'low'; }

                        // Safely compile default date structures from raw table entries
                        $raw_date = $row['created_at'] ?? $row['request_date'] ?? '';
                        $req_date = !empty($raw_date) ? date('M d, Y', strtotime($raw_date)) : date('M d, Y');
                        
                        $status = ucfirst(strtolower($row['status'] ?? 'Pending'));
                ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['patient_name'] ?? 'N/A'); ?></strong></td>
                        <td><span style="font-weight:700; color:var(--red);"><?php echo htmlspecialchars($row['blood_group'] ?? 'N/A'); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($quantity); ?> Bags</strong></td>
                        <td><?php echo htmlspecialchars($hospital); ?></td>
                        <td>
                            <span class="priority-badge">
                                <span class="dot <?php echo $dot_class; ?>"></span>
                                <?php echo $priority; ?>
                            </span>
                        </td>
                        <td><?php echo $req_date; ?></td>
                        <td>
                        <?php
                        if($status == "Approved") {
                            echo "<span class='pill approved'>Approved</span>";
                        } elseif($status == "Rejected") {
                            echo "<span class='pill rejected'>Rejected</span>";
                        } else {
                            echo "<span class='pill pending'>Pending</span>";
                        }
                        ?>
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <?php if($status == 'Pending') { ?>
                                <a href="approve_request.php?id=<?php echo $record_id; ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="reject_request.php?id=<?php echo $record_id; ?>" onclick="return confirm('Reject this requirement request?');" class="btn btn-sm btn-outline">Reject</a>
                            <?php } else { ?>
                                <span style="font-size:12px; color:var(--gray-500); font-style:italic;">Completed</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:35px; color: var(--gray-500);">No pending or historical blood requests found in the record directory.</td>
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
document.getElementById("searchRequest").addEventListener("keyup", function() {
    var filter = this.value.toUpperCase();
    var tr = document.querySelectorAll("tbody tr");
    tr.forEach(function(row){
        if(row.cells.length > 1) {
            let txt = row.innerText.toUpperCase();
            row.style.display = txt.indexOf(filter) > -1 ? "" : "none";
        }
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