<?php
	include "header.php";
	include "library.php";
	include "fungsi_indotgl.php";
	$kelas=$_GET['kelas'];
	$tahun=$_GET['tahun'];
	$sem=$_GET['sem'];
	
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>LAPORAN ABSENSI KELAS</h1>
	  <br/>
	  
	<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	echo "Kelas : $kelas | Semester : $sem | Tahun Ajaran : $view_tahun[tahun_ajaran]<br/>";
	print("<table width=100% border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Izin</th>
			<th >Alpa</th>
			<th >Sakit</th>
			<th >total</th>
			");
			
		print("</tr>");
		
		
		$no = 1;
 		$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$kelas' and tahun_ajar='$tahun' order by nama asc";
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$total = 0;
			$show_izin="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Izin'";
			$hasil_izin=mysqli_query($koneksi, $show_izin);
			$izin = mysqli_num_rows($hasil_izin);
			
			$show_alpa="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Alpa'";
			$hasil_alpa=mysqli_query($koneksi, $show_alpa);
			$alpa = mysqli_num_rows($hasil_alpa);
			
			$show_sakit="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Sakit'";
			$hasil_sakit=mysqli_query($koneksi, $show_sakit);
			$sakit = mysqli_num_rows($hasil_sakit);
			$total = $izin + $alpa + $sakit;
			print("<tr>
				<td><center>$no</center></td>
    			<td><center>$view_siswa[nis]</a></center></td>
    			<td>$view_siswa[nama]</td>
				<td><center>$izin</center></td>
				<td><center>$alpa</center></td>
				<td><center>$sakit</center></td>
				<td><center>$total</center></td>
				</tr>");
				
			$no++;
		}
		print("</table>");
		
	?>
		<a href="laporan-absensi.php"><input type="submit" value="Kembali" class="button" /></a>  
		<a href="printabsensikelas.php?kelas=<?=$kelas?>&sem=<?=$sem?>&tahun=<?=$tahun?>" target="_blank"><input type="submit" value="Cetak" class="button" /></a>  
    </div>
</div>

<?php
	include "menu.php";
	
	
?>