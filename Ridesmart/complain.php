<?php
session_start();

// Check admin login
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "tricycles_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the ID from the URL
$complaint_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$complaint_id) {
    die("Invalid Complaint ID.");
}

// Fetch the specific complaint
$stmt = $conn->prepare("SELECT * FROM passenger_complaints WHERE id = ?");
$stmt->bind_param("i", $complaint_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Complaint not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Complaint Details | Admin Panel</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #e9edf0;
            color: #111;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #555;
            font-weight: 600;
            margin-bottom: 20px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #000;
        }

        .complaint-card {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .header {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            color: #1f2d3d;
        }

        .date {
            font-size: 14px;
            color: #888;
            margin-top: 5px;
        }

        .detail-group {
            margin-bottom: 25px;
        }

        .label {
            font-size: 12px;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }

        .value {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
        }

        .complaint-text {
            background: #fbfcfd;
            border: 1px solid #f1f3f5;
            padding: 20px;
            border-radius: 12px;
            white-space: pre-wrap;
            font-size: 15px;
            color: #444;
            border-left: 4px solid #fffc00;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-resolved {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-rejected {
            background: #ffebee;
            color: #c62828;
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="tricycle.php" class="back-link">
            <span class="material-icons">arrow_back</span> Back to Complaints
        </a>

        <div class="complaint-card">
            <div class="header">
                <h1>Complaint Details</h1>
                <div class="date">Issued on <?= date('F d, Y \a\t h:i A', strtotime($data['date_issued'])); ?></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="detail-group">
                    <span class="label">Complainant</span>
                    <div class="value"><strong><?= htmlspecialchars($data['complainant']); ?></strong></div>
                </div>
                <div class="detail-group">
                    <span class="label">Against (Appellant)</span>
                    <div class="value"><?= htmlspecialchars($data['appellant']); ?></div>
                </div>
            </div>

            <div class="detail-group">
                <span class="label">Current Status</span>
                <div>
                    <span class="status-badge status-<?= strtolower($data['status']); ?>">
                        <?= htmlspecialchars($data['status']); ?>
                    </span>
                </div>
            </div>

            <div class="detail-group">
                <span class="label">Full Complaint Message</span>
                <div class="complaint-text"><?= nl2br(htmlspecialchars($data['complaint'])); ?></div>
            </div>
        </div>
    </div>

</body>

</html>
<?php $stmt->close();
$conn->close(); ?>