<?php
$conn = mysqli_connect("localhost","root","","monitoring");
$q = mysqli_query($conn,
    "SELECT * FROM pzem ORDER BY id DESC LIMIT 1"
);

$data = mysqli_fetch_assoc($q);
echo json_encode($data);
?>
