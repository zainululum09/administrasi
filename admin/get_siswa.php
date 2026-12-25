<?php
include "connect.php";

// $ta = 'TH2021';
// $kelas = '8 A';
$ta = $_POST['ta'];
$kelas = $_POST['kelas'];
$query = "SELECT `kelas_siswa`.`nis`,`kelas_siswa`.`nama_kelas`,`siswa`.`nama` FROM `kelas_siswa` INNER JOIN `siswa` ON `kelas_siswa`.`nis`=`siswa`.`nis` WHERE `tahun_ajar`='$ta' AND `nama_kelas`='$kelas' AND `nama_kelas`!='LULUS' ORDER BY `siswa`.`nama` ASC";
$result = mysqli_query($koneksi, $query);
$kls = '';
$i=1;
while($row = mysqli_fetch_assoc($result)){
    $kls .= "<tr>
                <td class='py-1'> <input type='checkbox' value='".$row['nis']."' name='nis[]' id='nis'> </td>
                <td class='py-1'>".$i++."</td>
                <td class='py-1'>".$row['nis']."</td>
                <td class='py-1'>".$row['nama']."</td>
                <td class='py-1'>".$row['nama_kelas']."</td>
              </tr>";
}
echo $kls;