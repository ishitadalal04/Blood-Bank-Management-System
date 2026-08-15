<?php
session_start();
// Security gateway: Check if donor is properly validated in the active session context
if(!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
include('config/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream — Donor Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    box-sizing: border-box;
  }

  .dashboard-container {
    background: #ffffff;
    width: 100%;
    max-width: 900px; /* Slightly widened to gracefully balance 4 columns layout structure */
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
  }

  .welcome-section {
    margin-bottom: 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 20px;
  }

  .welcome-section h1 {
    color: #2c5282;
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 8px 0;
  }

  .welcome-section p {
    color: #4a5568;
    font-size: 15px;
    margin: 0;
  }

  .welcome-section strong {
    color: #1a202c;
  }

  /* Red/Crimson theme consistent log-out button utility */
  .logout-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #fdecea;
    color: #c0392b;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s ease-in-out;
    border: 1px solid transparent;
  }

  .logout-btn:hover {
    background-color: #fbcbc7;
    border-color: #f5b0aa;
  }

  .grid-layout {
    display: flex;
    flex-wrap: wrap; /* Allows cards to wrap into pairs on moderate screens natively */
    gap: 20px;
    margin-top: 25px;
  }

  /* Clear clickable area style wraps */
  .action-link {
    flex: 1;
    min-width: 180px; /* Prevents rows content from squeezing down path columns tight */
    text-decoration: none;
    color: inherit;
    display: block;
  }

  .card-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 30px 20px;
    text-align: center;
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    height: 100%;
    box-sizing: border-box;
  }

  .card-box:hover {
    border-color: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
  }

  .card-box i {
    font-size: 32px;
    color: #2c5282;
    margin-bottom: 15px;
    display: inline-block;
  }

  .card-box h3 {
    font-size: 17px;
    color: #2d3748;
    margin: 0 0 10px 0;
    font-weight: 600;
  }

  .card-box p {
    font-size: 13px;
    color: #718096;
    margin: 0;
    line-height: 1.5;
  }

  @media (max-width: 768px) {
    .action-link {
      flex: calc(50% - 10px); /* Adjusts columns dynamically to 2x2 grid setup layouts */
    }
  }

  @media (max-width: 600px) {
    .welcome-section {
      flex-direction: column;
      align-items: flex-start;
      gap: 15px;
    }
    .logout-btn {
      width: 100%;
      justify-content: center;
      box-sizing: border-box;
    }
    .grid-layout {
      flex-direction: column;
    }
    .action-link {
      width: 100%;
    }
    .dashboard-container {
      padding: 25px;
    }
  }
</style>
</head>
<body>

<div class="dashboard-container">
    
    <div class="welcome-section">
        <div>
            <h1>Welcome Back, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Donor'); ?>!</h1>
            <p>Logged in via profile: <strong><?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?></strong></p>
        </div>
        <a href="user_logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <div class="grid-layout">
    
        <a href="book_appointment.php" class="action-link">
            <div class="card-box">
                <i class="fas fa-calendar-plus"></i>
                <h3>Book Appointment</h3>
                <p>Schedule a continuous slot at our nearest mobile facility.</p>
            </div>
        </a>

        <a href="request_blood.php" class="action-link">
            <div class="card-box">
                <i class="fas fa-hand-holding-water"></i>
                <h3>Need Blood</h3>
                <p>Submit an emergency request for patient compatibility matching.</p>
            </div>
        </a>

        <a href="donation_logs.php" class="action-link">
            <div class="card-box">
                <i class="fas fa-history"></i>
                <h3>Donation Logs</h3>
                <p>Track your certificate issuance items and counts.</p>
            </div>
        </a>

        <a href="blood_request_logs.php" class="action-link">
            <div class="card-box">
                <i class="fas fa-file-medical-alt"></i>
                <h3>Request History</h3>
                <p>Check real-time approval status of your emergency blood requests.</p>
            </div>
        </a>

    </div>

</div>

</body>
</html>