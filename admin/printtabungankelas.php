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
	$kelas=$_GET['kelas'];
	$tahun=$_GET['tahun'];
	$bulan=$_GET['bulan'];
	$show_bulan="SELECT * FROM bulan where id_bulan='$bulan'";
	$hasil_bulan=mysqli_query($koneksi, $show_bulan);
	$view_bulan=mysqli_fetch_array($hasil_bulan);
	
	$tgls = tgl_indo($tgl_sekarang);
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
?>
<html>
<head>
<title>Pembayaran Lain</title>
<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
window.print();
//  End -->
</script>
<link href="./admin3.css" rel="stylesheet" type="text/css" title="Default" />
</head>
<body OnLoad="printPage();">
<?php
?>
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
	<center><h3>LAPORAN TABUNGAN</h3></center>
	</div>
	  <br/>
	  
	<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	//HEADER
	if($kelas == "ALL")
	{
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran] | Bulan : $view_bulan[bulan]<br/>";	
		
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' group by nama_kelas order by nama_kelas asc";
	}
	else
	{
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran] | Kelas : $kelas | Bulan : $view_bulan[bulan]<br/>";	
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' and nama_kelas='$kelas' group by nama_kelas order by nama_kelas asc";
	}
	//HEADER TABEL
	$hasil_grup=mysqli_query($koneksi, $show_grup);
	print("<table width=100% border=1 class=table-common>");
	
		print("<tr>
    		<th rowspan='2'>No.</th>
			<th rowspan='2'>NIS</th>
    		<th rowspan='2'>Nama Siswa</th>
			");
		$a=1;
		while($a <= 31){
			echo "<th colspan='2'>$a</th>";
			$a++;
		}
		echo "<th colspan='4'>total</th>";
		print("</tr>");
		
		print("<tr>");
		$i=1;
		while($i <= 31){
			echo "<td><center>N</center></td>
				  <td><center>S</center></td>";
			$i++;
		}
		echo "<td><center>D</center></td>
			  <td><center>K</center></td>
			  <td><center>SS</center></td>
			  <td><center>ST</center></td>";
		print("</tr>");
	
	
	// ISI SESUAI JENIS BAYAR
	
		$selisihallall = 0;
		$debitallall = 0;
		$kreditallall = 0;
		$saldoallall = 0;
		$totalalltgl1 = 0;
		$totalalltgl2 = 0;
		$totalalltgl3 = 0;
		$totalalltgl4 = 0;
		$totalalltgl5 = 0;
		$totalalltgl6 = 0;
		$totalalltgl7 = 0;
		$totalalltgl8 = 0;
		$totalalltgl9 = 0;
		$totalalltgl10 = 0;
		$totalalltgl11 = 0;
		$totalalltgl12 = 0;
		$totalalltgl13 = 0;
		$totalalltgl14 = 0;
		$totalalltgl15 = 0;
		$totalalltgl16 = 0;
		$totalalltgl17 = 0;
		$totalalltgl18 = 0;
		$totalalltgl19 = 0;
		$totalalltgl20 = 0;
		$totalalltgl21 = 0;
		$totalalltgl22 = 0;
		$totalalltgl23 = 0;
		$totalalltgl24 = 0;
		$totalalltgl25 = 0;
		$totalalltgl26 = 0;
		$totalalltgl27 = 0;
		$totalalltgl28 = 0;
		$totalalltgl29 = 0;
		$totalalltgl30 = 0;
		$totalalltgl31 = 0;
		while($view_grup=mysqli_fetch_array($hasil_grup)){
			
			if($kelas == "ALL")
			{
				print("<tr>");
					echo "<td colspan='2'><center><b>$view_grup[nama_kelas]</b></center></td><td></td>
					<td colspan='66'></td>";
				print("</tr>");
			}
			else
			{
			}
			
			$no = 1;
			$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$view_grup[nama_kelas]' and tahun_ajar='$tahun' order by nama asc";
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$debitall = 0;
			$kreditall = 0;
			$selisihall = 0;
			$saldoall = 0;
			$totaltgl1 = 0;
			$totaltgl2 = 0;
			$totaltgl3 = 0;
			$totaltgl4 = 0;
			$totaltgl5 = 0;
			$totaltgl6 = 0;
			$totaltgl7 = 0;
			$totaltgl8 = 0;
			$totaltgl9 = 0;
			$totaltgl10 = 0;
			$totaltgl11 = 0;
			$totaltgl12 = 0;
			$totaltgl13 = 0;
			$totaltgl14 = 0;
			$totaltgl15 = 0;
			$totaltgl16 = 0;
			$totaltgl17 = 0;
			$totaltgl18 = 0;
			$totaltgl19 = 0;
			$totaltgl20 = 0;
			$totaltgl21 = 0;
			$totaltgl22 = 0;
			$totaltgl23 = 0;
			$totaltgl24 = 0;
			$totaltgl25 = 0;
			$totaltgl26 = 0;
			$totaltgl27 = 0;
			$totaltgl28 = 0;
			$totaltgl29 = 0;
			$totaltgl30 = 0;
			$totaltgl31 = 0;

			while($view_siswa=mysqli_fetch_array($hasil_siswa)){
				
				print("<tr>
					<td><center>$no</center></td>
					<td><center>$view_siswa[nis]</a></center></td>
					<td>$view_siswa[nama]</td>
					");
				
				$n=1;
				$data0000001 = array();
				while($n <= 31){
					
					//$nom="SELECT * FROM tabungan where id_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and id_bulan='$bulan' and id_tahun='$tahun'";
					$nom="SELECT * FROM tabungan where id_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and id_bulan='$bulan' and id_tahun='$tahun' and tgl='$n'";
					$hasil_nom=mysqli_query($koneksi, $nom);
					$view_nom=mysqli_fetch_array($hasil_nom);
					
					$nominal=$view_nom['nominal']/1000;
					$saldo=$view_nom['saldo']/1000;
					if($view_nom['jenis_transaksi'] == "setor")
					{
						$nominalnew = $view_nom['nominal'];
						$nominalnewtam = $nominal;
					}
					else
					{
						$nominalnew = $view_nom['nominal'] * -1;
						$nominalnewtam = $nominal * -1;
					}
					echo "<td><center>$nominalnewtam</center></td>
						  <td><center>$saldo</center></td>";
					$n++;
					array_push($data0000001,$nominalnewtam);
				}
				

					$nomset="SELECT sum(nominal) as totset FROM tabungan where id_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and id_bulan='$bulan' and id_tahun='$tahun' and jenis_transaksi='setor'";
					$hasil_nomset=mysqli_query($koneksi, $nomset);
					$view_nomset=mysqli_fetch_array($hasil_nomset);
					
					$nomtar="SELECT sum(nominal) as tottar FROM tabungan where id_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and id_bulan='$bulan' and id_tahun='$tahun' and jenis_transaksi='tarik'";
					$hasil_nomtar=mysqli_query($koneksi, $nomtar);
					$view_nomtar=mysqli_fetch_array($hasil_nomtar);
				
				$selisih  = $view_nomset['totset'] - $view_nomtar['tottar'];
				$saldoterkini="SELECT * FROM saldo where nis='$view_siswa[nis]'";
				$hasil_saldoterkini=mysqli_query($koneksi, $saldoterkini);
				$view_saldoterkini=mysqli_fetch_array($hasil_saldoterkini);
				echo "<td><b>".number_format ($view_nomset['totset'],0,",",".")."</b></td>
					  <td><b>".number_format ($view_nomtar['tottar'],0,",",".")."</b></td>
					  <td><b>".number_format ($selisih,0,",",".")."</b></td>
					  <td><b>".number_format ($view_saldoterkini['saldo'],0,",",".")."</b></td>";
				print("</tr>");	
				$totaltgl1=$totaltgl1+$data0000001[0];
				$totaltgl2=$totaltgl2+$data0000001[1];
				$totaltgl3=$totaltgl3+$data0000001[2];
				$totaltgl4=$totaltgl4+$data0000001[3];
				$totaltgl5=$totaltgl5+$data0000001[4];
				$totaltgl6=$totaltgl6+$data0000001[5];
				$totaltgl7=$totaltgl7+$data0000001[6];
				$totaltgl8=$totaltgl8+$data0000001[7];
				$totaltgl9=$totaltgl9+$data0000001[8];
				$totaltgl10=$totaltgl10+$data0000001[9];
				$totaltgl11=$totaltgl11+$data0000001[10];
				$totaltgl12=$totaltgl12+$data0000001[11];
				$totaltgl13=$totaltgl13+$data0000001[12];
				$totaltgl14=$totaltgl14+$data0000001[13];
				$totaltgl15=$totaltgl15+$data0000001[14];
				$totaltgl16=$totaltgl16+$data0000001[15];
				$totaltgl17=$totaltgl17+$data0000001[16];
				$totaltgl18=$totaltgl18+$data0000001[17];
				$totaltgl19=$totaltgl19+$data0000001[18];
				$totaltgl20=$totaltgl20+$data0000001[19];
				$totaltgl21=$totaltgl21+$data0000001[20];
				$totaltgl22=$totaltgl22+$data0000001[21];
				$totaltgl23=$totaltgl23+$data0000001[22];
				$totaltgl24=$totaltgl24+$data0000001[23];
				$totaltgl25=$totaltgl25+$data0000001[24];
				$totaltgl26=$totaltgl26+$data0000001[25];
				$totaltgl27=$totaltgl27+$data0000001[26];
				$totaltgl28=$totaltgl28+$data0000001[27];
				$totaltgl29=$totaltgl29+$data0000001[28];
				$totaltgl30=$totaltgl30+$data0000001[29];
				$totaltgl31=$totaltgl31+$data0000001[30];
				$debitall    = $debitall + $view_nomset['totset'];	
				$kreditall   = $kreditall + $view_nomtar['tottar'];
				$selisihall  = $selisihall + $selisih;
				$saldoall    = $saldoall + $view_saldoterkini['saldo'];
				$no++;
			}
			
			print("<tr>");
				echo "<td colspan='3'>Total Tabungan Kelas</td>
				<td colspan='2'><center><b>".number_format ($totaltgl1,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl2,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl3,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl4,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl5,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl6,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl7,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl8,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl9,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl10,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl11,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl12,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl13,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl14,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl15,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl16,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl17,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl18,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl19,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl20,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl21,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl22,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl23,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl24,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl25,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl26,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl27,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl28,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl29,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl30,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totaltgl31,0,",",".")."</b></td>
				<td><b>".number_format ($debitall,0,",",".")."</b></td>
				<td><b>".number_format ($kreditall,0,",",".")."</b></td>
				<td><b>".number_format ($selisihall,0,",",".")."</b></td>
				<td><b>".number_format ($saldoall,0,",",".")."</b></td>";
			print("</tr>");
			$selisihallall  = $selisihallall + $selisihall;
			$debitallall  = $debitallall + $debitall;
			$kreditallall  = $kreditallall + $kreditall;
			$saldoallall  = $saldoallall + $saldoall;
			$totalalltgl1=$totalalltgl1+$totaltgl1;
			$totalalltgl2=$totalalltgl2+$totaltgl2;
			$totalalltgl3=$totalalltgl3+$totaltgl3;
			$totalalltgl4=$totalalltgl4+$totaltgl4;
			$totalalltgl5=$totalalltgl5+$totaltgl5;
			$totalalltgl6=$totalalltgl6+$totaltgl6;
			$totalalltgl7=$totalalltgl7+$totaltgl7;
			$totalalltgl8=$totalalltgl8+$totaltgl8;
			$totalalltgl9=$totalalltgl9+$totaltgl9;
			$totalalltgl10=$totalalltgl10+$totaltgl10;
			$totalalltgl11=$totalalltgl11+$totaltgl11;
			$totalalltgl12=$totalalltgl12+$totaltgl12;
			$totalalltgl13=$totalalltgl13+$totaltgl13;
			$totalalltgl14=$totalalltgl14+$totaltgl14;
			$totalalltgl15=$totalalltgl15+$totaltgl15;
			$totalalltgl16=$totalalltgl16+$totaltgl16;
			$totalalltgl17=$totalalltgl17+$totaltgl17;
			$totalalltgl18=$totalalltgl18+$totaltgl18;
			$totalalltgl19=$totalalltgl19+$totaltgl19;
			$totalalltgl20=$totalalltgl20+$totaltgl20;
			$totalalltgl21=$totalalltgl21+$totaltgl21;
			$totalalltgl22=$totalalltgl22+$totaltgl22;
			$totalalltgl23=$totalalltgl23+$totaltgl23;
			$totalalltgl24=$totalalltgl24+$totaltgl24;
			$totalalltgl25=$totalalltgl25+$totaltgl25;
			$totalalltgl26=$totalalltgl26+$totaltgl26;
			$totalalltgl27=$totalalltgl27+$totaltgl27;
			$totalalltgl28=$totalalltgl28+$totaltgl28;
			$totalalltgl29=$totalalltgl29+$totaltgl29;
			$totalalltgl30=$totalalltgl30+$totaltgl30;
			$totalalltgl31=$totalalltgl31+$totaltgl31;
		}
		if($kelas == "ALL")
		{
			print("<tr>");
				echo "<td colspan='3'>Total Tabungan Keseluruhan</td>
				<td colspan='2'><center><b>".number_format ($totalalltgl1,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl2,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl3,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl4,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl5,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl6,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl7,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl8,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl9,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl10,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl11,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl12,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl13,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl14,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl15,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl16,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl17,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl18,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl19,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl20,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl21,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl22,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl23,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl24,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl25,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl26,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl27,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl28,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl29,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl30,0,",",".")."</b></td>
				<td colspan='2'><center><b>".number_format ($totalalltgl31,0,",",".")."</b></td>
				<td><b>".number_format ($debitallall,0,",",".")."</b></td>
				<td><b>".number_format ($kreditallall,0,",",".")."</b></td>
				<td><b>".number_format ($selisihallall,0,",",".")."</b></td>
				<td><b>".number_format ($saldoallall,0,",",".")."</b></td>";
			print("</tr>");
		}
		else
		{
			
		}
	
 	print("</table>");
		//echo $totalall;
		
	?>
	<br/>
	Ket : <br/>
	<table style="font-size:11;">
		<tr>
			<td>D</td>
			<td>=</td>
			<td>Debit</td>
		</tr>
		<tr>
			<td>K</td>
			<td>=</td>
			<td>Kredit</td>
		</tr>
		<tr>
			<td>SS</td>
			<td>=</td>
			<td>Selisih</td>
		</tr>
		<tr>
			<td>ST</td>
			<td>=</td>
			<td>Saldo Terkini</td>
		</tr>
	</table>
	<br/><br/>	
	
<div style="float:right; margin-right:70px">
<br/><br/><center> Petugas</center>
</div> 
</body>
</html>	