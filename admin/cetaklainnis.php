<?php
//error_reporting(0);
include "fungsi_indotgl.php";

include "connect.php";
	$nis=$_POST['nis'];
	$jenis=$_POST['jenis'];
	$tes="SELECT * FROM jenis_bayar";
	$hasiltes=mysqli_query($koneksi, $tes);
	while($asa=mysqli_fetch_array($hasiltes)){
		$namabayar[] = $asa['nama']; 
	}
	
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
	$query="SELECT *,kelas.kelas as kelkel from stor INNER JOIN kelas ON kelas.id_kelas=stor.id_kelas 
				INNER JOIN siswa ON siswa.nis=stor.nis 
				where stor.nis='$nis'".$jen;
	$hsl=mysqli_query($koneksi, $query);
	$cek=mysqli_num_rows($hsl);
	$dataawal=mysqli_fetch_array($hsl);
	if($cek > 0)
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
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>NIS    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $dataawal[nis]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Nama    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $dataawal[nama]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenjang    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $dataawal[kelkel]";?></font></td>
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
	</table>&nbsp;
  <?php
	print("<table width=100% border=1 class=table-common>
		<tr>
			<th >NO.</th>
			<th >JENIS</th>
			<th >TGL BAYAR </th>
			
			
			<th >PETUGAS</th>
			<th >KETERANGAN</th>
		    <th >BAYAR</th>
				");
    	print("</tr>");	
	$tgl      = tgl_indo(date("Y-m-d"));
	$query2="  SELECT * from stor INNER JOIN kelas ON kelas.id_kelas=stor.id_kelas 
				INNER JOIN siswa ON siswa.nis=stor.nis 
				where stor.nis='$nis'".$jen;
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
		print("<tr>
				<td align='center'>$no</td>
			    <td align='center'>$jenisb</td>
				<td align='center'>$tgl1</td>
				
				
				<td align='center'>$petugas</td>
				<td align='center'>$data[keterangan]</td>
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
	else
	{
		echo "Tidak ada pembayaran lain dengan NIS $nis";
	}
?>