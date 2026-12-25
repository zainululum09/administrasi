<?php
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$idn=$_GET['idn'];
	$show_keluar="SELECT * FROM pengeluaran WHERE id_keluar='$idn'";
	$hasil_keluar=mysqli_query($koneksi, $show_keluar);
	$view_keluar=mysqli_fetch_array($hasil_keluar);
	
	$show_s="SELECT * from jenis_keluar WHERE id='$view_keluar[jenis]'";
	$hasil_s=mysqli_query($koneksi, $show_s);
	$view_s=mysqli_fetch_array($hasil_s);
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Pengeluaran $view_s[nama], Nominal : Rp. ".number_format ($view_keluar['nominal'],2,",",".").", Ket : $view_keluar[keterangan]'')";	
	mysqli_query($koneksi, $add_audit);
	$delete_nilai="DELETE FROM pengeluaran WHERE id_keluar='$idn'";
	mysqli_query($koneksi, $delete_nilai);
	header('location:pengeluaran.php');
?>