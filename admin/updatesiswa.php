<?php
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php");
	}
	include("connect.php");
	include "library.php";
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	
		$nis=$_POST['nis'];
		$text2=$_POST['nama'];
		$nama = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $text2);
		$kelas=$_POST['kelas'];
		$spp=$_POST['spp'];
		$angkatan=$_POST['angkatan'];
		$nisn=$_POST['nisn'];
		$ttl=$_POST['ttl'];
		$kelamin=$_POST['kelamin'];
		$agama=$_POST['agama'];
		$status_kel=$_POST['status_kel'];
		$anak_ke=$_POST['anak_ke'];
		$alamat_siswa=$_POST['alamat_siswa'];
		$telepon_siswa=$_POST['telepon_siswa'];
		$sekolah_asal=$_POST['sekolah_asal'];
		$diterima_di_sekolah=$_POST['diterima_di_sekolah'];
		$di_kelas=$_POST['di_kelas'];
		$pada_tanggal=$_POST['pada_tanggal'];
		$nama_ayah=$_POST['nama_ayah'];
		$nama_ibu=$_POST['nama_ibu'];
		$alamat_ortu=$_POST['alamat_ortu'];
		$telepon_ortu=$_POST['telepon_ortu'];
		$pekerjaan_ayah=$_POST['pekerjaan_ayah'];
		$pekerjaan_ibu=$_POST['pekerjaan_ibu'];
		$nama_wali=$_POST['nama_wali'];
		$alamat_wali=$_POST['alamat_wali'];
		$telepon_wali=$_POST['telepon_wali'];
		$pekerjaan_wali=$_POST['pekerjaan_wali'];
		
		//@unlink('foto_pembeli/'.$r['foto']);
		
		function Uploadfoto($fupload_name){
				//direktori gambar
				  $vdir_upload = "../foto_siswa/";
				  $vfile_upload = $vdir_upload . $fupload_name;
				  //Simpan gambar dalam ukuran sebenarnya
				  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
				}
		$lokasi_file = $_FILES['fupload']['tmp_name'];
				$nama_file   = $_FILES['fupload']['name'];
				$acak           = rand(000000,999999);
				$nama_file_unik = $acak.$nama_file; 
				
				Uploadfoto($nama_file_unik);
				  if (!empty($lokasi_file))
				  {
					Uploadfoto($nama_file_unik);
					$edit_siswa="UPDATE siswa SET nama='$nama', id_kelas='$kelas', spp='$spp', angkatan='$angkatan', 
								 nisn='$nisn', ttl='$ttl', kelamin='$kelamin', agama='$agama', status_kel='$status_kel', 
								 anak_ke='$anak_ke', alamat_siswa='$alamat_siswa', telepon_siswa='$telepon_siswa',
								 sekolah_asal='$sekolah_asal', diterima_di_sekolah='$diterima_di_sekolah', di_kelas='$di_kelas',
								 pada_tanggal='$pada_tanggal', nama_ayah='$nama_ayah', nama_ibu='$nama_ibu',
								 alamat_ortu='$alamat_ortu', telepon_ortu='$telepon_ortu', pekerjaan_ayah='$pekerjaan_ayah',
								 pekerjaan_ibu='$pekerjaan_ibu', nama_wali='$nama_wali', alamat_wali='$alamat_wali',
								 telepon_wali='$telepon_wali', pekerjaan_wali='$pekerjaan_wali', foto='$nama_file_unik' WHERE nis='$nis'";
					mysqli_query($koneksi, $edit_siswa);
				  }
				  else
				  {    
					$edit_siswa="UPDATE siswa SET nama='$nama', id_kelas='$kelas', spp='$spp', angkatan='$angkatan', 
								 nisn='$nisn', ttl='$ttl', kelamin='$kelamin', agama='$agama', status_kel='$status_kel', 
								 anak_ke='$anak_ke', alamat_siswa='$alamat_siswa', telepon_siswa='$telepon_siswa',
								 sekolah_asal='$sekolah_asal', diterima_di_sekolah='$diterima_di_sekolah', di_kelas='$di_kelas',
								 pada_tanggal='$pada_tanggal', nama_ayah='$nama_ayah', nama_ibu='$nama_ibu',
								 alamat_ortu='$alamat_ortu', telepon_ortu='$telepon_ortu', pekerjaan_ayah='$pekerjaan_ayah',
								 pekerjaan_ibu='$pekerjaan_ibu', nama_wali='$nama_wali', alamat_wali='$alamat_wali',
								 telepon_wali='$telepon_wali', pekerjaan_wali='$pekerjaan_wali' WHERE nis='$nis'";
					mysqli_query($koneksi, $edit_siswa);
				  }
	
	
	$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Edit Siswa, NIS : $nis')";	
	mysqli_query($koneksi, $add_audit);
	if($pilih_user['status'] == "bendahara")
	{
		header("Location:./datasiswa.php");
	}
	elseif($pilih_user['status'] == "admin")
	{
		header("Location:./siswa.php");
	}	
		
	
?>