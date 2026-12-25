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
	$pilih_user1=mysqli_fetch_array($hasil_user1);
	
?>
<html>
<head>
<title>Laporan Pembayaran Harian</title>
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
	<center><h3>LAPORAN PEMBAYARAN HARIAN</h3></center><br/>
	<div style="float:right"><?php echo"Tanggal : $tgl";?>
	</div>
	  <br/>
	<?php
		
	$tes="SELECT * from stor inner join siswa on siswa.nis=stor.nis
			inner join kelas on kelas.id_kelas=stor.id_kelas where tglupdate = '".$tgl_sekarang."' order by stor.id_kelas desc";
	$hsl=mysqli_query($koneksi, $tes);
	$jml=mysqli_num_rows($hsl);
	if($jml > 0)
	{
		print("<table width=100% border=1 class=table-common>
		<tr>
			<th>NO</th>
			<th >NIS</th>
			<th >NAMA</th>
			<th >JENJANG</th>
			<th >JENIS BAYAR</th>
			<th >PETUGAS</th>
			<th >KETERANGAN</th>
			<th >NOMINAL</th>
			");
    	print("</tr>");	
		$no=1;	
		$jumtot=0;
		while($data=mysqli_fetch_array($hsl))
		{
			$sql_user = "select * from login where id_guru='$data[id_guru]'";
			$hasil_user = mysqli_query($koneksi, $sql_user);
			$pilih_user=mysqli_fetch_array($hasil_user);
			$jenisb = "select * from jenis_bayar where id='$data[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisb);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jenist=$pilih_jenis['nama'];
			if($jenist=="")
			{
				$jenist="SPP";
			}
			$ss = tgl_indo($data['tglupdate']);
			$namabaru = substr($data['nama'],0,15);
			$petugas  = substr($pilih_user['nama_guru'],0,10);
				print("<tr>
					<td align='center'>$no</td>
					<td align='center'>$data[nis]</td>
					<td align='left'>$namabaru</td>
					<td align='center'>$data[kelas]</td>
					<td align='center'>$jenist</td>
					<td align='center'>$petugas</td>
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
	}
	else
	{
		echo"<br>Tidak ada pembayaran";
	}	
		
?>
	<div style="float:right">
<br/><center> Bogor, <?php echo"$tgl";?><br/><br/><br/><?php echo $pilih_user1['nama_guru']?></center>
</div>                   
</body>
</html>