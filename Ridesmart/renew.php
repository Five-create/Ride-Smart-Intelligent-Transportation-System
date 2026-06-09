<?php
session_start();

/* ===============================
   CACHE & SECURITY
   =============================== */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

/* ===============================
   DATABASE
   =============================== */
$conn = new mysqli("localhost", "root", "", "tricycles_db");
if ($conn->connect_error) {
    die("Connection failed");
}

function safe($k){
    return isset($_POST[$k]) ? htmlspecialchars(trim($_POST[$k]),ENT_QUOTES) : '';
}
function upload_file($field,$dir="uploads/"){
    if(!is_dir($dir)) mkdir($dir,0777,true);
    if(!empty($_FILES[$field]['name'])){
        $path=$dir.time()."_".basename($_FILES[$field]['name']);
        move_uploaded_file($_FILES[$field]['tmp_name'],$path);
        return $path;
    }
    return "";
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $voter_id=safe("voter_id");
    $renewal_date=date("Y-m-d");
    $renewal_status="Pending";

    $CTFRB_Training_Certificate=upload_file("CTFRB_Training_Certificate");
    $receipt_of_franchise_and_mayors_Permit=upload_file("receipt_of_franchise_and_mayors_Permit");
    $receipt_of_franchise_fee=upload_file("receipt_of_franchise_fee");
    $ORCR=upload_file("ORCR");
    $cedula=upload_file("cedula");
    $barangay_clearance=upload_file("barangay_clearance");
    $professional_license=upload_file("professional_license");
    $NON_professional_license=upload_file("NON_professional_license");
    $Dead_of_sale=upload_file("Dead_of_sale");

    $stmt=$conn->prepare("
        INSERT INTO drivers (
            voter_id,CTFRB_Training_Certificate,receipt_of_franchise_and_mayors_Permit,
            receipt_of_franchise_fee,ORCR,cedula,barangay_clearance,
            professional_license,NON_professional_license,Dead_of_sale,
            renewal_date,renewal_status
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "ssssssssssss",
        $voter_id,
        $CTFRB_Training_Certificate,
        $receipt_of_franchise_and_mayors_Permit,
        $receipt_of_franchise_fee,
        $ORCR,
        $cedula,
        $barangay_clearance,
        $professional_license,
        $NON_professional_license,
        $Dead_of_sale,
        $renewal_date,
        $renewal_status
    );

    if($stmt->execute()){
        header("Location: receipt.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver Renewal</title>

<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --royal-blue:#24368E;
    --vibrant-yellow:#FFF200;
    --bg:#F0F2F5;
    --slate:#6F7170;
}

*{box-sizing:border-box}
body{
    margin:0;
    font-family:Inter,sans-serif;
    background:var(--bg);
    display:flex;
}

/* ===== EXACT DASHBOARD SIDEBAR ===== */
.sidebar{
    width:280px;
    background:var(--royal-blue);
    color:white;
    height:100vh;
    position:fixed;
    display:flex;
    flex-direction:column;
}
.sidebar-header{
    padding:30px 25px;
    display:flex;
    gap:15px;
    border-bottom:1px solid rgba(255,255,255,.1);
}
.admin-avatar{
    width:45px;height:45px;
    background:var(--vibrant-yellow);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--royal-blue);
    font-weight:700;
}
.sidebar-menu{flex:1;padding:20px 0}
.menu-label{
    padding:10px 25px;
    font-size:11px;
    color:rgba(255,255,255,.4);
    font-weight:700;
}
.nav-item{
    padding:14px 25px;
    display:flex;
    gap:15px;
    align-items:center;
    color:rgba(255,255,255,.7);
    text-decoration:none;
}
.nav-item:hover,.nav-item.active{
    background:rgba(255,255,255,.1);
    color:var(--vibrant-yellow);
    font-weight:600;
}
.dropdown-menu{
    max-height:0;
    overflow:hidden;
    background:rgba(0,0,0,.2);
    transition:.3s;
}
.dropdown:hover .dropdown-menu{max-height:200px}
.dropdown-menu a{
    padding:12px 60px;
    display:block;
    color:rgba(255,255,255,.6);
    text-decoration:none;
}
.sidebar-footer{
    padding:20px;
    border-top:1px solid rgba(255,255,255,.1);
}

/* ===== MAIN ===== */
.main{
    margin-left:280px;
    padding:40px;
    width:100%;
}

h2{text-align:center;color:var(--royal-blue);margin-bottom:20px}

form{
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:14px;
    box-shadow:0 6px 16px rgba(0,0,0,.08);
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(400px,1fr));
    gap:20px;
}
.form-group{display:flex;flex-direction:column}
label{font-weight:600;margin-bottom:6px}
input{
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
}
button{
    grid-column:span 2;
    background:var(--royal-blue);
    color:white;
    padding:14px;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR (EXACT COPY FROM DASHBOARD) ===== -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="admin-avatar"><?= substr($_SESSION['admin_username'],0,1) ?></div>
        <div>
            <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong><br>
            <small>System Administrator</small>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-label">Main Menu</div>

        <a href="dashboard.php" class="nav-item">
            <span class="material-icons">dashboard</span>Dashboard
        </a>

        <div class="dropdown">
            <div class="nav-item active">
                <span class="material-icons">local_taxi</span>Drivers
                <span class="material-icons">expand_more</span>
            </div>
            <div class="dropdown-menu">
                <a href="drivers.php">Driver Registration</a>
                <a href="drivers_list.php">Manage Drivers</a>
            </div>
        </div>

        <div class="dropdown">
            <div class="nav-item">
                <span class="material-icons">people</span>Passengers
                <span class="material-icons">expand_more</span>
            </div>
            <div class="dropdown-menu">
                <a href="passenger_info.php">Passenger Info</a>
                <a href="tricycle.php">Passenger Complaints</a>
            </div>
        </div>

        <a href="passenger_booking.php" class="nav-item">
            <span class="material-icons">confirmation_number</span>Bookings
        </a>

        <a href="routes.php" class="nav-item">
            <span class="material-icons">map</span>Live Tracking
        </a>

        <div class="menu-label">Management</div>
        <a href="setting.php" class="nav-item">
            <span class="material-icons">settings</span>Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item" style="color:#ff6b6b">
            <span class="material-icons">logout</span>Logout
        </a>
    </div>
</aside>

<!-- ===== MAIN ===== -->
<main class="main">

<h2>Driver Renewal Form</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Voter ID</label>
<input type="text" name="voter_id" required>
</div>

<div class="form-group">
<label>CTFRB Training Certificate</label>
<input type="file" name="CTFRB_Training_Certificate" required>
</div>

<div class="form-group">
<label>Franchise & Mayor's Permit</label>
<input type="file" name="receipt_of_franchise_and_mayors_Permit" required>
</div>

<div class="form-group">
<label>Franchise Fee</label>
<input type="file" name="receipt_of_franchise_fee" required>
</div>

<div class="form-group">
<label>OR / CR</label>
<input type="file" name="ORCR" required>
</div>

<div class="form-group">
<label>Cedula</label>
<input type="file" name="cedula" required>
</div>

<div class="form-group">
<label>Barangay Clearance</label>
<input type="file" name="barangay_clearance" required>
</div>

<div class="form-group">
<label>Professional License</label>
<input type="file" name="professional_license">
</div>

<div class="form-group">
<label>Non-Professional License</label>
<input type="file" name="NON_professional_license">
</div>

<div class="form-group">
<label>Deed of Sale</label>
<input type="file" name="Dead_of_sale">
</div>

<button type="submit">Submit Renewal</button>
</form>

</main>
</body>
</html>
