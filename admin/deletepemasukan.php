<?php
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$idn=$_GET['idn'];
	$show_masuk="SELECT * FROM pemasukan WHERE id_masuk='$idn'";
	$hasil_masuk=mysqli_query($koneksi, $show_masuk);
	$view_masuk=mysqli_fetch_array($hasil_masuk);
	
	$show_s="SELECT * from jenis_masuk WHERE id='$view_masuk[jenis]'";
	$hasil_s=mysqli_query($koneksi, $show_s);
	$view_s=mysqli_fetch_array($hasil_s);
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Pemasukan $view_s[nama], Nominal : Rp. ".number_format ($view_masuk['nominal'],2,",",".").", Ket : $view_masuk[keterangan]'')";	
	mysqli_query($koneksi, $add_audit);
	$delete_nilai="DELETE FROM pemasukan WHERE id_masuk='$idn'";
	mysqli_query($koneksi, $delete_nilai);
	header('location:pemasukan.php');
?>