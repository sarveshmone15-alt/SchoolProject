<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Shantadurga HSSC</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 20px; background-color: #f8f9fa; color: #333; }
        .header { background: #0078d4; color: white; padding: 15px 25px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header h1 { margin: 0; font-size: 24px; }
        .content { margin-top: 25px; background: white; padding: 25px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .logout-btn { color: white; text-decoration: none; background: #d83b01; padding: 8px 16px; border-radius: 4px; font-weight: bold; font-size: 14px; }
        .logout-btn:hover { background: #b83201; }
        ul { padding-left: 20px; line-height: 2; font-size: 16px; }
        .badge { background: #e1dfdd; padding: 2px 8px; border-radius: 4px; font-size: 13px; font-weight: bold; color: #323130; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Shantadurga HSSC School - Admin Portal</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    
    <div class="content">
        <h2>Welcome Admin! 👋</h2>
        <p>This is your demo school software hosted on Azure App Service. Running seamlessly directly via browser without RDP.</p>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h3>📋 Temporary Student Roster (Total: 4)</h3>
        <ul>
            <li>1. Rahul Naik — <span class="badge">12th Science</span></li>
            <li>2. Priya Fernandes — <span class="badge">11th Arts</span></li>
            <li>3. Amit Gaonkar — <span class="badge">12th Commerce</span></li>
            <li>4. Sayali Sawant — <span class="badge">11th Science</span></li>
        </ul>
    </div>
</body>
</html>
