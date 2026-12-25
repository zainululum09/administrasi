<?php
	error_reporting(0);
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$show_j="SELECT * FROM kelas WHERE id_kelas='$view_siswa[2]'";
	$hasil_j=mysqli_query($koneksi, $show_j);
	$view_j=mysqli_fetch_array($hasil_j);
	//echo($nis=$view_siswa[nis]);
	//echo ($view_siswa[semester]);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM PEMBAYARAN LAIN</h1>
	  <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
		<td>NIS</td>
          <td><input name="nis" type="hidden" readonly id="nis" value="<?php echo "$view_siswa[0]";?>"/><?php echo "$view_siswa[0]";?></td>
          </td>
        </tr>
		<tr>
		<td>Nama Siswa</td>
          <td><input type="hidden" readonly value="<?php echo "$view_siswa[1]";?>"/><?php echo "$view_siswa[1]";?></td>
          </td>
        </tr>
		<tr>
		<td>Jenjang</td>
          <td><input type="hidden" readonly value="<?php echo "$view_j[1]";?>"/><?php echo "$view_j[1]";?></td>
          </td>
        </tr>
		<tr>
          <td>Kelas</td>
          <td>
		  <select name="ket_kelas" required>
		  <option value="">--Pilih--</option>
		  <?php
		  $show_bulan="SELECT * FROM kelas_siswa where nis='$view_siswa[0]' and nama_kelas not like '%alumni%' and nama_kelas not like '%mutasi%' order by nama_kelas asc";
		  $hasil_bulan=mysqli_query($koneksi, $show_bulan);
		  while($bul=mysqli_fetch_row($hasil_bulan)){
		  	$show_tahunb="SELECT * FROM tahun_ajaran where id_tahun='$bul[2]'";
			$hasil_tahunb=mysqli_query($koneksi, $show_tahunb);
			$tahunb=mysqli_fetch_array($hasil_tahunb);
		  ?>
		  <option value="<?php print($bul[3]);?>" selected
			<?php
			print(">$bul[3] ($tahunb[tahun_ajaran])</option>");
			}
			?>
          </select>
		  </td>
		</tr>
		<tr>
          <td>Jenis Pembayaran</td>
          <td>
		  <select name="jenis" required>
		  <?php
		  $show_bulan="SELECT * FROM jenis_bayar";
		  $hasil_bulan=mysqli_query($koneksi, $show_bulan);
		  while($bul=mysqli_fetch_row($hasil_bulan)){
		  ?>
		  <option value="<?php print($bul[0]);?>"
			<?php
			print(">$bul[1]</option>");
			}
			?>
          </select>
		  </td>
		</tr>
		<tr>
          <td>Nominal</td>
          <td><input name="bayar" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" id="bayar" /></td>
        </tr> 
		<tr>
          <td>Keterangan</td>
          <td>
			<textarea name="ket" rows="3" cols="22"></textarea>
		  </td>
        </tr>
        <tr>
		<td>Tanggal</td>
          <td><input name="tanggal" type="date" required value="<?php print($tgl_sekarang);?>"/></td>
          </td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>
        </tr>
		
      </table>      
      
      </form>
	  <a href="transaksi-lain.php"><input type="submit" value="Batal" class="button" /></a>
	 <!-- <a href="cetaknilaitday.php?nis=<?php echo $nis; ?>" target="_blank"><input type="submit" value="Cetak Bukti Pembayaran Hari Ini" class="button" /></a> -->
	 <a href="cetak_kwitansi_hari.php?nis=<?php echo $nis; ?>" target="_blank"><input type="submit" value="Cetak Bukti Pembayaran Hari Ini" class="button" /></a>
	  <a href="nilai.php?nis=<?php echo $nis."_".$view_siswa[3]; ?>" ><input type="submit" value="Ke Pembayaran SPP" class="button" /></a>  
	<?php
		//if(isset($bayar,$jenis)){
		if (isset($_POST['Submit'])) {
			$show_tahunk="SELECT tahun_ajar FROM kelas_siswa where nis='$nis' and nama_kelas ='$_POST[ket_kelas]'";
			$hasil_tahunk=mysqli_query($koneksi, $show_tahunk);
			$tahunk=mysqli_fetch_array($hasil_tahunk);
			$tahun=$tahunk['tahun_ajar'];
			
			$jenis=$_POST['jenis'];
			$bayar=$_POST['bayar'];
			$ket=$_POST['ket'];
			
			$bulan=$_POST['bulan'];
			$minggu=$_POST['minggu'];
			$jemputan=$_POST['jemputan'];
			$tanggal=$_POST['tanggal'];
			//$tanggal='2017-07-03';
			
			$cekdata="select * from stor where nis='$nis' and jenis='$jenis'"; 
			$ada=mysqli_query($koneksi, $cekdata); 
			$to=mysqli_num_rows($ada);
			$tot = $to+1;
			
			$add="INSERT INTO stor (id_bayar,bayar,bln,nis,id_kelas,tglupdate,id_tahun,keterangan,jenis,id_guru,ket_kelas) VALUES ('$nis-$jenis-$tot','$bayar','0','$nis','$view_j[0]','$tanggal','$tahun','$ket','$jenis','$pilih_user[id_guru]','$_POST[ket_kelas]')";
			
			mysqli_query($koneksi, $add) or die("Data sudah ada <br> <input type='button' value='Back' onclick='self.history.back();'>");
			$show_s="SELECT * from jenis_bayar WHERE id='$jenis'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
			$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   'Tambah Pembayaran $view_s[nama], NIS : $nis, Ket : Rp. ".number_format ($bayar,2,",",".").", $_POST[ket_kelas], $ket')";	
			mysqli_query($koneksi, $add_audit);
			echo "<p/><h3>Berhasil di Simpan.</h3>"; 
		}	
		
		print("<table border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >ID Bayar</th>
			<th >Kelas</th>
			<th >Jenis Bayar</th>
			<th >Tahun</th>
			<th >Nominal</th>
			<th >Tanggal Bayar</th>
			<th >Keterangan</th>
			<th >Petugas</th>");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging2;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_nilai="SELECT * FROM stor where nis='$nis' and jenis !='spp' order by tglupdate desc LIMIT $posisi, $batas";
		$hasil_nilai=mysqli_query($koneksi, $show_nilai);
		while($view_nilai=mysqli_fetch_array($hasil_nilai)){
			$sql_user2 = "select * from login where id_guru='$view_nilai[id_guru]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			
			$tgl = tgl_indo($view_nilai['tglupdate']);
			
			$jenisb = "select * from jenis_bayar where id='$view_nilai[jenis]'";
			$hasil_jenis = mysqli_query($koneksi, $jenisb);
			$pilih_jenis=mysqli_fetch_array($hasil_jenis);
			$jen=$pilih_jenis['nama'];
			
			$show_thn ="SELECT * FROM tahun_ajaran where id_tahun ='$view_nilai[id_tahun]'";
		    $hasil_thn=mysqli_query($koneksi, $show_thn);
		    $tahn=mysqli_fetch_array($hasil_thn);
			
			
			if(empty($view_nilai["keterangan"]))
			{
				$ket_baru = "-";
			}
			else
			{
				$ket_baru = $view_nilai["keterangan"];
			}
			print("<tr>
				<td><center>$no</center></td>
				<td align=center>$view_nilai[0]</td>
				<td align=center>$view_nilai[ket_kelas]</td>
				<td align=center>$jen</td>
				<td align=center>$tahn[tahun_ajaran]</td>
				<td>Rp. ".number_format ($view_nilai['bayar'],2,",",".")."</td>
				<td>$tgl</td>
				<td align=center>$ket_baru</td>
				<td>$petugas</td>");
				
					print("
						<td class=table-common-links><a href=editnilai2.php?id=$view_nilai[id_bayar]>Edit</a>
						<a href=javascript:KonfirmasiHapus('deletenilai2.php?idn=$view_nilai[id_bayar]&nis=')>Delete</a>
						".//<a href=cetaknilai2.php?idn=$view_nilai[id_bayar] target=_blank>Cetak</a></td>
						"<a href=cetak_kwitansi2.php?idn=$view_nilai[id_bayar] target=_blank>Cetak</a></td>
					</tr>");
				
				$no++;
		}
		print("</table>");		
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM stor where nis='$nis' and jenis !='spp'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>

<?php
	include "menu.php";
	
	
?>