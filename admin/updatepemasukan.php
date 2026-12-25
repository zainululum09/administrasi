<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include("connect.php");
	include("library.php");
	
	$id=$_POST['id'];
	$nominal=$_POST['nominal'];
	$tanggal=$_POST['tanggal'];
	$ket=$_POST['ket'];	
	
	mysqli_query($koneksi, $add_audit);
	$edit_nilai="UPDATE pemasukan SET bayar='$nominal', keterangan='$ket', tglupdate='$tanggal' WHERE id_masuk='$id'";
	
	mysqli_query($koneksi, $edit_nilai);
	
	header("Location:./pemasukan.php");
	
?>