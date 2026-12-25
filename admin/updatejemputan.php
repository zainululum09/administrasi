<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	$id=$_POST['id'];
	$nama=$_POST['nama'];
	$status=$_POST['status'];
	$edit_user="UPDATE mobil_jemputan SET pemilik='$nama', status='$status' WHERE id='$id'";
	mysqli_query($koneksi, $edit_user);
	header("Location:./jemputan.php");
?>