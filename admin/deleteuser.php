<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	$user=$_GET['usr'];
	
	$delete_user="DELETE FROM login WHERE user='$user'";
	mysqli_query($koneksi, $delete_user);
	header("Location:./user.php");
?>