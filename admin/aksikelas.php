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

</head>
<body OnLoad="printPage();" bgcolor="white" text="black" link="#1A5936" vlink="gray" alink="#857956">
<?php
error_reporting(0);
include "fungsi_indotgl.php";
include "headerprint.php";
include "connect.php";
$params=$_GET['idkelas'];
	$param=explode('_',$params);
	$kelas=$param[0];
	$sems=$param[1];
	$tahun=$param[2];
	$q_kelas="SELECT * from stor where id_kelas='$kelas' and semester='$sems'";
	$hasil2=mysqli_query($koneksi, $q_kelas);
	$data2=mysqli_fetch_array($hasil2);
	$q_nilai3="SELECT * from kelas where id_kelas='$kelas'";
	$hasil3=mysqli_query($koneksi, $q_nilai3);
	$data3=mysqli_fetch_array($hasil3);
	
	$q_tahun="SELECT * from tahun_ajaran where id_tahun='$tahun'";
	$hasil4=mysqli_query($koneksi, $q_tahun);
	$data4=mysqli_fetch_array($hasil4);
	?>
	<center><h2>Laporan Pembayaran SPP</h2></center>
	<table border="0" align="left" >
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Jenjang    </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data3[kelas]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Semester   </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data2[keterangan]";?></font></td>
	</tr>
	<tr>
		<td height="20" colspan="1" align="left"><font face="Arial" size="2"><b>Tahun Ajaran   </font></td>
		<td height="20" align="left"><font face="Arial" size="3">:<?php echo" $data4[tahun_ajaran]";?></font></td>
	</tr>
	<tr><td colspan="2"></tr>
	</table>  
	<?php
	
	$q_nilai="SELECT stor.tglupdate,stor.nis,siswa.nama,bayar ,SUM(bayar) as total,stor.id_kelas,bln,SUM(bln) as kelase,stor.id_bulan,stor.semester from stor 
	inner join siswa on siswa.nis=stor.nis
	where stor.id_kelas='$kelas' and stor.semester='$sems' and stor.id_tahun='$tahun' GROUP BY stor.nis";
	
	$hasil=mysqli_query($koneksi, $q_nilai);
	
		print("<table width=640 border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >TGL BAYAR</th>
		    <th >NOMINAL</th>
			<th >TERBAYAR</th>
			<th >JUMLAH</th>
			");
    	print("</tr>");	
	
	$no=1;	
	$jml=$data[bayar];
	$data[bayar]++;
	$tgl=tgl_indo(date("Y-m-d"));
	$jumtot=0;
	while($data=mysqli_fetch_array($hasil))
	{
			$tgl1      = tgl_indo($data['tglupdate']);
			$namabaru  =substr($data[nama],0,15);
			print("<tr>
				<td align='center'>$no</td>
			    <td align='left'>$data[nis]</td>
				<td align='left'>$namabaru</td>
				<td align='center'>$tgl1</td>
				<td align='center'>Rp. ".number_format ($data[bayar],2,",",".")."</td>
				<td align='center'>".number_format ($data[kelase],0,",",".")." Bulan</td>
				<td align='center'><font color='#464646'> <b>Rp. ".number_format ($data[total],2,",",".")."</b></td>
				
				");
    	print("</tr>");
		$jumtot+=$data[total];
		$no++;
	}	
		print("<tr>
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