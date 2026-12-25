<?php
	//error_reporting(0);
	session_start();
	include "library.php";
	$idn=$_GET['nis'];
	$username=$_SESSION['username'];
	if (!isset($_SESSION['username'])){
		header("Location:./login.php?msg=Silahkan Login Dahulu");
	}
	include "connect.php";
	
	$sql_user = "select * from login where user='$username'";
	$hasil_user = mysqli_query($koneksi, $sql_user);
	$pilih_user=mysqli_fetch_array($hasil_user);
	include "fungsi_indotgl.php";
	
	$tgls = tgl_indo($tgl_sekarang);
	
?>
<html>
    <head>
        <title>Bukti Pembayaran</title>
        <link href="admin3.css" rel="stylesheet" type="text/css"/>
        <link href="rule_paper.css" rel="stylesheet" type="text/css"/>
        <script type="text/javascript">
            <!-- Begin
            window.print();
            // End -->
        </script>
    </head>
    
    <body OnLoad="printPage();">
        <div>
            <center>
                <img src="../image1/Logo.png" width="30px" height="auto" /> <br/>
                SATUAN PENDIDIKAN IBNU AQIL<br/>
                <span class="id_sekolah">
                    Jl. Raya Laladon No. 256<br/>
                    Ciomas - Bogor<br/>
                    Telp. 0251 - 8632041<br/>
                </span>
            <hr size="2" noshade >
            Bukti Pembayaran
            <hr size="2" noshade>
            </center>
        </div>
        <?php
		$show_nilai="SELECT * FROM stor 
									INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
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
		$klas="SELECT * from kelas_siswa where nis='$idn' order by nama_kelas desc";
		$hasilkls=mysqli_query($koneksi, $klas);
		$datakls=mysqli_fetch_array($hasilkls);
		$jj="SELECT * from kelas where id_kelas='$view_nilai[id_kelas]'";
		$hasiljj=mysqli_query($koneksi, $jj);
		$datajen=mysqli_fetch_array($hasiljj);
	?>
        <table class="table-id">
            <tr>
                <td width="50px">NIS</td>
                <td width="10px"><b>:</b></td>
                <td><?php echo"$view_nilai[nis]"; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><b>:</b></td>
                <td><?php echo"$view_nilai[nama]"; ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><b>:</b></td>
                <td><?php echo"$datajen[kelas] <label> ( $datakls[nama_kelas] )</label>"; ?></td>
            </tr>
        </table>
        <hr class="dash">
        <?php
	print("<table class='table-data' border='0.5'>
		<tr>
		    <th width='70px'>Jenis</th>
			<th width='130px'>Ket.</th>
			<th width='100px'>Nominal</th>
				");
    	print("</tr> <tr> <th colspan='3'> <hr class='dash'> </th> </tr>");
		
		$show_tahunbeda="SELECT * from stor INNER JOIN tahun_ajaran ON tahun_ajaran.id_tahun = stor.id_tahun where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' GROUP by stor.id_tahun";
		$hasil_tahunbeda=mysqli_query($koneksi, $show_tahunbeda);
		$totalspp = 0;
		while($view_tahunbeda=mysqli_fetch_array($hasil_tahunbeda)){
			unset($buah);
			$show_nilaibulan="SELECT * FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' and stor.id_tahun='$view_tahunbeda[id_tahun]'";
			$hasil_nilaibulan=mysqli_query($koneksi, $show_nilaibulan);
			while($view_nilaibulan=mysqli_fetch_array($hasil_nilaibulan)){
				$buah[] = $view_nilaibulan['bulan']; 
			}
			
			$show_nilai2="SELECT *,SUM(bln) as kelase,SUM(bayar) as total FROM stor inner join bulan on bulan.id_bulan=stor.id_bulan 
						  where stor.nis='$idn' and tglupdate = '".$tgl_sekarang."' and stor.jenis='SPP' and stor.id_tahun='$view_tahunbeda[id_tahun]'";
			$hasil_nilai2=mysqli_query($koneksi, $show_nilai2);
			while($view_nilai=mysqli_fetch_array($hasil_nilai2)){
			print("<tr>
					<td valign='top'>SPP</td>
					<td valign='top'>");
					$no = 1;
					for($i=0;$i<count($buah);$i++)
					{ 
						echo "$no. ".$buah[$i]."<br/>";
						$no++;
					}
					
					echo" <br/> T.A. $view_tahunbeda[tahun_ajaran]</td>
					<td valign='top' align='right'>Rp. ".number_format ($view_nilai['total'],2,",",".")."</b></td>
				";
				$totalspp = $totalspp + $view_nilai['total'];
			}
			print("</tr>");
			
		}
				
		$show_nilai2="SELECT * FROM stor INNER JOIN siswa ON siswa.nis=stor.nis 
									INNER JOIN tahun_ajaran ON tahun_ajaran.id_tahun=stor.id_tahun 
									INNER JOIN kelas ON kelas.id_kelas = stor.id_kelas where stor.jenis!='SPP' and stor.nis='$idn' and tglupdate = '".$tgl_sekarang."'";
		$hasil_nilai2=mysqli_query($koneksi, $show_nilai2);
		while($view_nilai=mysqli_fetch_array($hasil_nilai2)){
			$jenisba = "select * from jenis_bayar where id='$view_nilai[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisba);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jenist=$pilih_jenis['nama'];
			
			$keterangan = $view_nilai['keterangan'];
			
				$keterangan = $view_nilai['keterangan']." <br/> T.A. ".$view_nilai['tahun_ajaran'];
			
			print("<tr>
					<td valign='top'>$jenist</td>
					<td valign='top'>$keterangan</td>
					<td valign='top' align='right'>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</b></td>
					");
			print("</tr>");
			$totalspp = $totalspp + $view_nilai['bayar'];
		}
		echo"<tr>
						<td colspan='2' align='right'>Total</td>
						<td align='right' valign='center'>Rp. ".number_format ($totalspp,2,",",".")."</b></td>
					 </tr>";
		print("</table>");		
?>   
<div class="ttd">
            <center>
                Petugas <br/><br/><br/><br/>
                
                <?php echo "$pilih_user2[nama_guru]"; ?>
            </center>
        </div>
        <label class="tgl"><?php echo"$hari_ini, $tgl";?></label>
</body>
</html>		
	