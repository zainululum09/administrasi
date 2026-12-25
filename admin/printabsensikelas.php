<?php
	include "connect.php";
	include "library.php";
	include "fungsi_indotgl.php";
	$kelas=$_GET['kelas'];
	$tahun=$_GET['tahun'];
	$sem=$_GET['sem'];
	$tgls = tgl_indo($tgl_sekarang);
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
	<center><h3>LAPORAN ABSENSI KELAS</h3></center>
	<div style="float:right"><?php echo"Per Tanggal : $tgls";?>
	</div>
	  <br/>
	  
	<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	echo "Kelas : $kelas | Semester : $sem | Tahun Ajaran : $view_tahun[tahun_ajaran]<br/>";
	print("<table width=100% border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Izin</th>
			<th >Alpa</th>
			<th >Sakit</th>
			<th >total</th>
			");
			
		print("</tr>");
		
		
		$no = 1;
 		$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$kelas' and tahun_ajar='$tahun' order by nama asc";
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$total = 0;
			$show_izin="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Izin'";
			$hasil_izin=mysqli_query($koneksi, $show_izin);
			$izin = mysqli_num_rows($hasil_izin);
			
			$show_alpa="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Alpa'";
			$hasil_alpa=mysqli_query($koneksi, $show_alpa);
			$alpa = mysqli_num_rows($hasil_alpa);
			
			$show_sakit="SELECT * FROM absensi where nis='$view_siswa[nis]' and kelas ='$kelas' and id_tahun='$tahun' and semester='$sem' and ket='Sakit'";
			$hasil_sakit=mysqli_query($koneksi, $show_sakit);
			$sakit = mysqli_num_rows($hasil_sakit);
			$total = $izin + $alpa + $sakit;
			print("<tr>
				<td><center>$no</center></td>
    			<td><center>$view_siswa[nis]</a></center></td>
    			<td>$view_siswa[nama]</td>
				<td><center>$izin</center></td>
				<td><center>$alpa</center></td>
				<td><center>$sakit</center></td>
				<td><center>$total</center></td>
				</tr>");
				
			$no++;
		}
		print("</table>");
		
	?>
<div style="float:right; margin-right:70px">
<br/><br/><center> Petugas</center>
</div> 
</body>
</html>	