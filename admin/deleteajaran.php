<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$idkelas=$_GET['idk'];
	$show_siswa="SELECT * from tahun_ajaran where id_tahun='$idkelas'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Tahun Ajaran, ID Tahun : $view_siswa[id_tahun]')";	
	mysqli_query($koneksi, $add_audit);
	
	$delete_kelas="DELETE FROM tahun_ajaran WHERE id_tahun='$idkelas'";
	mysqli_query($koneksi, $delete_kelas);
	header("Location:./tahun_ajaran.php");
?>