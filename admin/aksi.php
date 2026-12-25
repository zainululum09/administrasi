<?php
	include "header.php";
?>
<!--COntent -->
<style type="text/css">
<!--
.style1 {
	font-size: medium;
	font-weight: bold;
}
-->
</style>

<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
			
	<p><center>
	<table border="0" width="66%" id="table1" height="150" align="left" class="table-form">
	<tr>
		<td height="50" align="center"><div align="left" class="style1"><font face="Arial">Pilihan Semester</font></div></td>
	</tr>
	<tr>
		<td height="99" align="left" valign="top" ><p align="left">
		<?php
	include "connect.php";
	$kelas=$_POST['kelas'];
	$tahun=$_POST['tahun'];
	//$nama=$_POST['nama'];
	
	//$query="SELECT nis FROM siswa WHERE nis='$nis' or nama='$nama'";
	$query="SELECT * FROM stor where id_kelas='$kelas' and id_tahun='$tahun' GROUP by semester";
	
	$q=mysqli_query($koneksi, $query);
	if(mysqli_num_rows($q)> 0)
	{	
		$tes="SELECT * FROM tahun_ajaran WHERE id_tahun='$tahun'";
		$thn=mysqli_query($koneksi, $tes);
		$data2=mysqli_fetch_array($thn);
		
		$tes2="SELECT * FROM kelas WHERE id_kelas='$kelas'";
		$thn2=mysqli_query($koneksi, $tes2);
		$data22=mysqli_fetch_array($thn2);
				print ("Jenjang : $data22[kelas] | ");
				print ("Tahun Ajaran : $data2[tahun_ajaran]<br />");
		
		while($data=mysqli_fetch_array($q))
		{
			print("<a href=\"aksikelas.php?idkelas=$data[id_kelas]_$data[semester]_$data[id_tahun]\" target='_blank'>$data[keterangan]</a>");
			print("<br/>");	
		}	
	}
	else
	{
		print("Data Tidak Ditemukan!");
	}		
?>
	<br />
	<br />
	<a href="laporan.php">Kembali</a>
	</p>	
			
        </td>
	</tr>
</table>

	<p>&nbsp;</p></td>
	</center></p>
	
            
      </div>
		</div>
<?php
	include "menu.php";
?>