<?php
	//error_reporting(0);
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	include "fungsi_indotgl.php";
	include "library.php";
	$tgl = tgl_indo($tgl_sekarang);
	$sql_user1 = "select * from login where user='$username'";
	$hasil_user1 = mysqli_query($koneksi, $sql_user1);
	$pilih_user1 = mysqli_fetch_array($hasil_user1);
	$m = tgl_indo($_POST['tgl_mulai']);
	$s = tgl_indo($_POST['tgl_akhir']);
?>
<html>
<head>
<title>Laporan Periode</title>
<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
function printPage() {
	window.print();
}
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
	<center><h3>LAPORAN KESELURUHAN PER PERIODE</h3></center><br/>
	<div style="float:left"><b>Pemasukan
	</div>
	<div style="float:right"><?php 
	$day1 = date('D', strtotime($_POST['tgl_mulai']));
	$day2 = date('D', strtotime($_POST['tgl_akhir']));
	$dayList = array(
		'Sun' => 'Minggu',
		'Mon' => 'Senin',
		'Tue' => 'Selasa',
		'Wed' => 'Rabu',
		'Thu' => 'Kamis',
		'Fri' => 'Jumat',
		'Sat' => 'Sabtu'
	);
	echo "<b>$dayList[$day1], $m - $dayList[$day2], $s";?>
	</div>
	  <br/>
	<?php
		
		print("<table width=100% border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >JENJANG</th>
			<th >JENIS BAYAR</th>
			<th >TAHUN AJARAN</th>
			<th >KETERANGAN</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");
	
	$no=1;	
	
	$carijenjang="SELECT * from kelas";
	$hslcarijenjang=mysqli_query($koneksi, $carijenjang);
	//$jmlcarijenjang=mysqli_num_rows($hslcarijenjang);
	$jumtot=0;
	while($datahslcarijenjang=mysqli_fetch_array($hslcarijenjang))
	{
		echo "<tr><td colspan='8'><center><b>$datahslcarijenjang[kelas]</b></td></tr>";
		$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis
			inner join kelas on kelas.id_kelas=stor.id_kelas where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and stor.id_kelas='$datahslcarijenjang[id_kelas]' 
			and stor.jenis='SPP' order by id_tahun asc";
			$hsl=mysqli_query($koneksi, $tes);
			$jml=mysqli_num_rows($hsl);
			if($jml > 0)
			{
				echo "<tr><td colspan='8'>SPP</td></tr>";
				$jmspp=0;
				$no=1;
				while($data=mysqli_fetch_array($hsl))
				{
					$sql_user = "select * from login where id_guru='$data[id_guru]'";
					$hasil_user = mysqli_query($koneksi, $sql_user);
					$pilih_user=mysqli_fetch_array($hasil_user);
					$jenisb = "select * from jenis_bayar where id='$data[jenis]'";
					$hasil_jenis = mysqli_query($koneksi, $jenisb);
					$pilih_jenis=mysqli_fetch_array($hasil_jenis);
					$jenist=$pilih_jenis['nama'];
					$keterangan = $data['keterangan'];
					if($jenist=="")
					{
						$jenist="SPP";
					}
					if($jenist=="SPP")
					{
						$namabulan = "select * from bulan where id_bulan='$data[id_bulan]'";
						$hasil_namabulan = mysqli_query($koneksi, $namabulan);
						$view_namabulan=mysqli_fetch_array($hasil_namabulan);
						$keterangan = $data['keterangan']."(".$view_namabulan['bulan'].")";
					}
					
					$namatahun = "select * from tahun_ajaran where id_tahun='$data[id_tahun]'";
					$hasil_namatahun = mysqli_query($koneksi, $namatahun);
					$view_namatahun=mysqli_fetch_array($hasil_namatahun);
					$ss = tgl_indo($data['tglupdate']);
					$namabaru = substr($data['nama'],0,15);
					$petugas  = substr($pilih_user['nama_guru'],0,10);
						print("<tr>
							<td align='center'>$no</td>
							<td align='center'>$data[nis]</td>
							<td align='left'>$namabaru</td>
							<td align='center'>$data[kelas]</td>
							<td align='center'>$jenist</td>
							<td align='center'>$view_namatahun[tahun_ajaran]</td>
							<td align='center'>$keterangan</td>
							<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
							
							");
					print("</tr>");
					$jumtot+=$data['bayar'];
					$jmspp+=$data['bayar'];
					$no++;
				}	
				print("<tr>
				<td align='right' colspan='7'><b>Total SPP $datahslcarijenjang[kelas]</b></td>
				<td align='center'><b>Rp. ".number_format ($jmspp,2,",",".")."</b></td></tr>");
			}
		$tesjenis="SELECT * from jenis_bayar";
		$hsljenis=mysqli_query($koneksi, $tesjenis);
		//$jml=mysqli_num_rows($hsl);
		
		while($datajenis=mysqli_fetch_array($hsljenis))
		{
			$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis
			inner join kelas on kelas.id_kelas=stor.id_kelas where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and stor.id_kelas='$datahslcarijenjang[id_kelas]' 
			and stor.jenis='$datajenis[id]' order by bayar asc";
			$hsl=mysqli_query($koneksi, $tes);
			$jml=mysqli_num_rows($hsl);
			if($jml > 0)
			{
				$jmlain=0;
				$no=1;
				echo "<tr><td colspan='8'>$datajenis[nama]</td></tr>";
				while($data=mysqli_fetch_array($hsl))
				{
					$sql_user = "select * from login where id_guru='$data[id_guru]'";
					$hasil_user = mysqli_query($koneksi, $sql_user);
					$pilih_user=mysqli_fetch_array($hasil_user);
					$jenisb = "select * from jenis_bayar where id='$data[jenis]'";
					$hasil_jenis = mysqli_query($koneksi, $jenisb);
					$pilih_jenis=mysqli_fetch_array($hasil_jenis);
					$jenist=$pilih_jenis['nama'];
					$keterangan = $data['keterangan'];
					if($jenist=="")
					{
						$jenist="SPP";
					}
					if($jenist=="SPP")
					{
						$namabulan = "select * from bulan where id_bulan='$data[id_bulan]'";
						$hasil_namabulan = mysqli_query($koneksi, $namabulan);
						$view_namabulan=mysqli_fetch_array($hasil_namabulan);
						$keterangan = $data['keterangan']."(".$view_namabulan['bulan'].")";
					}
					if($data['jenis']=="CT")
					{
						$namabulan = "select * from bulan where id_bulan='$data[id_bulan]'";
						$hasil_namabulan = mysqli_query($koneksi, $namabulan);
						$view_namabulan=mysqli_fetch_array($hasil_namabulan);
						
						if($keterangan=="")
						{
							$keterangan = $view_namabulan['bulan']." "."minggu ".$data['minggu'];
						}
						else
						{
							$keterangan = $view_namabulan['bulan']." ".$data['keterangan'];
						}
					}
					if($data['jenis']=="JM")
					{
						$namabulan = "select * from bulan where id_bulan='$data[id_bulan]'";
						$hasil_namabulan = mysqli_query($koneksi, $namabulan);
						$view_namabulan=mysqli_fetch_array($hasil_namabulan);
						
						if($keterangan=="")
						{
							$keterangan = $view_namabulan['bulan'];
						}
						else
						{
							$keterangan = $view_namabulan['bulan'].", ".$data['keterangan'];
						}
					}
					$namatahun = "select * from tahun_ajaran where id_tahun='$data[id_tahun]'";
					$hasil_namatahun = mysqli_query($koneksi, $namatahun);
					$view_namatahun=mysqli_fetch_array($hasil_namatahun);
					$ss = tgl_indo($data['tglupdate']);
					$namabaru = substr($data['nama'],0,15);
					$petugas  = substr($pilih_user['nama_guru'],0,10);
						print("<tr>
							<td align='center'>$no</td>
							<td align='center'>$data[nis]</td>
							<td align='left'>$namabaru</td>
							<td align='center'>$data[kelas]</td>
							<td align='center'>$jenist</td>
							<td align='center'>$view_namatahun[tahun_ajaran]</td>
							<td align='center'>$keterangan</td>
							<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
							
							");
					print("</tr>");
					$jumtot+=$data['bayar'];
					$jmlain+=$data['bayar'];
					$no++;
				}	
				print("<tr>
				<td align='right' colspan='7'><b>Total $datajenis[nama] $datahslcarijenjang[kelas]</b></td>
				<td align='center'><b>Rp. ".number_format ($jmlain,2,",",".")."</b></td></tr>");
			}
			
		}
		
		
		
		
	}
		
			print("<tr>
			<td align='right' colspan='7'><b>Total Pemasukan</b></td>
			<td align='center'><b>Rp. ".number_format ($jumtot,2,",",".")."</b></td></tr>");
			print("</table>");
?>
	<br/>
	<div style="float:left"><b>Pengeluaran
	</div><br/>
	<?php
		print("<table width=100% border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >JENIS PENGELUARAN</th>
			<th >KETERANGAN</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");	
	$tes="SELECT * from pengeluaran where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'";
	$hsl=mysqli_query($koneksi, $tes);
	$no=1;	
	$tgl = tgl_indo($tgl_sekarang);
	$jumtot=0;
	while($data=mysqli_fetch_array($hsl))
	{
		$sql_user = "select * from login where id_guru='$data[id_guru]'";
		$hasil_user = mysqli_query($koneksi, $sql_user);
		$pilih_user=mysqli_fetch_array($hasil_user);
		//$petugas  = substr($pilih_user['nama_guru'],0,10);
		$jenisba = "select * from jenis_keluar where id='$data[jenis]'";
		$hasil_jenis = mysqli_query($koneksi, $jenisba);
		$pilih_jenis=mysqli_fetch_array($hasil_jenis);
		$jenisb=$pilih_jenis['nama'];
		
		//$ss = tgl_indo($data['tglupdate']);
			print("<tr>
				<td align='center'>$no</td>
				<td align='left'><center>$jenisb</center></td>
				<td align='center'>$data[keterangan]</td>
				<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
				
				");
    	print("</tr>");
		$jumtot+=$data['bayar'];
		$no++;
	}	
	
		print("<tr>
		<td align='right' colspan='3'><b>Total Pengeluaran</b></td>
		<td align='center'><b>Rp. ".number_format ($jumtot,2,",",".")."</b></td>
				");
		print("</table><br/><br/><br/>");
		
		//awal
		$cekjenjang="SELECT * from kelas";
		$hasilcekjenjang=mysqli_query($koneksi, $cekjenjang);
		$totakhir=0;
		while($datajenjang=mysqli_fetch_array($hasilcekjenjang))
		{
			$jenisb="SELECT * from jenis_bayar";
			$hslb=mysqli_query($koneksi, $jenisb);
			print("<div style='float:left;width:auto;height:auto;margin-right:80;border:2px solid black;color:black;'><table width=auto border=0>");
			print("<tr><td colspan='4'><center><b><u>$datajenjang[kelas]</u></td></tr>");
			$totspp = 0;
			$totlain = 0;
			$tottab = 0;
			$tot="SELECT sum(bayar) as totalbayar from stor where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and jenis='SPP' and id_kelas='".$datajenjang['id_kelas']."'";
			$hsltot=mysqli_query($koneksi, $tot);
			$datatot=mysqli_fetch_array($hsltot);
			if($datatot['totalbayar'] > 0)
			{
				print("<tr><td>");
					 echo "SPP";
				print("</td>");
				print("<td>:</td><td align='right'> <b>");
					 echo " ".number_format ($datatot['totalbayar'],2,",",".");
				print("</td><td></td>");
				
				print("</tr>");
				$totspp = $totspp + $datatot['totalbayar'];
			}
			
			while($datab=mysqli_fetch_array($hslb))
			{
				$tot="SELECT sum(bayar) as totalbayar from stor where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and jenis='".$datab['id']."' and id_kelas='".$datajenjang['id_kelas']."'";
				$hsltot=mysqli_query($koneksi, $tot);
				$datatot=mysqli_fetch_array($hsltot);
				if($datatot['totalbayar'] > 0)
				{
					print("<tr><td>");
						 echo $datab['nama'];
					print("</td>");
					print("<td>:</td><td align='right'> <b>");
						 echo " ".number_format ($datatot['totalbayar'],2,",",".");
					print("</td><td></td>");
					print("</tr>");
					$totlain = $totlain + $datatot['totalbayar'];
				}					
			}
			$totmasuk=$totspp+$totlain+$tottab;
			$totakhir=$totakhir+$totmasuk;
			if($totmasuk > 0)
			{
				echo "<tr><td colspan='3' align='top'><hr/></td><td>+</td></tr>";
				echo "<tr><td></td><td></td><td align='right'><b>".number_format ($totmasuk,2,",",".")."</td></tr>";
			}
			
			print("</table>");
			echo "</div>";	
		}
		
		$jenism="SELECT * from jenis_masuk";
			$hslm=mysqli_query($koneksi, $jenism);
			$ceklain="SELECT * from pemasukan where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'";
			$hslceklain=mysqli_query($koneksi, $ceklain);
			$ada=mysqli_num_rows($hslceklain);
			if($ada > 0)
			{
				print("<div style='float:left;width:auto;height:auto;margin-right:80;border:2px solid black;color:black;'><table width=auto border=0>");
				print("<tr><td colspan='4'><center><b><u>Pemasukan Lain</u></td></tr>");
				$totmasuklain = 0;
				while($datam=mysqli_fetch_array($hslm))
				{
					$tot="SELECT sum(bayar) as totalbayar from pemasukan where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' and jenis='".$datam['id']."'";
					$hsltot=mysqli_query($koneksi, $tot);
					$datatot=mysqli_fetch_array($hsltot);
					if($datatot['totalbayar'] > 0)
					{
						print("<tr><td>");
							 echo $datam['nama'];
						print("</td>");
						print("<td>:</td><td align='right'> <b>");
							 echo " ".number_format ($datatot['totalbayar'],2,",",".");
						print("</td><td></td>");
						print("</tr>");
						$totmasuklain = $totmasuklain + $datatot['totalbayar'];
					}					
				}
				//$totmasuk=$totspp+$totlain+$totmasuklain;
				$totakhir=$totakhir+$totmasuklain;
				if($totmasuklain > 0)
				{
					echo "<tr><td colspan='3' align='top'><hr/></td><td>+</td></tr>";
					echo "<tr><td></td><td></td><td align='right'><b>".number_format ($totmasuklain,2,",",".")."</td></tr>";
				}
				
				print("</table>");
				echo "</div>";
			}	
			$hasilakhir = $totakhir - $jumtot;
			
		echo "<div style='float:left;width:100%;'><br/><br/><center>Selisih : Rp. ".number_format ($totakhir,2,",",".")." - Rp. ".number_format ($jumtot,2,",",".")." = Rp. ".number_format ($hasilakhir,2,",",".")."</div>";	
?>
                  
</body>
</html>