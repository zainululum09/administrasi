<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$no=$_GET['id'];
	$show_siswa="SELECT * from kelas_siswa where no='$no'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Kelas, NIS : $view_siswa[nis], Kelas : $view_siswa[nama_kelas]')";	
	mysqli_query($koneksi, $add_audit);
	
	$delete_siswa="DELETE FROM kelas_siswa WHERE no='$no'";
	mysqli_query($koneksi, $delete_siswa);
	
	header("Location:./kelassiswa.php");
?>