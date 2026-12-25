<?php
	//error_reporting(0);
	session_start();
	include "library.php";
	//$idn=$_GET['nis'];
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	include "fungsi_indotgl.php";
	$kelas=$_GET['kelas'];
	$tahun=$_GET['tahun'];
	$jenis=$_GET['jenis'];
	$tgls = tgl_indo($tgl_sekarang);
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
?>
<html>
<head>
<title>Pembayaran Lain</title>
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
	<center><h3>LAPORAN PEMBAYARAN LAIN</h3></center>
	<div style="float:right"><?php echo"Per Tanggal : $tgls";?>
	</div>
	  <br/>
	  
	<?php  
	$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$tahun'";
	$hasil_tahun=mysqli_query($koneksi, $show_tahun);
	$view_tahun=mysqli_fetch_array($hasil_tahun);
	$show_jenis="SELECT * FROM jenis_bayar where id='$jenis'";
	$hasil_jenis=mysqli_query($koneksi, $show_jenis);
	$view_jenis=mysqli_fetch_array($hasil_jenis);
	//HEADER
	if($kelas == "ALL")
	{
		if($jenis != "ALL")
		{
			echo "$view_jenis[nama] | ";
		}
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran]<br/>";	
		
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' group by nama_kelas order by nama_kelas asc";
	}
	else
	{
		if($jenis != "ALL")
		{
			echo "$view_jenis[nama] | ";
		}
		echo "Tahun Ajaran : $view_tahun[tahun_ajaran] | Kelas : $kelas<br/>";	
		$show_grup="SELECT * FROM kelas_siswa where tahun_ajar='$tahun' and nama_kelas='$kelas' group by nama_kelas order by nama_kelas asc";
	}
	//HEADER TABEL
	$hasil_grup=mysqli_query($koneksi, $show_grup);
	print("<table width=100% border=1 class=table-common>");
	if($jenis == "ALL")
	{
  		print("<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Buku</th>
			<th >Daftar Ulang</th>
			<th >Keg. Akhir Tahun</th>
			<th >Manasik Haji</th>
			<th >Praktikum</th>
			<th >PAS</th>
			<th >Raport</th>
			<th >Seragam</th>
			<th >SPP Santri</th>
			<th >Study Tour</th>
			<th >UKK</th>
			<th >Uang Pangkal</th>
			<th >total</th>
			");
		print("</tr>");
	}
	else
	{
		print("<tr>
    		<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >$view_jenis[nama]</th>
			");
		print("</tr>");
	}
	// ISI SESUAI JENIS BAYAR
	if($jenis == "ALL")
	{
		$totalallall = 0;
		while($view_grup=mysqli_fetch_array($hasil_grup)){
			if($kelas == "ALL")
			{
				print("<tr>");
					echo "<td colspan='2'><center><b>$view_grup[nama_kelas]</b></center></td>
					<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>";
				print("</tr>");
			}
			else
			{
			}
			
			$no = 1;
			$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$view_grup[nama_kelas]' and tahun_ajar='$tahun' order by nama asc";
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$totalall = 0;
			$total = 0;
			while($view_siswa=mysqli_fetch_array($hasil_siswa)){
				$tglupdate = "SELECT * FROM stor WHERE jenis = '$jenis' and ket_kelas = '$kelas'";
				$hasil_tgl = mysqli_query($koneksi, $tglupdate);
				$view_tgl = mysqli_fetch_array($hasil_tgl);
				
				$bk="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='BK' and id_tahun='$tahun'";
				$hasil_bk=mysqli_query($koneksi, $bk);
				$view_bk=mysqli_fetch_array($hasil_bk);
				$du="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='DU' and id_tahun='$tahun'";
				$hasil_du=mysqli_query($koneksi, $du);
				$view_du=mysqli_fetch_array($hasil_du);
				$ka="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='KA' and id_tahun='$tahun'";
				$hasil_ka=mysqli_query($koneksi, $ka);
				$view_ka=mysqli_fetch_array($hasil_ka);
				$mh="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='MH' and id_tahun='$tahun'";
				$hasil_mh=mysqli_query($koneksi, $mh);
				$view_mh=mysqli_fetch_array($hasil_mh);
				$pk="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='PK' and id_tahun='$tahun'";
				$hasil_pk=mysqli_query($koneksi, $pk);
				$view_pk=mysqli_fetch_array($hasil_pk);
				$ps="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='PS' and id_tahun='$tahun'";
				$hasil_ps=mysqli_query($koneksi, $ps);
				$view_ps=mysqli_fetch_array($hasil_ps);
				$rp="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='RP' and id_tahun='$tahun'";
				$hasil_rp=mysqli_query($koneksi, $rp);
				$view_rp=mysqli_fetch_array($hasil_rp);
				$sr="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='SR' and id_tahun='$tahun'";
				$hasil_sr=mysqli_query($koneksi, $sr);
				$view_sr=mysqli_fetch_array($hasil_sr);
				$ss="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='SS' and id_tahun='$tahun'";
				$hasil_ss=mysqli_query($koneksi, $ss);
				$view_ss=mysqli_fetch_array($hasil_ss);
				$st="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='ST' and id_tahun='$tahun'";
				$hasil_st=mysqli_query($koneksi, $st);
				$view_st=mysqli_fetch_array($hasil_st);
				$uk="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='UK' and id_tahun='$tahun'";
				$hasil_uk=mysqli_query($koneksi, $uk);
				$view_uk=mysqli_fetch_array($hasil_uk);
				$up="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='UP' and id_tahun='$tahun'";
				$hasil_up=mysqli_query($koneksi, $up);
				$view_up=mysqli_fetch_array($hasil_up);
				
				$total=$view_bk['totsem']+$view_du['totsem']+$view_ka['totsem']+$view_mh['totsem']+$view_pk['totsem']+$view_ps['totsem']+$view_rp['totsem']+$view_sr['totsem']+$view_ss['totsem']+$view_st['totsem']+$view_uk['totsem']+$view_up['totsem'];
				$totalall=$totalall+$total;
				print("<tr>
					<td><center>$no</center></td>
					<td><center>$view_siswa[nis]</a></center></td>
					<td>$view_siswa[nama]</td>
					<td><center>".number_format ($view_bk['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_du['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_ka['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_mh['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_pk['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_ps['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_rp['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_sr['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_ss['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_st['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_uk['totsem'],0,",",".")."</center></td>
					<td><center>".number_format ($view_up['totsem'],0,",",".")."</center></td>
					<td>".number_format ($total,0,",",".")."</td>
					</tr>");
					
				$no++;
			}
			print("<tr>");
				echo "<td colspan='15'>Total Pembayaran Lain Kelas</td>
				<td><b>".number_format ($totalall,0,",",".")."</b></td>";
			print("</tr>");
			$totalallall=$totalallall+$totalall;
		}
		if($kelas == "ALL")
		{
			print("<tr>");
				echo "<td colspan='15'>Total Pembayaran Lain Keseluruhan</td>
				<td><b>".number_format ($totalallall,0,",",".")."</b></td>";
			print("</tr>");
		}
		else
		{
			
		}
	}
	else
	{
		$totalallall = 0;
		while($view_grup=mysqli_fetch_array($hasil_grup)){
			if($kelas == "ALL")
			{
				print("<tr>");
					echo "<td colspan='2'><center><b>$view_grup[nama_kelas]</b></center></td><td></td><td></td>";
				print("</tr>");
			}
			else
			{
			}
			
			$no = 1;
			$show_siswa="SELECT * FROM kelas_siswa INNER JOIN siswa ON siswa.nis=kelas_siswa.nis where nama_kelas = '$view_grup[nama_kelas]' and tahun_ajar='$tahun' order by nama asc";
			$hasil_siswa=mysqli_query($koneksi, $show_siswa);
			$totalall = 0;
			$total = 0;
			while($view_siswa=mysqli_fetch_array($hasil_siswa)){
				
				$elsething="SELECT *,sum(bayar) as totsem FROM stor where ket_kelas = '$view_siswa[nama_kelas]' and nis='$view_siswa[nis]' and jenis='$jenis' and id_tahun='$tahun'";
				$hasil_elsething=mysqli_query($koneksi, $elsething);
				$view_elsething=mysqli_fetch_array($hasil_elsething);
				
				$total=$view_elsething['totsem'];
				$totalall=$totalall+$total;
				print("<tr>
					<td><center>$no</center></td>
					<td><center>$view_siswa[nis]</a></center></td>
					<td>$view_siswa[nama]</td>
					<td>".number_format ($view_elsething["totsem"],0,",",".")."</td>
					</tr>");
					
				$no++;
			}
			print("<tr>");
				echo "<td colspan='3'>Total Pembayaran $view_jenis[nama] Kelas</td>
				<td><b>".number_format ($totalall,0,",",".")."</b></td>";
			print("</tr>");
			$totalallall=$totalallall+$totalall;
		}
		if($kelas == "ALL")
		{
			print("<tr>");
				echo "<td colspan='3'>Total Pembayaran $view_jenis[nama] Keseluruhan</td>
				<td><b>".number_format ($totalallall,0,",",".")."</b></td>";
			print("</tr>");
		}
		else
		{
			
		}
	}
	
 	print("</table>");
		//echo $totalall;
		
	?>
	
<div style="float:right; margin-right:70px">
<br/><br/><center> Petugas</center>
</div> 
</body>
</html>	