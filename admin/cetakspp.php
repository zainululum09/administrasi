<html>
<head>
<title>Laporan Pembayaran SPP <?php //error_reporting(0); ?></title>
<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
function printPage() {
window.print();
}
//  End -->
</script>
<link href="./admin3.css" rel="stylesheet" type="text/css" title="Default" />
</head>
<body OnLoad="printPage();" bgcolor="white" text="black" link="#1A5936" vlink="gray" alink="#857956">

<?php
include "fungsi_indotgl.php";
//include "headerprint.php";
include "connect.php";
$params=$_GET['niss'];
	$param=explode('_',$params);
	$nis=$param[0];
	$sems=$param[1];
	$tahun=$param[2];
	$q_nilai2="  SELECT * from stor INNER JOIN kelas ON kelas.id_kelas=stor.id_kelas where stor.nis='$nis' and stor.jenis='SPP' and stor.semester='$sems' and stor.id_tahun='$tahun'";
	//$show_nilai="SELECT * FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan INNER JOIN siswa ON siswa.nis=stor.nis INNER JOIN kelas ON kelas.id_kelas =stor.id_kelas where id_bayar='$idn'";
	
	$hasil2=mysqli_query($koneksi, $q_nilai2);
	$data2=mysqli_fetch_array($hasil2);
	$q_nilai3="SELECT * from siswa where nis='$nis'";
	$hasil3=mysqli_query($koneksi, $q_nilai3);
	$data3=mysqli_fetch_array($hasil3);
	
	$q_tahun="SELECT * from tahun_ajaran where id_tahun='$data2[id_tahun]'";
	$hasil4=mysqli_query($koneksi, $q_tahun);
	$data4=mysqli_fetch_array($hasil4);
	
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
	<center><h2>LAPORAN PEMBAYARAN SPP</h2></center>
	<table width="70%" border="0" align="left" >
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>NIS    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data3[nis]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Nama    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data3[nama]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenjang    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data2[kelas]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Semester    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data2[keterangan]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tahun Ajaran   </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data4[tahun_ajaran]";?></font></td>
	</tr>
	<tr><td colspan="2"></tr>
	</table>
<br/><br/><br/>
  <?php
	$tgl      = tgl_indo(date("Y-m-d"));
	$q_nilai="SELECT * from stor INNER JOIN bulan ON 
	bulan.id_bulan = stor.id_bulan WHERE nis='$nis' AND semester='$sems' and id_tahun='$tahun'";
	
	$hasil=mysqli_query($koneksi, $q_nilai);
	 
	print("<table width=100% border=1 class=table-common>
		<tr>
			<th >BULAN</th>
			<th >TGL BAYAR </th>
		    <th >PETUGAS</th>
			<th >NOMINAL</th>
			<th >JUMLAH</th>
			
				");
    	print("</tr>");	
	$tot=0;	
	while($data=mysqli_fetch_array($hasil))
	{
		$sql_user = "select * from login where id_guru='$data[id_guru]'";
		$hasil_user = mysqli_query($koneksi, $sql_user);
		$pilih_user=mysqli_fetch_array($hasil_user);
		$petugas  = substr($pilih_user['nama_guru'],0,10);
		$tgl1      = tgl_indo($data['tglupdate']);
		$tot+=$data['bayar'];	
		print("<tr>
			    <td align='center'>$data[bulan]</td>
				<td align='center'>$tgl1</td>
				<td align='center'>$petugas</td>
				<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data['bayar'],2,",",".")."</b></td>
				<td align='center'>Rp. ".number_format ($tot,2,",",".")."</td>
			");
    	print("</tr>");
	}	
		print("</table>");
		
?>
	<br/><p align="right">Bogor, <?php echo"$tgl";?><br><br><br><br>..........................</b></p>
    
</body>
</html>