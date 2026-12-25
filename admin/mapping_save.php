<?php
session_start();
include "connect.php";
include "fungsi_indotgl.php";
include "library.php";

$nis = $_POST['nis'];
$ta = $_POST['ta_new'];
$kelas = $_POST['kelas_new'];
$date = date("Y-m-d");

$all = count($nis);

for($i=0;$i<$all;$i++){
    $query = "INSERT INTO `kelas_siswa`(nis,tahun_ajar,nama_kelas,tgl_upload) VALUES ('".$nis[$i]."','".$ta."','".$kelas."','".$date."')";
    mysqli_query($koneksi, $query);
    
    $edit_kelas="UPDATE `siswa` SET `kelas`=('".$kelas."') WHERE `nis`='".$nis[$i]."'";
    mysqli_query($koneksi, $edit_kelas);
    
    $add_audit2="INSERT INTO audit(id_guru,waktu,tanggal,aktifitas) VALUES ('$_SESSION[idguru]','$jam_sekarang','$date','<b> [MAPPING] </b>- Input Kelas, NIS : $nis[$i], Kelas : $kelas')";	
    mysqli_query($koneksi, $add_audit2);
    
    // echo $query." $i<br/>";
}
header("Location: mapping.php");