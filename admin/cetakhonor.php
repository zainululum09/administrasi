<?php
	//error_reporting(0);
	session_start();
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	$tahun_ajar=$_POST['tahun_ajar'];
	$bul_tah=$_POST['bul_tah'];
	$tanggal=$_POST['tanggal'];
	function Terbilang($x) 
	{ 
	  $abil = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"); 
	  if ($x < 12) 
		return " " . $abil[$x]; 
	  elseif ($x < 20) 
		return Terbilang($x - 10) . "belas"; 
	  elseif ($x < 100) 
		return Terbilang($x / 10) . " puluh" . Terbilang($x % 10); 
	  elseif ($x < 200) 
		return " seratus" . Terbilang($x - 100); 
	  elseif ($x < 1000) 
		return Terbilang($x / 100) . " ratus" . Terbilang($x % 100); 
	  elseif ($x < 2000) 
		return " seribu" . Terbilang($x - 1000); 
	  elseif ($x < 1000000) 
		return Terbilang($x / 1000) . " ribu" . Terbilang($x % 1000); 
	  elseif ($x < 1000000000) 
		return Terbilang($x / 1000000) . " juta" . Terbilang($x % 1000000);  
	} 
?>
<html>
<head>
<title>CETAK HONOR AL-YASMIN</title>
<SCRIPT LANGUAGE="JavaScript">
<!-- Begin
window.print();
//  End -->
</script>
<link href="./admin4.css" rel="stylesheet" type="text/css" title="Default" />
</head>
<body OnLoad="printPage();" bgcolor="white" text="black" link="#1A5936" vlink="gray" alink="#857956">
<?php
	$honor="SELECT * from honor";
	$hasil_honor=mysqli_query($koneksi, $honor);
	while($view_honor=mysqli_fetch_array($hasil_honor)){
?>
<div style="margin:0 0 40 0;float:left;">

	<div style="float:left"><b><?php echo "AL-YASMIN ISLAMIC SCHOOL";?></b>
	</div>
	<div style="float:right"><b><?php echo "SLIP GAJI";?></b>
	</div><br/>
	<hr size=3 noshade>
	<div style="float:left"><?php echo "Tahun Pelajaran $tahun_ajar";?>
	</div>
	<div style="float:right"><?php echo "$bul_tah";?>
	</div><br/>
	<div style="margin:0 0 1 0;float:left;">
	<table border="0" align="left" >
	<tr>
		<td align="left" width="50px"><font face="Arial" size="2">Nama     </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[nama]";?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Pangkat    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[pangkat]";?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">NIY    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[niy]";?></font></td>
	</tr>
	</table>
	</div>
	<div style="margin:0 60 1 0;float:right;">
	<table border="0" align="left" >
	<tr>
		<td align="left" width="50px"><font face="Arial" size="2">Jabatan     </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[jabatan]";?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Golongan    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[golongan]";?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Status    </font></td>
		<td align="left"><font face="Arial" size="2">:<?php echo" $view_honor[status]";?></font></td>
	</tr>
	</table>
	</div>
	
	<br/><br/>
<?php
	print("<table width=100% border=0 class=table-common2>
		<tr>
		    <th align='left'  width='680px'>PENERIMAAN</th>
			<th >POTONGAN </th>
				");
    	print("</tr>");
		
		
		print("</table>");		
?> 
<div style="margin:-5 0 1 20;float:left;">
	<table border="0" align="left" >
	<tr>
		<td align="left" width="180px"><font face="Arial" size="2">Gaji Pokok     </font></td>
		<td align="left">:</td>
		<td align="right" width="120px"><font face="Arial" size="2"><?php echo number_format ($view_honor['gaji_pokok'],0,",",".")?></font></td>
		<td align="left" width="410px">&nbsp;</td>
		<td align="left" width="150px"><font face="Arial" size="2">Insentif Kehadiran     </font></td>
		<td align="left">:</td>
		<td align="right" width="120px"><font face="Arial" size="2"> <?php echo number_format ($view_honor['potongan_kehadiran'],0,",",".")?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Tunjangan Jabatan    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"><?php echo number_format ($view_honor['tunjangan_jabatan'],0,",",".")?></font></td>
		<td align="left" width="160px">&nbsp;</td>
		<td align="left"><font face="Arial" size="2">Cicilan Pinjaman    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"> <?php echo number_format ($view_honor['potongan_cicilan'],0,",",".")?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Tunjangan Masa Kerja    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"><?php echo number_format ($view_honor['tunjangan_masa_kerja'],0,",",".")?></font></td>
		<td align="left" width="160px">&nbsp;</td>
		<td align="left"><font face="Arial" size="2">Asuransi    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"> <?php echo number_format ($view_honor['potongan_asuransi'],0,",",".")?></font></td>
	</tr>
	<tr>
		<td align="left" width="150px"><font face="Arial" size="2">Insentif Kehadiran     </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"><?php echo number_format ($view_honor['insentif_kehadiran'],0,",",".")?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Lain-lain/Tugas Tambah    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"><?php echo number_format ($view_honor['lain_lain'],0,",",".")?></font></td>
	</tr>
	<tr>
		<td align="left"><font face="Arial" size="2">Tunjangan Kesehatan    </font></td>
		<td align="left">:</td>
		<td align="right"><font face="Arial" size="2"><?php echo number_format ($view_honor['tunjangan_kesehatan'],0,",",".")?></font></td>
	</tr>
	</table>
</div><br/>
<?php
	$total_terima = $view_honor['gaji_pokok'] + $view_honor['tunjangan_jabatan'] + $view_honor['tunjangan_masa_kerja'] + $view_honor['insentif_kehadiran'] + $view_honor['lain_lain'] + $view_honor['tunjangan_kesehatan'];
	$total_potong = $view_honor['potongan_kehadiran'] + $view_honor['potongan_cicilan'] + $view_honor['potongan_asuransi'];
	$total_akhir  = $total_terima - $total_potong;
	print("<table width=100% border=1 class=table-common2>
		<tr>
		    <td align='left' width='90px'>&nbsp;&nbsp;&nbsp; Total Penerimaan</td>
			<td align='right' width='90px'>".number_format ($total_terima,0,",",".")." </td>
			<td align='left' width='220px'>&nbsp;</td>
			<td align='left' width='120px'>Total Potongan</td>
			<td align='right' width='50px'>".number_format ($total_potong,0,",",".")."</td>
				");
    	print("</tr>");
	print("</table>");	
	
	print("<table border=0>
		<tr>
		    <td align='left' width='210px'><b>TOTAL HONOR BULAN INI</b></td>
			<td align='right' width='120px'><b>".number_format ($total_akhir,0,",",".")."</b> </td>
			<td align='left' width='700px'> &nbsp;(".ucwords(''.Terbilang($total_akhir).'')." Rupiah )</td>");				
    	print("</tr>");
	print("</table>");	
	//<img src="../image/ttdyayasan.png" width="100" height="100">
?> 
	<br/>
	<div style="float:right;margin-right:40;"><?php echo "Bogor, $tanggal";?><br/>
	Mengetahui<br/>Pimpinan Yayasan Al-Yasmin<br/>
	<center><img src="../image/ttdyayasan.png" width="100" height="100"></center>H. Mansur Abdullah, S.Ag<br/>NIY. 19720611.200601.1.001
	</div>
</div>
	<?php } ?>
</body>
</html>