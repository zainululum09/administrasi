<?php
	//error_reporting(0);
	include "fungsi_indotgl.php";
	include "library.php";
	include "connect.php";
	$kelas_awal=$_POST['kelas'];
	if($kelas_awal=='ALL')
	{
?>
<?php
	$m = tgl_indo($_POST['tgl_mulai']);
	$s = tgl_indo($_POST['tgl_akhir']);
	$jenis=$_POST['jenis'];
	$tes="SELECT * FROM jenis_bayar";
	$hasiltes=mysqli_query($koneksi, $tes);
	while($asa=mysqli_fetch_array($hasiltes)){
		$namabayar[] = $asa['nama']; 
	}
	$jenisb = "select * from jenis_bayar where id='$jenis'";
	$hasil_jenis = mysqli_query($koneksi, $jenisb);
	$pilih_jenis=mysqli_fetch_array($hasil_jenis);
	$jenist=$pilih_jenis['nama'];
	if ($jenis=='ALL') $jenist='ALL'; 
	if ($jenis=='ALL')
	{
		$jen = " and stor.jenis!='SPP' order by tglupdate desc";
	}
	else
	{
		$jen = " and stor.jenis='$jenis' order by tglupdate desc";
	}
	
	$q_kelas="SELECT * from stor where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
	$hasil2=mysqli_query($koneksi, $q_kelas);
	$data2=mysqli_fetch_array($hasil2);
	$kelas=$data2['id_kelas'];
	$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;;
	$hsl=mysqli_query($koneksi, $tes);
	if(mysqli_num_rows($hsl)> 0)
	{	
		//include "headerprint.php";
		?>
<html>
<head>
<title>Laporan Pembayaran</title>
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
	<center><h3>LAPORAN PEMBAYARAN</h3></center>
	  <br/>
	<table border="0" align="left" >
		<tr>
			<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tanggal Mulai    </font></td>
			<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $m";?></font></td>
		</tr>
		<tr>
			<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tanggal Akhir   </font></td>
			<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $s";?></font></td>
		</tr>
		<tr>
			<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenis Pembayaran   </font></td>
			<td height="20" align="left"><font face="Arial" size="3">:
			<?php 
				if ($jenis=='ALL')
				{
					for($i=0;$i<count($namabayar);$i++)
					{ 
						echo "".$namabayar[$i].", ";
					}
				}
				else
				{
					echo" $jenist";
				}
				
			?>
			</font></td>
		</tr>
		<tr><td colspan="2"></tr>
	</table>
	<?php
		print("<table width=100% border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >JENJANG</th>
			<th >JENIS PEMBAYARAN</th>
			<th >TGL BAYAR</th>
			<th >PETUGAS</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");	
	$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis inner join kelas on kelas.id_kelas=stor.id_kelas where 
	tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
	$hsl=mysqli_query($koneksi, $tes);
	$no=1;	
	$tgl = tgl_indo($tgl_sekarang);
	$jumtot=0;
	while($data=mysqli_fetch_array($hsl))
	{
		$sql_user = "select * from login where id_guru='$data[id_guru]'";
		$hasil_user = mysqli_query($koneksi, $sql_user);
		$pilih_user=mysqli_fetch_array($hasil_user);
		$petugas  = substr($pilih_user['nama_guru'],0,10);
		$jenisba = "select * from jenis_bayar where id='$data[jenis]'";
		$hasil_jenis = mysqli_query($koneksi, $jenisba);
		$pilih_jenis=mysqli_fetch_array($hasil_jenis);
		$jenisb=$pilih_jenis['nama'];
		$namabaru=substr($data['nama'],0,15);
		$ss = tgl_indo($data['tglupdate']);
			print("<tr>
				<td align='center'>$no</td>
			    <td align='center'>$data[nis]</td>
				<td align='left'>$namabaru</td>
				<td align='center'>$data[kelas]</td>
				<td align='left'><center>$jenisb</center></td>
				<td align='center'>$ss</td>
				<td align='center'>$petugas</td>
				<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
				
				");
    	print("</tr>");
		$jumtot+=$data['bayar'];
		$no++;
	}	
		print("<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td align='right'><b>Jumlah Total = </b></td>
		<td align='center'><b>Rp. ".number_format ($jumtot,2,",",".")."</b></td>
				");
		print("</table>");
?>
	<br/><p align="right">Bogor, <?php echo"$tgl";?><br><br><br><br>..........................</b></p>
</body>
</html>
		<?php
	}
	else
	{
		print("Tidak ada pembayaran lain pada tanggal $m sampai $s!");
	}	
?>
<?php		
	}
	else
	{
?>
<html>
<head>
<title>Laporan Pembayaran </title>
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
<?php
	$m = tgl_indo($_POST['tgl_mulai']);
	$s = tgl_indo($_POST['tgl_akhir']);
	$tes="SELECT * FROM jenis_bayar";
	$hasiltes=mysqli_query($koneksi, $tes);
	while($asa=mysqli_fetch_array($hasiltes)){
		$namabayar[] = $asa['nama']; 
	}
	$kelas=$_POST['kelas'];
	$jenis=$_POST['jenis'];
	$jenisba = "select * from jenis_bayar where id='$jenis'";
	$hasil_jenis = mysqli_query($koneksi, $jenisba);
	$pilih_jenis=mysqli_fetch_array($hasil_jenis);
	$jenist=$pilih_jenis['nama'];
	if ($jenis=='ALL') $jenist='ALL'; 
	if ($jenis=='ALL')
	{
		$jen = " and stor.jenis!='SPP' order by tglupdate desc";
	}
	else
	{
		$jen = " and stor.jenis='$jenis' order by tglupdate desc";
	}
	$querykelas="SELECT * from kelas where id_kelas='$kelas'";
	$hslkelas=mysqli_query($koneksi, $querykelas);
	$datakelas=mysqli_fetch_array($hslkelas);
	
	$query="  SELECT * from stor INNER JOIN kelas ON kelas.id_kelas=stor.id_kelas 
				INNER JOIN siswa ON siswa.nis=stor.nis 
				where stor.id_kelas='$kelas' and tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
	$hsl=mysqli_query($koneksi, $query);
	$dataawal=mysqli_fetch_array($hsl);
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
	<center><h3>LAPORAN PEMBAYARAN</h3></center>
	  <br/>
	<table border="0" align="left" >
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenjang    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $datakelas[kelas]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tanggal Mulai    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $m";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tanggal Akhir   </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $s";?></font></td>
	</tr>
	<tr>
			<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenis Pembayaran   </font></td>
			<td height="20" align="left"><font face="Arial" size="3">:
			<?php 
				if ($jenis=='ALL')
				{
					for($i=0;$i<count($namabayar);$i++)
					{ 
						echo "".$namabayar[$i].", ";
					}
				}
				else
				{
					echo" $jenist";
				}
				
			?>
			</font></td>
	</tr>
	<tr><td colspan="2"></tr>
	</table>
  <?php
	print("<table width=100% border=1 class=table-common>
		<tr>
			<th >NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >JENIS PEMBAYARAN</th>
			<th >TGL BAYAR </th>
			<th >PETUGAS</th>
		    <th >NOMINAL</th>
			
				");
    	print("</tr>");	
	$tgl      = tgl_indo(date("Y-m-d"));
	$query2="  SELECT * from stor INNER JOIN kelas ON kelas.id_kelas=stor.id_kelas 
				INNER JOIN siswa ON siswa.nis=stor.nis 
				where stor.id_kelas='$kelas' and tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
	$hasil=mysqli_query($koneksi, $query2);
	$tot=0;	
	$no=1;	
	while($data=mysqli_fetch_array($hasil))
	{
		$sql_user = "select * from login where id_guru='$data[id_guru]'";
		$hasil_user = mysqli_query($koneksi, $sql_user);
		$pilih_user=mysqli_fetch_array($hasil_user);
		$petugas  = substr($pilih_user['nama_guru'],0,10);
		
		$jenisba = "select * from jenis_bayar where id='$data[jenis]'";
		$hasil_jenis = mysqli_query($koneksi, $jenisba);
		$pilih_jenis=mysqli_fetch_array($hasil_jenis);
		$jenisb=$pilih_jenis['nama'];
		$tgl1      = tgl_indo($data['tglupdate']);
		$tot+=$data['bayar'];	
		$namabaru=substr($data['nama'],0,15);
		print("<tr>
				<td align='center'>$no</td>
			    <td align='center'>$data[nis]</td>
				<td>$namabaru</td>
				<td align='center'>$jenisb</td>
				<td align='center'>$tgl1</td>
				<td align='center'>$petugas</td>
				<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
				
				
			");
    	print("</tr>");
		$no++;
	}	
		print("<tr>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td></td>
			<td align='right'><b>Jumlah Total = </b></td>
			<td align='center'><b>Rp. ".number_format ($tot,2,",",".")."</b></td>
					");
			print("</table>");
	
?>
	<br/><p align="right">Bogor, <?php echo"$tgl";?><br><br><br><br>..........................</b></p>
    
</body>
</html>
<?php			
	}
?>