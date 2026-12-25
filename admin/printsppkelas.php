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
	$tgls = tgl_indo($tgl_sekarang);
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
?>
<html>
<head>
<title>Pembayaran SPP Kelas</title>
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
	<center><h3>LAPORAN SPP KELAS</h3></center>
	<div style="float:right"><?php echo"Per Tanggal : $tgls";?>
	</div>
	  <br/>
	  
	<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	
	if($kelas == "ALL")
	{
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran]<br/>";	
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' group by nama_kelas order by nama_kelas asc";
	}
	else
	{
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran] | Kelas : $kelas<br/>";	
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' and nama_kelas='$kelas' group by nama_kelas order by nama_kelas asc";
	}
	$hasil_grup=mysqli_query($koneksi, $show_grup);
	print("<table width=100% border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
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
	$totalallall = 0;
	while($view_grup=mysqli_fetch_array($hasil_grup)){
		if($kelas == "ALL")
		{
			print("<tr>");
				echo "<td colspan='2'><center><b>$view_grup[nama_kelas]</b></center></td>
				<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>";
			print("</tr>");
		}
		else
		{
		}
		
		$no = 1;
		$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$view_grup[nama_kelas]' and tahun_ajar='$tahun' order by nama asc";
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		$totalall = 0;
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$total = 0;
			$show_bulan="SELECT * FROM bulan order by id_bulan asc";
			$hasil_bulan=mysqli_query($koneksi, $show_bulan);
			$data0000001 = array();
			while($view_bulan=mysqli_fetch_array($hasil_bulan)){
				$nominal="SELECT * FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='SPP' and id_bulan='$view_bulan[id_bulan]'";
				$hasil_nominal=mysqli_query($koneksi, $nominal);
				$view_nominal=mysqli_fetch_array($hasil_nominal);
				$total=$total+$view_nominal['bayar'];
				
				array_push($data0000001,$view_nominal['bayar']);
			}
			$totalall=$totalall+$total;
			print("<tr>
				<td><center>$no</center></td>
    			<td><center>$view_siswa[nis]</a></center></td>
    			<td>$view_siswa[nama]</td>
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
				<td>".number_format ($total,0,",",".")."</td>
				</tr>");
				
			$no++;
		}
		print("<tr>");
			echo "<td colspan='15'>Total SPP Kelas</td>
			<td><b>".number_format ($totalall,0,",",".")."</b></td>";
		print("</tr>");
		$totalallall=$totalallall+$totalall;
	}
	if($kelas == "ALL")
	{
		print("<tr>");
			echo "<td colspan='15'>Total SPP Keseluruhan</td>
			<td><b>".number_format ($totalallall,0,",",".")."</b></td>";
		print("</tr>");
	}
	else
	{
		
	}
	
 	print("</table>");
		//echo $totalall;
		
	?>
<div style="float:right; margin-right:70px">
<br/><br/><center> Petugas</center>
</div> 
</body>
</html>	