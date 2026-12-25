<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	$id=$_GET['id'];
	
	$delete_user="DELETE FROM kelas WHERE id_kelas='$id'";
	mysqli_query($koneksi, $delete_user);
	header("Location:./jenjang.php");
?>