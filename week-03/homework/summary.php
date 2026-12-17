<?php
session_start();

// Xử lý nút Start Over: Hủy session và quay lại trang đăng ký
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Bảo vệ trang: Phải hoàn thành cả 2 bước mới được xem Summary
if (!isset($_SESSION['registration']) || !isset($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$reg = $_SESSION['registration'];
$srv = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 40px; }
        .container { max-width: 550px; margin: auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .thank-you { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 25px; border: 1px solid #c3e6cb; }
        .thank-you h2 { margin: 0 0 5px 0; font-size: 22px; }
        h3 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 6px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 10px 8px; border-bottom: 1px solid #f0f0f0; }
        td.label { font-weight: bold; width: 40%; color: #555; }
        .btn-reset { display: block; width: 100%; text-align: center; padding: 12px; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 25px; box-sizing: border-box; }
        .btn-reset:hover { background-color: #c0392b; }
    </style>
</head>
<body>
<div class="container">
    <div class="thank-you">
        <h2>Thank you, <?= htmlspecialchars($reg['name']) ?>!</h2>
        <p style="margin:0;">Your registration and survey responses have been recorded.</p>
    </div>

    <h3>Registration Details</h3>
    <table>
        <tr>
            <td class="label">Full Name:</td>
            <td><?= htmlspecialchars($reg['name']) ?></td>
        </tr>
        <tr>
            <td class="label">Email:</td>
            <td><?= htmlspecialchars($reg['email']) ?></td>
        </tr>
        <tr>
            <td class="label">Age:</td>
            <td><?= htmlspecialchars((string)$reg['age']) ?></td>
        </tr>
        <tr>
            <td class="label">Gender:</td>
            <td><?= htmlspecialchars($reg['gender']) ?></td>
        </tr>
    </table>

    <h3>Survey Preferences</h3>
    <table>
        <tr>
            <td class="label">Favorite Language:</td>
            <td><?= htmlspecialchars($srv['language']) ?></td>
        </tr>
        <tr>
            <td class="label">Experience Level:</td>
            <td><?= htmlspecialchars($srv['experience']) ?></td>
        </tr>
        <tr>
            <td class="label">Interests:</td>
            <td><?= htmlspecialchars(implode(', ', $srv['interests'])) ?></td>
        </tr>
    </table>

    <a href="summary.php?action=reset" class="btn-reset">Start Over</a>
</div>
</body>
</html>