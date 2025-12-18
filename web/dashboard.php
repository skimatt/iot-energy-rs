<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="dark">

<!-- HEADER -->
<div class="topbar">
  <span class="title"> INFINITY AMOURA </span>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>

<!-- CONTENT -->
<div class="container">

  <div class="grid">
    <div class="card" id="v">Voltage</div>
    <div class="card" id="i">Current</div>
    <div class="card" id="p">Power</div>
    <div class="card" id="e">Energy</div>
    <div class="card" id="pf">PF</div>
  </div>

  <div class="chart-box">
    <canvas id="energyChart"></canvas>
  </div>

</div>

<script src="script.js"></script>
</body>
</html>
