<?php
	//error_reporting(0);
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	include "fungsi_indotgl.php";
	include "library.php";
	$tgls = tgl_indo($tgl_sekarang);
	$idn=$_GET['idn'];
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
<body OnLoad="printPage();" bgcolor="white" text="black" link="#1A5936" vlink="gray" alink="#857956">
<div style="margin:-10 0 0 0">
	<center>
	<?php $show_profil="SELECT * FROM profil WHERE id=2";
	$hasil_profil=mysqli_query($koneksi, $show_profil);
	$view_profil=mysqli_fetch_row($hasil_profil);
	echo "<label class='head_kwitansi' >KWITANSI ".$view_profil[1]."</label>";?><br/>
	</center>
	<hr size=3 noshade>
	<div class="kop">
	    <span class="kop_left"><img src="../image1/left_kop.jpg" height="60px" width="auto" /></span>
	    <span class="kop_right"><img src="../image1/right_kop.jpg" height="60px" width="auto" /></span>
	</div> <br/>
</div>
<?php
	$show_nilai="SELECT * FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan 
									INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where id_bayar='$idn'";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		$view_nilai=mysqli_fetch_array($hasil_nilai);
		//$bayar +=($view_nilai[bayar]);
		$thn="SELECT * from tahun_ajaran where id_tahun='$view_nilai[id_tahun]'";
		$hasil2=mysqli_query($koneksi, $thn);
		$datat=mysqli_fetch_array($hasil2);
		$tgl      = tgl_indo($view_nilai['tglupdate']);
		$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
		$hasil_user2 = mysqli_query($koneksi, $sql_user2);
		$pilih_user2=mysqli_fetch_array($hasil_user2);
		$klas="SELECT * from kelas_siswa where nis='$view_nilai[nis]' order by no desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
	?>
	<div style="margin:0 0 5 0" class="id_peserta_didik">
	<table border="0" width="70%" align="left" >
	<tr>
		<td align="left" width="50px"><b>NIS     </td>
		<td align="left">:<?php echo" $view_nilai[nis]";?></td>
		<td align="left" width="100px"><b>Kelas Saat Ini   </td>
		<td align="left">:<?php echo" $datakls[nama_kelas]";?></td>
	</tr>
	<tr>
		<td align="left"><b>Nama    </td>
		<td align="left">:<?php echo" $view_nilai[nama]";?></td>
		<td align="left"><b>Semester Bayar  </td>
		<td align="left">:<?php echo" $view_nilai[keterangan]";?></td>
	</tr>
	</table>
	</div>
	<div style="float:right; margin-bottom: 20px;"><?php echo"Tgl Bayar : $tgl";?>
	</div>
<?php
	print("<table width=100% border=1 class=table-common>
		<tr>
		    <th >Bulan</th>
			<th >Tahun Ajaran </th>
			<th >Petugas</th>
			<th >Nominal</th>
				");
    	print("</tr>");
		
		print("<tr>
				<td align='center'>$view_nilai[bulan]</td>
				<td align='center'>$datat[tahun_ajaran]</td>
				<td align='center'>$pilih_user2[nama_guru]</td>
				<td align='center'><b>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</b></td>
				
				");
    	print("</tr>");
		print("</table>");		
?> 
<div style="float:right; margin-right:70px">
<br/><center> Petugas</center>
</div> 
</body>
</html>