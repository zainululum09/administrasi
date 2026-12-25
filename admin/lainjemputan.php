<?php
	include "header.php";
	include "library.php";
	include "fungsi_indotgl.php";
	$mobil=$_GET['mobil'];
	$tahun=$_GET['tahun'];
	$jenis=$_GET['jenis'];
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>LAPORAN PEMBAYARAN LAIN</h1>
	  <br/>
	  
	<?php  
	$show_mobil="SELECT * FROM mobil_jemputan where id='$mobil'";
	$hasil_mobil=mysqli_query($koneksi, $show_mobil);
	$view_mobil=mysqli_fetch_array($hasil_mobil);
	
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	$show_jenis="SELECT * FROM jenis_bayar where id='$jenis'";
	$hasil_jenis=mysqli_query($koneksi, $show_jenis);
	$view_jenis=mysqli_fetch_array($hasil_jenis);
	//HEADER
	if($mobil == "ALL")
	{
		if($jenis != "ALL")
		{
			echo "$view_jenis[nama] | ";
		}
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran]<br/>";	
		
		$show_grup="SELECT * FROM stor INNER JOIN mobil_jemputan ON mobil_jemputan.id=stor.jemputan where jenis = '$jenis' and id_tahun='$tahun' group by pemilik order by pemilik asc";
	}
	else
	{
		if($jenis != "ALL")
		{
			echo "$view_jenis[nama] | ";
		}
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran] | Mobil : $view_mobil[pemilik]<br/>";	
		//$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' and nama_kelas='$kelas' group by nama_kelas order by nama_kelas asc";
		$show_grup="SELECT * FROM stor INNER JOIN mobil_jemputan ON mobil_jemputan.id=stor.jemputan where jenis = '$jenis' and id_tahun='$tahun' and jemputan='$mobil' group by pemilik order by pemilik asc";
	}
	//HEADER TABEL
	$hasil_grup=mysqli_query($koneksi, $show_grup);
	print("<table width=100% border=1 class=table-common>");
	if($jenis == "JM")
	{
		print("<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Kelas</th>
			<th >jul</th>
			<th >agt</th>
			<th >sep</th>
			<th >okt</th>
			<th >nov</th>
			<th >des</th>
			<th >jan</th>
			<th >feb</th>
			<th >mar</th>
			<th >apr</th>
			<th >mei</th>
			<th >jun</th>
			<th >total</th>
			");
		print("</tr>");
	}
	// ISI SESUAI JENIS BAYAR
	if($jenis == "JM")
	{
		$totalallall = 0;
		$totalalljuli = 0;
		$totalallagustus = 0;
		$totalallseptember = 0;
		$totalalloktober = 0;
		$totalallnovember = 0;
		$totalalldesember = 0;
		$totalalljanuari = 0;
		$totalallfebruari = 0;
		$totalallmaret = 0;
		$totalallapril = 0;
		$totalallmei = 0;
		$totalalljuni = 0;
		while($view_grup=mysqli_fetch_array($hasil_grup)){
			if($mobil == "ALL")
			{
				print("<tr>");
					echo "<td colspan='2'><center><b>$view_grup[pemilik]</b></center></td>
					<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>";
				print("</tr>");
			}
			else
			{
			}
			
			$no = 1;
			//$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$view_grup[nama_kelas]' and tahun_ajar='$tahun' order by nama asc";
			
			$show_siswa="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis INNER JOIN mobil_jemputan ON mobil_jemputan.id=stor.jemputan where jenis = '$jenis' and id_tahun='$tahun' and jemputan='$view_grup[id]' group by nama order by nama asc";
			
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$totalall = 0;
			$totaljuli = 0;
			$totalagustus = 0;
			$totalseptember = 0;
			$totaloktober = 0;
			$totalnovember = 0;
			$totaldesember = 0;
			$totaljanuari = 0;
			$totalfebruari = 0;
			$totalmaret = 0;
			$totalapril = 0;
			$totalmei = 0;
			$totaljuni = 0;
			while($view_siswa=mysqli_fetch_array($hasil_siswa)){
				$total = 0;
				$show_bulan="SELECT * FROM bulan order by id_bulan asc";
				$hasil_bulan=mysqli_query($koneksi, $show_bulan);
				$data0000001 = array();
				while($view_bulan=mysqli_fetch_array($hasil_bulan)){
					$nominal="SELECT * FROM stor where jemputan = '$view_siswa[jemputan]' and nis='$view_siswa[nis]' and jenis='JM' and id_bulan='$view_bulan[id_bulan]'";
					$hasil_nominal=mysqli_query($koneksi, $nominal);
					$view_nominal=mysqli_fetch_array($hasil_nominal);
					$total=$total+$view_nominal['bayar'];
					
					array_push($data0000001,$view_nominal['bayar']);
				}
				$totalall=$totalall+$total;
				$totaljuli=$totaljuli+$data0000001[0];
				$totalagustus=$totalagustus+$data0000001[1];
				$totalseptember=$totalseptember+$data0000001[2];
				$totaloktober=$totaloktober+$data0000001[3];
				$totalnovember=$totalnovember+$data0000001[4];
				$totaldesember=$totaldesember+$data0000001[5];
				$totaljanuari=$totaljanuari+$data0000001[6];
				$totalfebruari=$totalfebruari+$data0000001[7];
				$totalmaret=$totalmaret+$data0000001[8];
				$totalapril=$totalapril+$data0000001[9];
				$totalmei=$totalmei+$data0000001[10];
				$totaljuni=$totaljuni+$data0000001[11];
				print("<tr>
					<td><center>$no</center></td>
					<td><center>$view_siswa[nis]</a></center></td>
					<td>$view_siswa[nama]</td>
					<td><center>$view_siswa[ket_kelas]</center></td>
					<td><center>".number_format ($data0000001[0],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[1],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[2],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[3],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[4],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[5],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[6],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[7],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[8],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[9],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[10],0,",",".")."</center></td>
					<td><center>".number_format ($data0000001[11],0,",",".")."</center></td>
					<td align='right'>".number_format ($total,0,",",".")."</td>
					</tr>");
					
				$no++;
			}
			print("<tr>");
				echo "<td colspan='4'>Total Jemputan Per Mobil</td>
				<td><center><b>".number_format ($totaljuli,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalagustus,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalseptember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totaloktober,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalnovember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totaldesember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totaljanuari,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalfebruari,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalmaret,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalapril,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalmei,0,",",".")."</b></td>
				<td><center><b>".number_format ($totaljuni,0,",",".")."</b></td>
				<td align='right'><b>".number_format ($totalall,0,",",".")."</b></td>";
			print("</tr>");
			$totalallall=$totalallall+$totalall;
			$totalalljuli=$totalalljuli+$totaljuli;
			$totalallagustus=$totalallagustus+$totalagustus;
			$totalallseptember=$totalallseptember+$totalseptember;
			$totalalloktober=$totalalloktober+$totaloktober;
			$totalallnovember=$totalallnovember+$totalnovember;
			$totalalldesember=$totalalldesember+$totaldesember;
			$totalalljanuari=$totalalljanuari+$totaljanuari;
			$totalallfebruari=$totalallfebruari+$totalfebruari;
			$totalallmaret=$totalallmaret+$totalmaret;
			$totalallapril=$totalallapril+$totalapril;
			$totalallmei=$totalallmei+$totalmei;
			$totalalljuni=$totalalljuni+$totaljuni;
		}	
		if($mobil == "ALL")
		{
			print("<tr>");
				echo "<td colspan='4'>Total Jemputan Keseluruhan</td>
				<td><center><b>".number_format ($totalalljuli,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallagustus,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallseptember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalalloktober,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallnovember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalalldesember,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalalljanuari,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallfebruari,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallmaret,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallapril,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalallmei,0,",",".")."</b></td>
				<td><center><b>".number_format ($totalalljuni,0,",",".")."</b></td>
				<td align='right'><b>".number_format ($totalallall,0,",",".")."</b></td>";
			print("</tr>");
		}
		else
		{
			
		}
	}
	
 	print("</table>");
		//echo $totalall;
		
	?>  
		<a href="laporan-lain.php"><input type="submit" value="Kembali" class="button" /></a>  
		<a href="printjemputankelas.php?mobil=<?=$mobil?>&tahun=<?=$tahun?>&jenis=<?=$jenis?>" target="_blank"><input type="submit" value="Cetak" class="button" /></a>  
    </div>
</div>

<?php
	include "menu.php";
?>