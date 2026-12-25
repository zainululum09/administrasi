<?php
	include "header.php";
	error_reporting(0);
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
	$nis=$_POST['nis'];
	$tahun=$_POST['tahun'];
	
	//$query="SELECT nis FROM siswa WHERE nis='$nis' or nama='$nama'";
	$q_sems="SELECT * FROM stor WHERE nis='$nis' and stor.jenis='SPP' and id_tahun='$tahun' GROUP by semester";
	$q=mysqli_query($koneksi, $q_sems);
	if(mysqli_num_rows($q)> 0)
	{	
		$tes1="SELECT * FROM siswa WHERE nis='$nis'";
		$sisw=mysqli_query($koneksi, $tes1);
		$datas=mysqli_fetch_array($sisw);
		
		$tes="SELECT * FROM tahun_ajaran WHERE id_tahun='$tahun'";
		$thn=mysqli_query($koneksi, $tes);
		$data2=mysqli_fetch_array($thn);
				print ("NIS : $nis | Nama : $datas[nama] | ");
				print ("Tahun Ajaran : $data2[tahun_ajaran]<br />");
		
		while($data=mysqli_fetch_array($q))
		{
			$q_jum="SELECT * FROM stor WHERE nis='$nis' and stor.jenis='SPP' and semester='$data[semester]' and id_tahun='$tahun'";
			$j=mysqli_query($koneksi, $q_jum);
			$jum_bayar = mysqli_num_rows($j);
			print("<a href=\"cetakspp.php?niss=$data[nis]_$data[semester]_$data[id_tahun]\" target='_blank'>$data[keterangan] (Sudah Bayar $jum_bayar bulan)</a>");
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