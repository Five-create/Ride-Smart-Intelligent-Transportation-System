<?php
session_start();

if (!isset($_SESSION['is_admin'])) {
  header("Location: login.php");
  exit();
}

if (isset($_GET['index'])) {
  $index = (int) $_GET['index'];

  if (isset($_SESSION['passengers'][$index])) {
    $current = $_SESSION['passengers'][$index]['status'];
    $_SESSION['passengers'][$index]['status'] = ($current === 'active') ? 'inactive' : 'active';
  }
}


header("Location: passenger.php");
exit();
