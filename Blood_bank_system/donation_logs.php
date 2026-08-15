<?php
session_start();
// Security Check: Redirect to login if session does not exist
if(!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
include('config/db.php');

$donor_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Donation Logs</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root {
    --blue: #2c5282;
    --gray-100: #f4f6f9;
    --gray-700: #2d3748;
    --gray-500: #718096;
    --green: #27ae60;
    --green-pale: #e9f7ef;
    --amber: #e67e22;
    --amber-pale: #fef5e7;
    --red: #c0392b;
    --red-pale: #fdecea;
  }

  body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background-color: var(--gray-100);
    margin: 0;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    box-sizing: border-box;
  }

  .logs-container {
    background: #ffffff;
    width: 100%;
    max-width: 850px;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
  }

  .header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 15px;
  }

  .header-section h2 {
    color: var(--blue);
    margin: 0;
    font-size: 24px;
    font-weight: 700;
  }

  .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--gray-500);
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: color 0.2s;
  }

  .btn-back:hover {
    color: var(--blue);
  }

  .table-wrap {
    overflow-x: auto;
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
  }

  th {
    background-color: #f8fafc;
    color: var(--gray-500);
    padding: 14px 16px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    border-bottom: 2px solid #e2e8f0;
  }

  td {
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    color: var(--gray-700);
  }

  tr:last-child td {
    border-bottom: none;
  }

  .pill {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    border-radius: 99px;
    padding: 4px 12px;
    text-transform: uppercase;
  }
  .pill.approved { background: var(--green-pale); color: var(--green); }
  .pill.pending  { background: var(--amber-pale); color: var(--amber); }
  .pill.cancelled { background: var(--red-pale);   color: var(--red); }

  .no-records {
    text-align: center;
    padding: 40px;
    color: var(--gray-500);
    font-size: 15px;
  }
  .no-records i {
    font-size: 40px;
    color: #cbd5e0;
    margin-bottom: 15px;
    display: block;
  }
</style>
</head>
<body>

<div class="logs-container">
    <div class="header-section">
        <h2><i class="fas fa-history"></i> Your Donation Logs</h2>
        <a href="user_home.php" class="btn-back"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Appointment Date</th>
                    <th>Time Window</th>
                    <th>Status Context</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Check database architecture structure dynamically
            $col_check = mysqli_query($conn, "SHOW COLUMNS FROM appointments LIKE 'appointment_date'");
            $date_column = ($col_check && mysqli_num_rows($col_check) > 0) ? 'appointment_date' : 'date';

            // Select slots matching strictly the currently signed in user
            $query = "SELECT * FROM appointments WHERE donor_id = '$donor_id' ORDER BY id DESC";
            $result = mysqli_query($conn, $query);

            if (!$result) {
                // Try alternative fallback sorting key primary names if 'id' fails
                $query = "SELECT * FROM appointments WHERE donor_id = '$donor_id' ORDER BY appointment_id DESC";
                $result = mysqli_query($conn, $query);
            }

            if ($result && mysqli_num_rows($result) > 0) {
                $counter = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $raw_date = $row[$date_column] ?? '';
                    $formatted_date = !empty($raw_date) ? date('F d, Y', strtotime($raw_date)) : 'N/A';
                    $time_window = htmlspecialchars($row['time_slot'] ?? $row['appointment_time'] ?? 'N/A');
                    $status = ucfirst(strtolower($row['status'] ?? 'Pending'));
            ?>
                <tr>
                    <td><strong>#<?php echo $counter++; ?></strong></td>
                    <td><?php echo $formatted_date; ?></td>
                    <td><?php echo $time_window; ?></td>
                    <td>
                        <?php
                        if ($status == 'Approved' || $status == 'Confirmed') {
                            echo "<span class='pill approved'>Approved</span>";
                        } elseif ($status == 'Cancelled' || $status == 'Rejected') {
                            echo "<span class='pill cancelled'>Cancelled</span>";
                        } else {
                            echo "<span class='pill pending'>Pending</span>";
                        }
                        ?>
                    </td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="4" class="no-records">
                        <i class="fas fa-folder-open"></i>
                        No dynamic appointment history or donation logs found for your account.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>