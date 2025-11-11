<?php
ob_start();
include "../db.php";
$id=$_GET["player_id"];
$sql=mysqli_query($con,"delete from players where player_id='$id'");
header("location:players.php");
?>