<?php
$host = "localhost";
$user = "root";  // default user XAMPP
$pass = "";      // default password XAMPP
$db   = "monitoring";

$conn = mysqli_connect($host, $user, $pass, $db);

$voltage = $_GET['voltage'];
$current = $_GET['current'];
$power   = $_GET['power'];
$energy  = $_GET['energy'];
$pf      = $_GET['pf'];

$sql = "INSERT INTO pzem (voltage, current, power, energy, pf)
        VALUES ('$voltage', '$current', '$power', '$energy', '$pf')";

if(mysqli_query($conn, $sql)){
    echo "OK";
} else {
    echo "ERR";
}
?>
