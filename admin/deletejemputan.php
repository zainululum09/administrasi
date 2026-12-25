<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./jemputan.php");
	}
	include "connect.php";
	$id=$_GET['id'];
	$show_data="SELECT * FROM stor where jemputan='$id'";
	$hasil_data=mysqli_query($koneksi, $show_data);
	$cek=mysqli_num_rows($hasil_data);
	if($cek > 0)
	{
		echo "<script>alert('Maaf data masih memiliki relasi dengan pembayaran jemputan');window.location = 'jemputan.php'</script>";
	}
	else {
		$delete_user="DELETE FROM mobil_jemputan WHERE id='$id'";
		mysqli_query($koneksi, $delete_user);
		header("Location:./jemputan.php");
	}
	
?>