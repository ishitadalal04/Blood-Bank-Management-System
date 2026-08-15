<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LifeStream Blood Bank — Gateway</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
  :root { --red: #C0392B; --blue: #2980B9; --gray-100: #F3F4F6; }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--gray-100); display: flex; justify-content: center; align-items: center; min-height: 100vh; }
  .gateway-container { background: #ffffff; width: 100%; max-width: 480px; padding: 40px 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); text-align: center; }
  .logo-area { font-size: 34px; font-weight: 800; color: var(--red); margin-bottom: 5px; }
  p.subtitle { color: #6B7280; font-size: 14.5px; margin-bottom: 35px; }
  .choice-heading { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9CA3AF; margin-bottom: 15px; }
  .portal-options { display: flex; flex-direction: column; gap: 15px; }
  .portal-card { display: flex; align-items: center; gap: 20px; padding: 20px; border: 2px solid #E5E7EB; border-radius: 10px; text-decoration: none; text-align: left; transition: all 0.2s ease; }
  .portal-card.user-choice:hover { border-color: var(--blue); background: #F4F9FC; }
  .portal-card.user-choice i { color: var(--blue); }
  .portal-card.admin-choice:hover { border-color: var(--red); background: #FDF2F2; }
  .portal-card.admin-choice i { color: var(--red); }
  .portal-card i { font-size: 26px; width: 35px; text-align: center; }
  .portal-text h3 { font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 2px; }
  .portal-text p { font-size: 13px; color: #6B7280; }
</style>
</head>
<body>

<div class="gateway-container">
    <div class="logo-area"><i class="fas fa-tint"></i> LifeStream</div>
    <p class="subtitle">Blood Bank Management System</p>
    
    <div class="choice-heading">SELECT YOUR DESTINATION PORTAL</div>
    
    <div class="portal-options">
        <a href="user_register.php" class="portal-card user-choice">
            <i class="fas fa-user-plus"></i>
            <div class="portal-text">
                <h3>Donor & User Portal</h3>
                <p>Log in or sign up with your email address to book donations.</p>
            </div>
        </a>

        <a href="login.php" class="portal-card admin-choice">
            <i class="fas fa-user-shield"></i>
            <div class="portal-text">
                <h3>Administrative Login</h3>
                <p>Access database metrics, requests, and inventory controls.</p>
            </div>
        </a>
    </div>
</div>

</body>
</html>