<?php
require "../../config/database.php";


$id = $_GET["id"];
$sql = "DELETE FROM kelas WHERE id_kelas='$id'";
mysqli_query($db, $sql);


header("Location: ../pages/kelas.php");
exit;
