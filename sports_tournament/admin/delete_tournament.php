<?php
ob_start();
include "../db.php";
$id=$_GET["tournament_id"];
$sql=mysqli_query($con,"delete from tournaments where tournament_id='$id'");
header("location:tournament_list.php");
?>