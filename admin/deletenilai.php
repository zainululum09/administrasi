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
	$show_stor="SELECT * FROM stor WHERE id_bayar='$idn'";
	$hasil_stor=mysqli_query($koneksi, $show_stor);
	$view_stor=mysqli_fetch_row($hasil_stor);
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	$add="INSERT INTO backup_stor (id_bayar,bayar,bln,semester,id_bulan,nis,id_kelas,tglupdate,id_tahun,keterangan,no,jenis,id_guru,ket_kelas,id_peg) VALUES 
	('$view_stor[0]','$view_stor[1]','$view_stor[2]','$view_stor[3]','$view_stor[4]','$view_stor[5]','$view_stor[6]','$view_stor[7]','$view_stor[8]','$view_stor[9]','$view_stor[10]','$view_stor[11]','$view_stor[12]','$view_stor[13]','$pilih_user[id_guru]')";
	mysqli_query($koneksi, $add);
	$show_siswa="SELECT * from bulan WHERE id_bulan='$view_stor[4]'";
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$view_siswa=mysqli_fetch_array($hasil_siswa);
			$show_s="SELECT * from tahun_ajaran WHERE id_tahun='$view_stor[8]'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Hapus Pembayaran SPP, NIS : $view_stor[5], ID : $idn, Ket : $view_stor[13], $view_siswa[bulan], $view_s[tahun_ajaran]')";	
	mysqli_query($koneksi, $add_audit);
	$delete_nilai="DELETE FROM stor WHERE id_bayar='$idn'";
	mysqli_query($koneksi, $delete_nilai);
	//echo'<script>window.history.back()</script>';
	header('location:nilai.php?nis='.$nis);
?>