<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$no=$_GET['id'];
	$show_siswa="SELECT * from absensi WHERE no='$no'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Absensi, NIS : $view_siswa[nis], Tanggal : $view_siswa[tanggal], Ket : $view_siswa[ket]')";	
	mysqli_query($koneksi, $add_audit);
	$delete_siswa="DELETE FROM absensi WHERE no='$no'";
	mysqli_query($koneksi, $delete_siswa);
	header("Location:./absensisiswa.php");
?>