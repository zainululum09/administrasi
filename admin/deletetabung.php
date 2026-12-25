<?php
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include("connect.php");
	include("library.php");
	$idn=$_GET['idn'];
	$nis=$_GET['nis'];
	$show_t="SELECT * FROM tabungan WHERE id_tabung='$idn'";
	$hasil_t=mysqli_query($koneksi, $show_t);
	$view_t=mysqli_fetch_array($hasil_t);
	
	$show_s="SELECT * FROM saldo WHERE nis='$nis'";
	$hasil_s=mysqli_query($koneksi, $show_s);
	$view_s=mysqli_fetch_array($hasil_s);
	$saldolama = $view_s["saldo"];
	
	if($view_t["jenis_transaksi"] == "setor")
	{
		$saldobaru = $saldolama - $view_t["nominal"];
	}
	else
	{
		$saldobaru = $saldolama + $view_t["nominal"];
	}
	$edit_saldo="UPDATE saldo SET saldo='$saldobaru' WHERE nis='$nis'";
	mysqli_query($koneksi, $edit_saldo);		
	$delete_nilai="DELETE FROM tabungan WHERE id_tabung='$idn'";
	mysqli_query($koneksi, $delete_nilai);
	//echo'<script>window.history.back()</script>';
	header('location:intabungan.php?nis='.$nis);
?>