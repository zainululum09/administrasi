<?php
	session_start();
	$user=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	$id=$_POST['id'];
	$nama=$_POST['nama'];
	$pangkat=$_POST['pangkat'];
	$niy=$_POST['niy'];
	$jabatan=$_POST['jabatan'];
	$golongan=$_POST['golongan'];
	$status=$_POST['status'];
	$gaji_pokok=$_POST['gaji_pokok'];
	$tunjangan_jabatan=$_POST['tunjangan_jabatan'];
	$tunjangan_masa_kerja=$_POST['tunjangan_masa_kerja'];
	$insentif_kehadiran=$_POST['insentif_kehadiran'];
	$lain_lain=$_POST['lain_lain'];
	$tunjangan_kesehatan=$_POST['tunjangan_kesehatan'];
	$potongan_kehadiran=$_POST['potongan_kehadiran'];
	$potongan_cicilan=$_POST['potongan_cicilan'];
	$potongan_asuransi=$_POST['potongan_asuransi'];

	$edit_user="UPDATE honor SET nama='$nama', pangkat='$pangkat', niy='$niy', 
	jabatan='$jabatan', golongan='$golongan', status='$status', gaji_pokok='$gaji_pokok', 
	tunjangan_jabatan='$tunjangan_jabatan', tunjangan_masa_kerja='$tunjangan_masa_kerja',
	insentif_kehadiran='$insentif_kehadiran', lain_lain='$lain_lain', tunjangan_kesehatan='$tunjangan_kesehatan', 
	potongan_kehadiran='$potongan_kehadiran', potongan_cicilan='$potongan_cicilan', potongan_asuransi='$potongan_asuransi' WHERE id='$id'";
		
	mysqli_query($koneksi, $edit_user);
	header("Location:./honor.php");
?>