<?php
	//error_reporting(0);
	include "fungsi_indotgl.php";
	include "library.php";
	include "connect.php";
?>
<?php
	$m = tgl_indo($_POST['tgl_mulai']);
	$s = tgl_indo($_POST['tgl_akhir']);
	$jenis=$_POST['jenis'];
	$tes="SELECT * FROM jenis_keluar";
	$hasiltes=mysqli_query($koneksi, $tes);
	while($asa=mysqli_fetch_array($hasiltes)){
		$namabayar[] = $asa['nama']; 
	}
	$jenisb = "select * from jenis_keluar where id='$jenis'";
	$hasil_jenis = mysqli_query($koneksi, $jenisb);
	$pilih_jenis=mysqli_fetch_array($hasil_jenis);
	$jenist=$pilih_jenis['nama'];
	if ($jenis=='ALL') $jenist='ALL'; 
	if ($jenis=='ALL')
	{
		$jen = " and pengeluaran.jenis!='SPP' order by tglupdate desc";
	}
	else
	{
		$jen = " and pengeluaran.jenis='$jenis' order by tglupdate desc";
	}
	
	$q_kelas="SELECT * from pengeluaran where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
	$hasil2=mysqli_query($koneksi, $q_kelas);
	$data2=mysqli_fetch_array($hasil2);
	
	$tes="SELECT * from pengeluaran where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;;
	$hsl=mysqli_query($koneksi, $tes);
	if(mysqli_num_rows($hsl)> 0)
	{	
		//include "headerprint.php";
		?>
<html>
<head>
<title>Laporan Pengeluaran</title>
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
	<center><h3>LAPORAN PENGELUARAN</h3></center>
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
			<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenis Pengeluaran   </font></td>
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
			<th >JENIS PENGELUARAN</th>
			<th >TANGGAL</th>
			<th >KETERANGAN</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");	
	$tes="SELECT * from pengeluaran where tglupdate between '".$_POST['tgl_mulai']."' and '".$_POST['tgl_akhir']."'".$jen;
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
		
		$ss = tgl_indo($data['tglupdate']);
			print("<tr>
				<td align='center'>$no</td>
				<td align='left'><center>$jenisb</center></td>
				<td align='center'>$ss</td>
				<td align='center'>$data[keterangan]</td>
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
		<td align='right'><b>Jumlah Total = </b></td>
		<td align='center'><b>Rp. ".number_format ($jumtot,2,",",".")."</b></td>
				");
		print("</table>");
?>
	<div style="float:right; margin-right:70px">
<br/><br/><center> Petugas</center>
</div>
</body>
</html>
		<?php
	}
	else
	{ 
		echo "Tidak ada pengeluaran ";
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
		echo " pada tanggal $m sampai $s!";
	}	
?>