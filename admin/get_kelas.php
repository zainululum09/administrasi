<?php
include "connect.php";
$jenjang = $_POST['jenjang'];
$ta = $_POST['ta'];
// $jenjang = 'J04';
// $ta = 'TH2021';

$qSiswa = "SELECT `nama_kelas`,`siswa`.`id_kelas`,`siswa`.`kelas` FROM `kelas_siswa` INNER JOIN `siswa` ON `kelas_siswa`.`nama_kelas`=`siswa`.`kelas` WHERE `siswa`.`id_kelas`='".$jenjang."' GROUP BY `nama_kelas`";
// $qSiswa = "SELECT `nama_kelas`,`siswa`.`id_kelas`,`siswa`.`kelas` FROM `kelas_siswa` INNER JOIN `siswa` ON `kelas_siswa`.`nama_kelas`=`siswa`.`kelas` WHERE `kelas_siswa`.`tahun_ajar`='".$ta."' AND `siswa`.`id_kelas`='".$jenjang."' GROUP BY `nama_kelas`";
$resSiswa = mysqli_query($koneksi, $qSiswa);
$opt = '';
$opt .= "<option>-Pilih Kelas-</option><option value=''>Belum ada Kelas</option>";
while($row = mysqli_fetch_array($resSiswa)){
    $opt .= "<option value='".$row['nama_kelas']."'>".$row['nama_kelas']."</option>";
}
echo $opt;