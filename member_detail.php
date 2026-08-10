<?php
// member_detail.php
if (file_exists('config.php')) {
    require_once 'config.php';
} else {
    die("Configuration file not found.");
}

if (isset($_GET['id'])) {
    $member_id = intval($_GET['id']);
    $member = get_team_member($member_id);
    
    if ($member) {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>' . htmlspecialchars($member['full_name']) . ' - Northern University</title>
            <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        </head>
        <body>
            <div class="container mt-5">
                <h1>' . htmlspecialchars($member['full_name']) . '</h1>
                <p><strong>Position:</strong> ' . htmlspecialchars($member['position']) . '</p>
                <p><strong>Department:</strong> ' . htmlspecialchars($member['department_name']) . '</p>
                <p><strong>Email:</strong> ' . htmlspecialchars($member['email']) . '</p>
                <a href="Team.php" class="btn btn-primary">Back to Team</a>
            </div>
        </body>
        </html>';
    } else {
        echo '<p>Member not found.</p>';
    }
} else {
    echo '<p>No member specified.</p>';
}
?>