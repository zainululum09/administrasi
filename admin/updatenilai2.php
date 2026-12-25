<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include("connect.php");
	include("library.php");
	

	$id=$_POST['id'];
	$ket=$_POST['ket'];
	$ket_kelas=$_POST['ket_kelas'];
	$nominal=$_POST['nominal'];
	$nis=$_POST['nis'];
	
	$tanggal=$_POST['tanggal'];
	$show_tahunk="SELECT tahun_ajar FROM kelas_siswa where nis='$nis' and nama_kelas ='$_POST[ket_kelas]'";
	$hasil_tahunk=mysqli_query($koneksi, $show_tahunk);
	$tahunk=mysqli_fetch_array($hasil_tahunk);
	$tahun=$tahunk['tahun_ajar'];
	$show_kelas1="SELECT * FROM stor where id_bayar = '$id'";
	$hasil_kelas1=mysqli_query($koneksi, $show_kelas1);
	$kelas1=mysqli_fetch_array($hasil_kelas1);
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Edit Pembayaran $_POST[jeniss], NIS : $nis, ID : $id, Nominal Lama : Rp. ".number_format ($kelas1['bayar'],2,",",".").", Ket Lama : $kelas1[keterangan]')";	
	mysqli_query($koneksi, $add_audit);
	
	$edit_nilai="UPDATE stor SET bayar='$nominal', id_tahun='$tahun', keterangan='$ket', ket_kelas='$ket_kelas', tglupdate='$tanggal' WHERE id_bayar='$id'";
	
	
	mysqli_query($koneksi, $edit_nilai);
	
	header("Location:./bayar2.php?nis=$nis");
	
?>