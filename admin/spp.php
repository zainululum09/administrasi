<?php
	include "connect.php";
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	$show_siswa="SELECT * FROM siswa INNER JOIN kelas ON kelas.id_kelas = siswa.id_kelas  WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
?>
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	<h1> INFO PEMBAYARAN SPP</h1>
	<table border="0" class="table-form">
        <tr>
          <td>NIS</td>
          <td>: <?php print($view_siswa['nis']);?></td>
        </tr>
		<tr>
          <td>Jenjang</td>
          <td>: <?php print($view_siswa['kelas']);?></td>
        </tr>
		<tr>
          <td>Nama</td>
          <td>: <?php print($view_siswa['nama']);?></td>
        </tr>
		
      </table> 
	
		<?php
		print("<table width=700 border=1 class=table-common>
  		<tr>
    		<th >No.</th>
			<th >Bulan</th>
			<th >Bayar</th>
			<th >Semester</th>
			<th >Tahun Ajaran</th>
			<th >Tanggal Bayar</th>
			<th >Petugas</th>");
		print("</tr>");
		$p      = new Paging2;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
 		$show_nilai="SELECT * FROM stor 
		INNER JOIN siswa ON siswa.nis = stor.nis 
		INNER JOIN bulan ON bulan.id_bulan = stor.id_bulan 
		where stor.nis='$nis' order by no desc LIMIT $posisi,$batas";
			
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			$tgl      = tgl_indo($view_nilai['tglupdate']);
			$show_thn ="SELECT * FROM tahun_ajaran where id_tahun ='$view_nilai[id_tahun]'";
		    $hasil_thn=mysqli_query($koneksi, $show_thn);
		    $tahn=mysqli_fetch_array($hasil_thn);
			
			$show_kls="SELECT * FROM kelas where id_kelas ='$view_nilai[id_kelas]'";
		    $hasil_kls=mysqli_query($koneksi, $show_kls);
		    $kelas1=mysqli_fetch_array($hasil_kls);
			print("<tr>
				<td><center>$no</center></td>
				<td>$view_nilai[bulan]</td>
				<td align=center>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</td>
				<td align=center>$view_nilai[keterangan]</td>
				<td align=center>$tahn[tahun_ajaran]</td>
				<td align=center>$tgl</td>
				<td align=center>$petugas</td>");
			print("</tr>");
			
			$no++;
		}
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM stor 
		INNER JOIN siswa ON siswa.nis = stor.nis 
		INNER JOIN bulan ON bulan.id_bulan = stor.id_bulan 
		where stor.nis='$nis'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>    
		</div>
	</div>
<?php
	include "menu.php";
?>