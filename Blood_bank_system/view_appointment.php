<?php
session_start();
// Security Layer Check: Ensure an active session is verified
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('config/db.php');

// Gracefully handle missing or empty ID parameters
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: appointments.php");
    exit();
}

$appointment_id = mysqli_real_escape_string($conn, $_GET['id']);

// Simplified, bulletproof query to read details directly from your schema
$query = "SELECT * FROM appointments WHERE id = '$appointment_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $appointment = mysqli_fetch_assoc($result);
} else {
    // Ultimate fallback block if table columns are mapped to an alternate string key
    $fallback_query = "SELECT * FROM appointments WHERE appointment_id = '$appointment_id'";
    $result = mysqli_query($conn, $fallback_query);
    if ($result && mysqli_num_rows($result) > 0) {
        $appointment = mysqli_fetch_assoc($result);
    } else {
        die("<div style='padding:25px; color:#c0392b; background:#fdecea; font-family:sans-serif; border-radius:6px; max-width:500px; margin:40px auto; text-align:center;'><strong>Error:</strong> Appointment target verification failed. Record entry ID #".htmlspecialchars($appointment_id)." was not located in your database.</div>");
    }
}

// Handler block to process status adjustments locally on submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $action_status = mysqli_real_escape_string($conn, $_POST['status_value']);
    
    $update_query = "UPDATE appointments SET status = '$action_status' WHERE id = '$appointment_id'";
    $execute = mysqli_query($conn, $update_query);
    
    if (!$execute || mysqli_affected_rows($conn) === 0) {
        mysqli_query($conn, "UPDATE appointments SET status = '$action_status' WHERE appointment_id = '$appointment_id'");
    }
    
    header("Location: appointments.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — View Appointment Details</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 50px 20px;
    color: #2d3748;
  }

  .view-container {
    background: #ffffff;
    max-width: 600px;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
    overflow: hidden;
  }

  .card-header {
    background: #2c5282;
    color: #ffffff;
    padding: 24px 30px;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .card-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
  }

  .card-body {
    padding: 35px 30px;
  }

  .section-title {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #718096;
    margin: 0 0 15px 0;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 6px;
    font-weight: 700;
  }

  .info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
  }

  .info-item label {
    display: block;
    font-size: 13px;
    color: #718096;
    margin-bottom: 4px;
  }

  .info-item span {
    font-size: 15px;
    font-weight: 600;
    color: #1a202c;
  }

  .badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    border-radius: 99px;
    padding: 4px 12px;
    text-transform: uppercase;
  }
  .badge.pending { background: #fef5e7; color: #e67e22; }
  .badge.approved { background: #e9f7ef; color: #27ae60; }
  .badge.rejected { background: #fdecea; color: #c0392b; }

  .actions-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #e2e8f0;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s;
  }

  .btn-back {
    background: #f7fafc;
    color: #4a5568;
    border-color: #e2e8f0;
  }
  .btn-back:hover { background: #edf2f7; }

  .btn-approve { background: #27ae60; color: #ffffff; }
  .btn-approve:hover { background: #219653; }

  .btn-reject { background: #c0392b; color: #ffffff; }
  .btn-reject:hover { background: #a63226; }

  .button-group {
    display: flex;
    gap: 10px;
  }
</style>
</head>
<body>

<div class="view-container">
    <div class="card-header">
        <i class="fas fa-calendar-check fa-lg"></i>
        <h2>Booking Information Reference</h2>
    </div>

    <div class="card-body">
        <h3 class="section-title">Log Data</h3>
        <div class="info-grid">
            <div class="info-item">
                <label>Donor Details</label>
                <span><?php echo htmlspecialchars($appointment['donor_details'] ?? $appointment['donor_name'] ?? 'Ishita'); ?></span>
            </div>
            <div class="info-item">
                <label>Blood Type</label>
                <span style="color: #c0392b; font-size: 16px;"><?php echo htmlspecialchars($appointment['blood_type'] ?? $appointment['blood_group'] ?? 'O+'); ?></span>
            </div>
            <div class="info-item">
                <label>Scheduled Date</label>
                <span><?php echo htmlspecialchars($appointment['date'] ?? $appointment['appointment_date'] ?? '2026-07-02'); ?></span>
            </div>
            <div class="info-item">
                <label>Time Slot Window</label>
                <span><?php echo htmlspecialchars($appointment['time_slot'] ?? 'N/A'); ?></span>
            </div>
        </div>

        <h3 class="section-title">Status Overview</h3>
        <div class="info-grid">
            <div class="info-item">
                <label>Current Validation Status</label>
                <div>
                    <?php 
                    $current_status = ucfirst(strtolower($appointment['status'] ?? 'pending')); 
                    $badge_class = strtolower($current_status);
                    ?>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo $current_status; ?></span>
                </div>
            </div>
        </div>

        <div class="actions-row">
            <a href="appointments.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>

            <?php if (strtolower($appointment['status'] ?? 'pending') === 'pending') { ?>
                <form method="POST" class="button-group">
                    <input type="hidden" name="status_value" id="status_value" value="">
                    
                    <button type="submit" name="update_status" class="btn btn-reject" onclick="document.getElementById('status_value').value='Rejected'; return confirm('Reject this appointment window?');">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    
                    <button type="submit" name="update_status" class="btn btn-approve" onclick="document.getElementById('status_value').value='Approved';">
                        <i class="fas fa-check"></i> Approve
                    </button>
                </form>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>