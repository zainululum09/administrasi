<?php
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include "connect.php";
	include "library.php";
	$nis=$_GET['nis'];

	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_row($hasil_siswa);
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	$query = "INSERT INTO backup_siswa(nis,nama,id_kelas,spp,tglupload,angkatan,nisn,ttl,kelamin,agama,status_kel,
							anak_ke,alamat_siswa,telepon_siswa,sekolah_asal,diterima_di_sekolah,di_kelas,pada_tanggal,
							nama_ayah,nama_ibu,alamat_ortu,telepon_ortu,pekerjaan_ayah,pekerjaan_ibu,nama_wali,alamat_wali,
							telepon_wali,pekerjaan_wali,kelas,foto,id_guru) VALUES ('$view_siswa[0]','$view_siswa[1]','$view_siswa[2]','$view_siswa[3]','$view_siswa[4]','$view_siswa[5]',
							'$view_siswa[6]','$view_siswa[7]','$view_siswa[8]','$view_siswa[9]','$view_siswa[10]','$view_siswa[11]','$view_siswa[12]','$view_siswa[13]'
							,'$view_siswa[14]','$view_siswa[15]','$view_siswa[16]','$view_siswa[17]','$view_siswa[18]','$view_siswa[19]','$view_siswa[20]','$view_siswa[21]'
							,'$view_siswa[22]','$view_siswa[23]','$view_siswa[24]','$view_siswa[25]','$view_siswa[26]','$view_siswa[27]','$view_siswa[28]','$view_siswa[29]','$pilih_user[id_guru]')";
			 mysqli_query($koneksi, $query);
	$delete_siswa="DELETE FROM siswa WHERE nis='$nis'";
	mysqli_query($koneksi, $delete_siswa);
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Siswa, NIS : $view_siswa[0]')";	
	mysqli_query($koneksi, $add_audit);
	header("Location:./siswa.php");
?>