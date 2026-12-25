<?php
	//error_reporting(0);
	include "fungsi_indotgl.php";
	include "library.php";
	include "connect.php";

	$m = tgl_indo($_POST['tgl_mulai']);
	$s = tgl_indo($_POST['tgl_akhir']);

	$q_kelas="SELECT * from stor where jenis='SPP' and tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'";
	$hasil2=mysqli_query($koneksi, $q_kelas);
	$data2=mysqli_fetch_array($hasil2);
	$kelas=$data2['id_kelas'];
	$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis where jenis='SPP' and tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'";
	$hsl=mysqli_query($koneksi, $tes);
	if(mysqli_num_rows($hsl)> 0)
	{	
		//include "headerprint.php";
		?>
<html>
<head>
<title>Laporan Pembayaran SPP</title>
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
	<center><h3>LAPORAN PEMBAYARAN SPP</h3></center>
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
	<tr><td colspan="2"></tr>
	</table>
	<?php
		print("<table width=100% border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >JENJANG</th>
			<th >KELAS</th>
			<th >PETUGAS</th>
			<th >TANGGAL BAYAR</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");	
	$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis inner join kelas on kelas.id_kelas=stor.id_kelas where jenis='SPP' and 
	tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."' order by tglupdate desc";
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
		$namabaru=substr($data['nama'],0,15);
		$ss = tgl_indo($data['tglupdate']);
			print("<tr>
				<td align='center'>$no</td>
			    <td align='left'>$data[nis]</td>
				<td align='left'>$namabaru</td>
				<td align='left'><center>$data[kelas]</center></td>
				<td align='center'>$data[keterangan]</td>
				<td align='center'>$petugas</td>
				<td align='center'>$ss</td>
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
		
		print("<table width=640 border=1 class=table-common>
				<tr>");
		
		print("</tr>");
		
		print("<tr>");
		print("<tr>");
		
		print("</table>");
		
		
		
		print("<table width=640 border=1 class=table-common>
				<tr>");
		
				
		print("</tr>");		
		print("</table>");
		
		
?>
	<p align="right">Bogor, <?php echo"$tgl";?><br><br><br><br>..........................</b></p>
</body>
</html>
		<?php
	}
	else
	{
		print("Tidak ada pembayaran SPP pada tanggal $m sampai $s!");
	}	
?>