<?php
	//error_reporting(0);
	session_start();
	include "library.php";
	$idn=$_GET['nis'];
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	include "fungsi_indotgl.php";
	
	$tgls = tgl_indo($tgl_sekarang);
	
?>
<html>
<head>
<title>Bukti Pembayaran</title>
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
	echo "KWITANSI ".$view_profil[1];?><br/>
	</center>
	<hr size=3 noshade>
</div>
<?php
		$show_nilai="SELECT * FROM stor 
									INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		$view_nilai=mysqli_fetch_array($hasil_nilai);
		//$bayar +=($view_nilai[bayar]);
		$thn="SELECT * from tahun_ajaran where id_tahun='$view_nilai[id_tahun]'";
		$hasil2=mysqli_query($koneksi, $thn);
		$datat=mysqli_fetch_array($hasil2);
		$tgl      = tgl_indo($view_nilai['tglupdate']);
		$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
		$hasil_user2 = mysqli_query($koneksi, $sql_user2);
		$pilih_user2=mysqli_fetch_array($hasil_user2);
		$klas="SELECT * from kelas_siswa where nis='$idn' order by nama_kelas desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
		$jj="SELECT * from kelas where id_kelas='$view_nilai[id_kelas]'";
		$hasiljj=mysqli_query($koneksi, $jj);
		$datajen=mysqli_fetch_array($hasiljj);
	?>
	<div style="margin:0 0 5 0">
	<table border="0" width="60%" align="left" >
	<tr>
		<td align="left" width="50px"><font face="Arial" size="2">NIS     </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_nilai[nis]";?></font></td>
		<td align="left" width="100px"><font face="Arial" size="2">Jenjang   </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $datajen[kelas]";?></font></td>
		
	</tr>
	<tr>
		<td align="left" ><font face="Arial" size="2">Nama    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_nilai[nama]";?></font></td>
		<td align="left" width="100px"><font face="Arial" size="2">Kelas Saat Ini  </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $datakls[nama_kelas]";?></font></td>
	</tr>
	</table>
	</div>
	<div style="float:right"><?php echo"Tgl Bayar : $hari_ini, $tgl";?>
	</div>
	<br/><br/>
<?php
	print("<table width=100% border=1 class=table-common>
		<tr>
		    <th >Jenis Pembayaran</th>
			<th >Keterangan</th>
			<th >Nominal</th>
				");
    	print("</tr>");
		
		$show_tahunbeda="SELECT * from stor INNER JOIN tahun_ajaran ON tahun_ajaran.id_tahun = stor.id_tahun where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' GROUP by stor.id_tahun";
		$hasil_tahunbeda=mysqli_query($koneksi, $show_tahunbeda);
		$totalspp = 0;
		while($view_tahunbeda=mysqli_fetch_array($hasil_tahunbeda)){
			unset($buah);
			$show_nilaibulan="SELECT * FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' and stor.id_tahun='$view_tahunbeda[id_tahun]'";
			$hasil_nilaibulan=mysqli_query($koneksi, $show_nilaibulan);
			while($view_nilaibulan=mysqli_fetch_array($hasil_nilaibulan)){
				$buah[] = $view_nilaibulan['bulan']; 
			}
			
			$show_nilai2="SELECT *,SUM(bln) as kelase,SUM(bayar) as total FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan 
						  where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' and stor.id_tahun='$view_tahunbeda[id_tahun]'";
			$hasil_nilai2=mysqli_query($koneksi, $show_nilai2);
			while($view_nilai=mysqli_fetch_array($hasil_nilai2)){
			print("<tr>
					<td align='center' valign='center'>SPP</td>
					<td align='center'>");
					
					for($i=0;$i<count($buah);$i++)
					{ 
						echo "".$buah[$i]." ";
					}
					
					echo" T.A. $view_tahunbeda[tahun_ajaran]</td>
					<td align='center'>Rp. ".number_format ($view_nilai['total'],2,",",".")."</b></td>
				";
				$totalspp = $totalspp + $view_nilai['total'];
			}
			print("</tr>");
			
		}
				
		$show_nilai2="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN tahun_ajaran ON tahun_ajaran.id_tahun=stor.id_tahun 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasil_nilai2=mysqli_query($koneksi, $show_nilai2);
		while($view_nilai=mysqli_fetch_array($hasil_nilai2)){
			$jenisba = "select * from jenis_bayar where id='$view_nilai[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisba);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jenist=$pilih_jenis['nama'];
			
			$keterangan = $view_nilai['keterangan'];
			
				$keterangan = $view_nilai['keterangan']." T.A. ".$view_nilai['tahun_ajaran'];
			
			print("<tr>
					<td align='center'>$jenist</td>
					<td align='center'>$keterangan</td>
					<td align='center'>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</b></td>
					");
			print("</tr>");
			$totalspp = $totalspp + $view_nilai['bayar'];
		}
		echo"<tr>
						<td colspan='2' align='right'>Total</td>
						<td align='center' valign='center'>Rp. ".number_format ($totalspp,2,",",".")."</b></td>
					 </tr>";
		print("</table>");		
?>   
<div style="float:right; margin-right:70px">
<br/><center> Petugas</center>
</div> 
</body>
</html>		
	