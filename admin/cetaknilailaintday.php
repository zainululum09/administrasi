<?php
	//error_reporting(0);
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	include "fungsi_indotgl.php";
	//include "headerprint.php";
	include "library.php";
	$tgls = tgl_indo($tgl_sekarang);
	$idn=$_GET['nis'];
	$cek="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
	$hasil_cek=mysqli_query($koneksi, $cek);
	$view_cek=mysqli_num_rows($hasil_cek);
	if($view_cek > 0)
	{
		$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	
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
	$show_nilai="SELECT *, siswa.kelas as kelkel FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		$view_nilai=mysqli_fetch_array($hasil_nilai);
		//$bayar +=($view_nilai[bayar]);
		$thn="SELECT * from tahun_ajaran where id_tahun='$view_nilai[id_tahun]'";
		$hasil2=mysqli_query($koneksi, $thn);
		$datat=mysqli_fetch_array($hasil2);
		$jj="SELECT * from kelas where id_kelas='$view_nilai[id_kelas]'";
		$hasiljj=mysqli_query($koneksi, $jj);
		$datajen=mysqli_fetch_array($hasiljj);
		$klas="SELECT * from kelas_siswa where nis='$idn' order by no desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
		$tgl      = tgl_indo($view_nilai['tglupdate']);
		$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
		$hasil_user2 = mysqli_query($koneksi, $sql_user2);
		$pilih_user2=mysqli_fetch_array($hasil_user2);
	?>
	<div style="margin:0 0 5 0">
	<table border="0" width="60%" align="left" >
	<tr>
		<td align="left" width="50px"><font face="Arial" size="2"><b>NIS     </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_nilai[nis]";?></font></td>
		<td align="left" width="100px"><font face="Arial" size="2"><b>Jenjang   </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $datajen[kelas]";?></font></td>
		
	</tr>
	<tr>
		<td align="left" ><font face="Arial" size="2"><b>Nama    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_nilai[nama]";?></font></td>
		<td align="left" width="100px"><font face="Arial" size="2"><b>Kelas Saat Ini   </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $datakls[nama_kelas]";?></font></td>
	</tr>
	</table>
	</div>
	<div style="float:right"><?php echo"Tgl Bayar : $tgl";?>
	</div>
	<br/><br/>
<?php
	print("<table width=100% border=1 class=table-common>
		<tr>
		    <th >Jenis</th>
			<th >Nominal </th>
			<th >Petugas</th>
			<th >Total</th>
				");
    	print("</tr>");
		$tes="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasiltes=mysqli_query($koneksi, $tes);
		while($asa=mysqli_fetch_array($hasiltes)){
			$jenisba = "select * from jenis_bayar where id='$asa[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisba);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jenist=$pilih_jenis['nama'];
		    $jenistot[] = $jenist; 
			$bayartot[] = $asa['bayar']; 
		}
		
		$show_nilai2="SELECT *, SUM(bayar) as total FROM stor 
									INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasil_nilai2=mysqli_query($koneksi, $show_nilai2);
		while($view_nilai=mysqli_fetch_array($hasil_nilai2)){
		print("<tr>
				<td align='center'>");				
				for($i=0;$i<count($jenistot);$i++)
				{ 
					echo "".$jenistot[$i].", ";
				}				
				echo"</td>
				<td align='center'>";
				for($i=0;$i<count($bayartot);$i++)
				{ 
					echo "Rp. ".number_format ($bayartot[$i],2,",",".").", ";
				}
				echo"</td>
				<td align='center'>$pilih_user2[nama_guru]</td>
				<td align='center'><b>Rp. ".number_format ($view_nilai['total'],2,",",".")."</b></td>
			";
		}
    	print("</tr>");
		print("</table>");		
?> 
<div style="float:right; margin-right:70px">
<br/><center> Petugas</center>
</div> 
</body>
</html>
<?php }
	else
	{
		echo "Tidak ada transaksi lain pada hari ini";
	}
	?>