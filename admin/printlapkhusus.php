<?php
	//error_reporting(0);
	session_start();
	include "library.php";
	//$idn=$_GET['nis'];
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	include "fungsi_indotgl.php";
	$jenjang=$_GET['jenjang'];
	$tahun=$_GET['tahun'];
	$bulan=$_GET['bulan'];
	if($bulan == '01'){$bul = 'Januari';}
	elseif($bulan == '02'){$bul = 'Februari';}
	elseif($bulan == '03'){$bul = 'Maret';}
	elseif($bulan == '04'){$bul = 'April';}
	elseif($bulan == '05'){$bul = 'Mei';}
	elseif($bulan == '06'){$bul = 'Juni';}
	elseif($bulan == '07'){$bul = 'Juli';}
	elseif($bulan == '08'){$bul = 'Agustus';}
	elseif($bulan == '09'){$bul = 'September';}
	elseif($bulan == '10'){$bul = 'Oktober';}
	elseif($bulan == '11'){$bul = 'November';}
	elseif($bulan == '12'){$bul = 'Desember';}
	
?>
<html>
<head>
<title>Laporan Pemasukan Bulanan</title>
<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
window.print();
//  End -->
</script>
<link href="./admin3.css" rel="stylesheet" type="text/css" title="Default" />
</head>
<body OnLoad="printPage();">
<div style="margin:-10 0 0 0">
	<center>
	<?php $show_profil="SELECT * FROM profil WHERE id=2";
	$hasil_profil=mysqli_query($koneksi, $show_profil);
	$view_profil=mysqli_fetch_row($hasil_profil);
	echo $view_profil[1];?><br/>
	<?php echo $view_profil[2];?><br/>
	<?php echo $view_profil[3];?>
	</center>
	<hr size=3 noshade>
	</div>
	<center><h3>LAPORAN PEMASUKAN BULANAN</h3></center>
	  <br/>
