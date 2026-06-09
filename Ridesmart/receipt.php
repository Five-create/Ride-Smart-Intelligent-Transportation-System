<?php 
session_start();
if (!isset($_SESSION['receipt_data'])) {
    echo "<p>No receipt data found. Please submit the form first.</p>";
    exit();
}
$receipt_data = $_SESSION['receipt_data'];
unset($_SESSION['receipt_data']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Renewal Receipt</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f3;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 40px;
        }
        .message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .receipt {
            background: #ffffff;
            padding: 25px;
            border: 1px solid #ccc;
            width: 600px;
            border-radius: 10px;
        }
        .receipt h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .receipt p {
            margin: 8px 0;
        }
        .buttons {
            margin-top: 25px;
            text-align: center;
        }
        .buttons button {
            padding: 10px 18px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .print-btn {
            background-color: #007bff;
            color: white;
        }
        .return-btn {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>

<div class="message">
    ✅ The company will review and approve your renewal as soon as possible.
</div>

<div class="receipt">
    <h3>Renewal Receipt</h3>
    <?php foreach ($receipt_data as $key => $value): ?>
        <p><strong><?= htmlspecialchars($key) ?>:</strong> <?= htmlspecialchars($value) ?></p>
    <?php endforeach; ?>

    <div class="buttons">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
        <button class="return-btn" onclick="window.location.href='drivers_list.php'">↩️ Return</button>
    </div>
</div>

<script>
    // Prevent going back to form via browser back button
    window.onload = function () {
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            location.replace("renewal_form.php"); // redirect to form or anywhere you want
        };
    };
</script>

</body>
</html>
