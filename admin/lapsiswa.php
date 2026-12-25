<?php
	include "header.php";
	include "library.php";
	include "fungsi_indotgl.php";
	$angkatan=$_GET['angkatan'];
	$jenjang=$_GET['jenjang'];
	$data1=$_GET['data1'];
	$data2=$_GET['data2'];
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>LAPORAN SISWA</h1>
	  <br/>
	  
	<?php  
		if($jenjang=="ALL")
		{
			$jj= "ALL";
		}
		else{
			$show_tahun="SELECT * FROM kelas where id_kelas='$jenjang'";
			$hasil_tahun=mysqli_query($koneksi, $show_tahun);
			$view_tahun=mysqli_fetch_array($hasil_tahun);
			$jj = $view_tahun['kelas'];
		}
		
		echo "Jenjang : $jj | Angkatan : $angkatan<br/>";
		print("<table width=100% border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Jenjang</th>
			<th >Angkatan</th>
			<th >Kelas</th>
			<th >$data1</th>
			<th >$data2</th>
			");			
		print("</tr>");
		
		
		if($angkatan=="ALL" && $jenjang=="ALL")
		{
			$show_siswa="SELECT * FROM siswa order by tglupload desc";
		}
 		elseif($angkatan=="ALL" && $jenjang!="ALL")
		{
			$show_siswa="SELECT * FROM siswa where id_kelas ='$jenjang' order by tglupload desc";
		}
		elseif($angkatan!="ALL" && $jenjang=="ALL")
		{
			$show_siswa="SELECT * FROM siswa where angkatan ='$angkatan' order by tglupload desc";
		}
		elseif($angkatan!="ALL" && $jenjang!="ALL")
		{
			$show_siswa="SELECT * FROM siswa where id_kelas ='$jenjang' and angkatan ='$angkatan' order by tglupload desc";
		}
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		$no = 1;
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$tgl = tgl_indo($view_siswa['tglupload']);
			$show_kelas1="SELECT * FROM kelas where id_kelas = '$view_siswa[id_kelas]'";
		    $hasil_kelas1=mysqli_query($koneksi, $show_kelas1);
		    $kelas1=mysqli_fetch_row($hasil_kelas1);
			
			$show_kls="SELECT * FROM kelas_siswa where nis = '$view_siswa[nis]' order by no desc";
		    $hasil_kls=mysqli_query($koneksi, $show_kls);
		    $kls=mysqli_num_rows($hasil_kls);
			$kelassiswa=mysqli_fetch_array($hasil_kls);
			
			if($kls > 0)
			{
				$kelassis =  $kelassiswa['nama_kelas'];
			}
			else
			{
				$kelassis = '-';
			}
			
			print("<tr>
				<td><center>$no</center></td>
    			<td><center>$view_siswa[nis]</a></center></td>
    			<td>$view_siswa[nama]</td>
				<td><center>$kelas1[1]</center></td>
				<td><center>$view_siswa[angkatan]</center></td>
				<td><center>$kelassis</center></td>
				<td><center>$view_siswa[$data1]</center></td>
				<td><center>$view_siswa[$data2]</center></td>
				");
			$no++;
		}
		print("</table>");
		
	?>
		<a href="laporan-siswa.php"><input type="submit" value="Kembali" class="button" /></a>  
		<a href="printlapsiswa.php?angkatan=<?=$angkatan?>&jenjang=<?=$jenjang?>&data1=<?=$data1?>&data2=<?=$data2?>" target="_blank"><input type="submit" value="Cetak" class="button" /></a>  
    </div>
</div>

<?php
	include "menu.php";
	
	
?>