<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	
	//HEADER
	$cekjenjang="select * from kelas where id_kelas = '$jenjang'";	
	$hasilj=mysqli_query($koneksi, $cekjenjang);
	$dataj=mysqli_fetch_array($hasilj);
	echo "Jenjang : $dataj[kelas] | Tahun : $tahun | Bulan : $bul<br/>";	
	print("<table width=100% border=1 class=table-common>");
	
  		print("<tr>
    		<th >No.</th>
			<th >Tanggal</th>
			<th >SPP</th>
			
			");
			$show_jb="SELECT * FROM jenis_bayar order by nama asc";
			$hasil_jb=mysqli_query($koneksi, $show_jb);
			while($view_jb=mysqli_fetch_array($hasil_jb)){
				echo "<th >$view_jb[nama]</th>";
				$$view_jb['id'] =0;
			}
			echo "<th >total</th>";
		print("</tr>");
	
		$a=1;
		$no=1;
		$totalspp = 0;
		$totaltab = 0;
		$totalall = 0;
		
		while($a <= 31){
			if($a < 10)
			{
				$tgl = "0$a";
			}
			else
			{
				$tgl = $a;
			}
			$tanggal = $tahun."-".$bulan."-".$tgl;
			$cek="select * from stor where tglupdate = '$tanggal' and id_kelas='$jenjang'";	
			$hasil=mysqli_query($koneksi, $cek);
			$cekhasil=mysqli_num_rows($hasil);
			$cek2="select * from tabungan where tanggal = '$tanggal' and jenis_transaksi='setor' and id_jenjang='$jenjang'";	
			$hasil2=mysqli_query($koneksi, $cek2);
			$cekhasil2=mysqli_num_rows($hasil2);
			$cekk = $cekhasil + $cekhasil2;
			
			if($cekk > 0)
			{
				echo "<tr >
						<td ><center>$no</td>
						<td ><center>$a</td>";
				$totaltgl = 0;
					
					echo"<td align='right'>";
					//coba
					$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
					$hslthn=mysqli_query($koneksi, $thn);
					while($datathn=mysqli_fetch_array($hslthn))
					{
						$cek="select * from stor where tglupdate = '$tanggal' and jenis='SPP' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
						$hasil=mysqli_query($koneksi, $cek);
						$cekhasil=mysqli_num_rows($hasil);
						if($cekhasil > 0)
						{
							$byr="select *, sum(bayar) as total from stor where tglupdate = '$tanggal' and jenis='SPP' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hslbyr=mysqli_query($koneksi, $byr);
							$cek_ada=mysqli_num_rows($hslbyr);
							$databyr=mysqli_fetch_array($hslbyr);
							
								echo number_format ($databyr['total'],0,",",".")." | $datathn[id_tahun] <br>";
							
							$totaltgl = $totaltgl + $databyr['total'];
							$totalspp = $totalspp + $databyr['total'];
						}						
					}
					echo "</td>";
					/*
						$byr="select *, sum(nominal) as total from tabungan where tanggal = '$tanggal' and jenis_transaksi='setor' and id_jenjang='$jenjang'";	
						$hslbyr=mysqli_query($koneksi, $byr);
						$cek_ada=mysqli_num_rows($hslbyr);
						$databyr=mysqli_fetch_array($hslbyr);
						if($databyr['total'] > 0)
						{
							echo "<td><center>".number_format ($databyr['total'],0,",",".")."</td>";
						}
						else
						{
							echo "<td>$databyr[total]</td>";
						}
						$totaltgl = $totaltgl + $databyr['total'];
						$totaltab = $totaltab + $databyr['total'];*/
						
				$tes2="SELECT * from jenis_bayar order by nama asc";	
				$hsl2=mysqli_query($koneksi, $tes2);
				
				while($data2=mysqli_fetch_array($hsl2))
				{		

						echo"<td align='right'>";
						//coba
						$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
						$hslthn=mysqli_query($koneksi, $thn);
						while($datathn=mysqli_fetch_array($hslthn))
						{
							$cek="select * from stor where tglupdate = '$tanggal' and jenis='$data2[id]' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hasil=mysqli_query($koneksi, $cek);
							$cekhasil=mysqli_num_rows($hasil);
							if($cekhasil > 0)
							{
								$byr="select *, sum(bayar) as total from stor where tglupdate = '$tanggal' and jenis='$data2[id]' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
								$hslbyr=mysqli_query($koneksi, $byr);
								$cek_ada=mysqli_num_rows($hslbyr);
								$databyr=mysqli_fetch_array($hslbyr);
								echo number_format ($databyr['total'],0,",",".")." | $datathn[id_tahun] <br>";
								$totaltgl = $totaltgl + $databyr['total'];
								$$data2['id'] = $$data2['id'] + $databyr['total'];
							}						
						}
						echo "</td>";
				}
					echo "<td align='right'>";
					$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
					$hslthn=mysqli_query($koneksi, $thn);
					while($datathn=mysqli_fetch_array($hslthn))
					{
							$byr="select *, sum(bayar) as total from stor where tglupdate = '$tanggal' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hslbyr=mysqli_query($koneksi, $byr);
							$databyr=mysqli_fetch_array($hslbyr);
							$tab="select *, sum(nominal) as total from tabungan where tanggal = '$tanggal' and jenis_transaksi='setor' and id_jenjang='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hsltab=mysqli_query($koneksi, $tab);
							$datatab=mysqli_fetch_array($hsltab);
							
							$totaltgl2 = $databyr['total'] + $datatab['total'];	
							if($totaltgl2 > 0)
							{
								echo number_format ($totaltgl2,0,",",".")." | $datathn[id_tahun] <br>";
							}
					}
				echo "</td></tr>";
				$no++;
				$totalall = $totalall + $totaltgl;
			}
			
			$a++;
			
		}
		echo "<tr>
					<td colspan='2' rowspan='2'><center>TOTAL</td>";
		$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
		$hslthn=mysqli_query($koneksi, $thn);
		echo "<td align='right'>";
		while($datathn=mysqli_fetch_array($hslthn))
		{
			$cek="select * from stor where tglupdate LIKE '%$tahun-$bulan%' and jenis='SPP' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
			$hasil=mysqli_query($koneksi, $cek);
			$cekhasil=mysqli_num_rows($hasil);
			if($cekhasil > 0)
			{
				$byr="select *, sum(bayar) as total from stor where tglupdate LIKE '%$tahun-$bulan%' and jenis='SPP' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
				$hslbyr=mysqli_query($koneksi, $byr);
				//$cek_ada=mysqli_num_rows($hslbyr);
				$databyr=mysqli_fetch_array($hslbyr);
				
				echo number_format ($databyr['total'],0,",",".")." | $datathn[id_tahun] <br>";
					
			}						
		}
		echo "</td>";
		$tes2="SELECT * from jenis_bayar order by nama asc";	
				$hsl2=mysqli_query($koneksi, $tes2);
				
				while($data2=mysqli_fetch_array($hsl2))
				{		

						echo"<td align='right'>";
						//coba
						$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
						$hslthn=mysqli_query($koneksi, $thn);
						while($datathn=mysqli_fetch_array($hslthn))
						{
							$cek="select * from stor where tglupdate LIKE '%$tahun-$bulan%' and jenis='$data2[id]' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hasil=mysqli_query($koneksi, $cek);
							$cekhasil=mysqli_num_rows($hasil);
							if($cekhasil > 0)
							{
								$byr="select *, sum(bayar) as total from stor where tglupdate LIKE '%$tahun-$bulan%' and jenis='$data2[id]' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
								$hslbyr=mysqli_query($koneksi, $byr);
								$cek_ada=mysqli_num_rows($hslbyr);
								$databyr=mysqli_fetch_array($hslbyr);
								echo number_format ($databyr['total'],0,",",".")." | $datathn[id_tahun] <br>";
								
							}						
						}
						echo "</td>";
						
				}
		
				echo "<td align='right'>";
					$thn="SELECT * from tahun_ajaran order by id_tahun asc";	
					$hslthn=mysqli_query($koneksi, $thn);
					while($datathn=mysqli_fetch_array($hslthn))
					{
							$byr="select *, sum(bayar) as total from stor where tglupdate LIKE '%$tahun-$bulan%' and id_kelas='$jenjang' and id_tahun='$datathn[id_tahun]'";	
							$hslbyr=mysqli_query($koneksi, $byr);
							$databyr=mysqli_fetch_array($hslbyr);
							
							
							$totaltgl2 = $databyr['total'];	
							if($totaltgl2 > 0)
							{
								echo number_format ($totaltgl2,0,",",".")." | $datathn[id_tahun] <br>";
							}
					}
				echo "</td></tr>";
		echo "<tr>
					<td><center>".number_format ($totalspp,0,",",".")."</td>";
					
					$show_jb="SELECT * FROM jenis_bayar order by nama asc";
					$hasil_jb=mysqli_query($koneksi, $show_jb);
					while($view_jb=mysqli_fetch_array($hasil_jb)){
						echo "<td><center>".number_format ($$view_jb['id'],0,",",".")."</center></td>";
					}	
					
					echo"<td><center>".number_format ($totalall,0,",",".")."</td>
			  </tr>";		
 	print("</table>");
		
	?>
		
</body>
</html>	