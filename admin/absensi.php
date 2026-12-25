<?php
	include "connect.php";
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	$show_siswa="SELECT * FROM siswa INNER JOIN kelas ON kelas.id_kelas = siswa.id_kelas  WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
?>
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	<h1> INFO ABSENSI SISWA</h1>
	<table border="0" class="table-form">
        <tr>
          <td>NIS</td>
          <td>: <?php print($view_siswa['nis']);?></td>
        </tr>
		<tr>
          <td>Jenjang</td>
          <td>: <?php print($view_siswa['kelas']);?></td>
        </tr>
		<tr>
          <td>Nama</td>
          <td>: <?php print($view_siswa['nama']);?></td>
        </tr>
		
      </table> 
	
		<?php
		print("<table width=700 border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >NIS</th>
			<th >Kelas</th>
			<th >Semester</th>
			<th >Tahun Ajaran</th>
			<th >Tanggal</th>
			<th >Alasan</th>
			<th >Keterangan</th>");
		print("</tr>");
		$p      = new Paging2;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
 		$show_nilai="SELECT * FROM absensi where nis='$nis' order by no desc LIMIT $posisi,$batas";
		
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$show_thn ="SELECT * FROM tahun_ajaran where id_tahun ='$view_nilai[id_tahun]'";
		    $hasil_thn=mysqli_query($koneksi, $show_thn);
		    $tahn=mysqli_fetch_array($hasil_thn);
			print("<tr>
				<td><center>$no</center></td>
				<td><center>$view_nilai[nis]</center></td>
				<td><center>$view_nilai[kelas]</center></td>
				<td><center>$view_nilai[semester]</center></td>
				<td align=center>$tahn[tahun_ajaran]</td>
				<td><center>$view_nilai[tanggal]</center></td>
				<td align=center><center>$view_nilai[ket]</center></td>
				<td align=center><center>$view_nilai[keterangan]</center></td>");
			print("</tr>");
			
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM absensi where nis='$nis'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>    
		</div>
	</div>
	<!--TEST GIT-->
<?php
	include "menu.php";
?>