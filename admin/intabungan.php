<?php
	include "header.php";
	include "fungsi_indotgl.php";
	$nis=$_GET['nis'];
	
	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_array($hasil_siswa);
	
	$show_j="SELECT * FROM kelas WHERE id_kelas='$view_siswa[2]'";
	$hasil_j=mysqli_query($koneksi, $show_j);
	$view_j=mysqli_fetch_array($hasil_j);
	
	$show_t="SELECT * FROM tabungan WHERE nis='$nis' order by id_tabung desc";
	$hasil_t=mysqli_query($koneksi, $show_t);
	$view_t=mysqli_fetch_array($hasil_t);
	$cekhasil=mysqli_num_rows($hasil_t);
	if($cekhasil > 0)
	{
		$show_s="SELECT * FROM saldo WHERE nis='$nis'";
		$hasil_s=mysqli_query($koneksi, $show_s);
		$view_s=mysqli_fetch_array($hasil_s);
		$saldolama = $view_s["saldo"];
	}
	else
	{
		$add="INSERT INTO saldo (nis,saldo) VALUES ('$nis','0')";
		mysqli_query($koneksi, $add);
		$saldolama = 0;
	}
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM TABUNGAN</h1>
	  <form name="form1" method="post" action="">
	  <table border="0" class="table-form">
        <tr>
		<td>NIS</td>
          <td><input name="nis" type="hidden" readonly id="nis" value="<?php echo "$view_siswa[0]";?>"/><?php echo "$view_siswa[0]";?></td>
          </td>
        </tr>
		<tr>
		<td>Nama Siswa</td>
          <td><?php echo "$view_siswa[1]";?></td>
          </td>
        </tr>
		<tr>
		<td>Jenjang</td>
          <td><input type="hidden" name="jenjang" value="<?php echo "$view_j[0]";?>"/><?php echo "$view_j[1]";?></td>
          </td>
        </tr>
		<tr>
          <td>Saldo Saat Ini</td>
          <td><input type="hidden" name="saldo" value="<?=$saldolama?>" /><?php echo "Rp. ".number_format ($saldolama,2,",","."); ?></td>
        </tr> 
		<tr>
          <td>Kelas</td>
          <td>
		  <select name="kelas" required>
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
          <td>Jenis Transaksi</td>
          <td>
		  <select name="jenis"required>
			<?php
				if($cekhasil > 0)
				{
					echo "<option value='setor'>Setor</option>
						  <option value='tarik'>Tarik</option>";
				}
				else
				{
					echo "<option value='setor'>Setor</option>";
				}
			?>
          </select>
		  </td>
		</tr>
		<tr>
		<td>Nominal</td>
          <td><input name="nominal" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" required /></td>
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
	  <a href="tabungan.php"><input type="submit" value="Batal" class="button" /></a>  
	  
	<?php
		if (isset($_POST['Submit'])) {
			$show_tahunk="SELECT tahun_ajar FROM kelas_siswa where nis='$nis' and nama_kelas ='$_POST[kelas]'";
			$hasil_tahunk=mysqli_query($koneksi, $show_tahunk);
			$tahunk=mysqli_fetch_array($hasil_tahunk);

			$nis=$_POST['nis'];
			$jenjang=$_POST['jenjang'];
			$saldo=$_POST['saldo'];
			$kelas=$_POST['kelas'];
			$tahun=$tahunk['tahun_ajar'];
			$jenis=$_POST['jenis'];
			$nominal=$_POST['nominal'];
			$tanggal=$_POST['tanggal'];
			$ketbul=explode('-',$tanggal);
			$ggg=$ketbul[1];
			$tglg=$ketbul[2];
			
			$cekct="select * from tabungan where nis='$nis' and tanggal='$tanggal'"; 
			$adact=mysqli_query($koneksi, $cekct); 
			$ct=mysqli_num_rows($adact);
			if($ct > 0)
			{
				echo "<script>alert('Tanggal Transaksi Sudah Ada !');window.location = 'intabungan.php?nis=$nis'</script>";
				exit();
			}
			else
			{
				
			if($ggg == 1)
			{
				$bulan = "007G";
			}
			elseif($ggg == 2)
			{
				$bulan = "008H";
			}
			elseif($ggg == 3)
			{
				$bulan = "009I";
			}
			elseif($ggg == 4)
			{
				$bulan = "010J";
			}
			elseif($ggg == 5)
			{
				$bulan = "011K";
			}
			elseif($ggg == 6)
			{
				$bulan = "012L";
			}
			elseif($ggg == 7)
			{
				$bulan = "001A";
			}
			elseif($ggg == 8)
			{
				$bulan = "002B";
			}
			elseif($ggg == 9)
			{
				$bulan = "003C";
			}
			elseif($ggg == 10)
			{
				$bulan = "004D";
			}
			elseif($ggg == 11)
			{
				$bulan = "005E";
			}
			elseif($ggg == 12)
			{
				$bulan = "006F";
			}
			
			if($jenis == "setor")
			{
				$saldobaru = $saldo + $nominal;
			}
			else
			{
				if($nominal > $saldo)
				{
					echo "<script>alert('Saldo Tidak Cukup !');window.location = 'intabungan.php?nis=$nis'</script>";
					exit();
				}
				$saldobaru = $saldo - $nominal;
			}
			$edit_saldo="UPDATE saldo SET saldo='$saldobaru' WHERE nis='$nis'";
			mysqli_query($koneksi, $edit_saldo);
			
			$add="INSERT INTO tabungan (nis,nominal,jenis_transaksi,id_kelas,tgl,id_bulan,id_tahun,id_pegawai,id_jenjang,tanggal,saldo) VALUES 
										('$nis','$nominal','$jenis','$kelas','$tglg','$bulan','$tahun','$_SESSION[idguru]','$jenjang','$tanggal','$saldobaru')";
			mysqli_query($koneksi, $add);
			$show_s="SELECT * from tahun_ajaran WHERE id_tahun='$tahun'";
			$hasil_s=mysqli_query($koneksi, $show_s);
			$view_s=mysqli_fetch_array($hasil_s);
			$add_audit="INSERT INTO audit( id_guru,
												waktu,
												tanggal,
												aktifitas) 
										VALUES('$_SESSION[idguru]',
											   '$jam_sekarang',
											   '$tgl_sekarang',
											   '$jenis Tabungan, NIS : $nis, Ket : $kelas, $jenjang, $nominal, $tanggal')";	
			mysqli_query($koneksi, $add_audit);
			echo "<script>window.location = 'intabungan.php?nis=$nis'</script>";
			exit();
			}
		}	
		
		print("<table border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >Jenis Transaksi</th>
			<th >Nominal</th>
			<th >Saldo</th>
			<th >Kelas</th>
			<th >Tahun Ajaran</th>
			<th >Tanggal</th>
			<th >Petugas</th>");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging2;
		$batas  = 20;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
		$show_tabung="SELECT *, tabungan.id_kelas as kelastab FROM tabungan 
		INNER JOIN siswa ON siswa.nis = tabungan.nis 
		where tabungan.nis='$nis' order by id_tabung desc LIMIT $posisi, $batas";
		
		$hasil_tabung=mysqli_query($koneksi, $show_tabung);
		while($view_tabung=mysqli_fetch_array($hasil_tabung)){
			$sql_user2 = "select * from login where id_guru='$view_tabung[id_pegawai]'";
			$hasil_user2 = mysqli_query($koneksi, $sql_user2);
			$pilih_user2=mysqli_fetch_array($hasil_user2);
			$petugas  = substr($pilih_user2['nama_guru'],0,10);
			$tgl      = tgl_indo($view_tabung['tanggal']);
			$show_thn ="SELECT * FROM tahun_ajaran where id_tahun ='$view_tabung[id_tahun]'";
		    $hasil_thn=mysqli_query($koneksi, $show_thn);
		    $tahn=mysqli_fetch_array($hasil_thn);
			
			$show_kls="SELECT * FROM kelas where id_kelas ='$view_tabung[id_kelas]'";
		    $hasil_kls=mysqli_query($koneksi, $show_kls);
		    $kelas1=mysqli_fetch_array($hasil_kls);
			print("<tr>
				<td><center>$no</center></td>
				<td><center>$view_tabung[jenis_transaksi]</center></td>
				<td align=center>Rp. ".number_format ($view_tabung['nominal'],2,",",".")."</td>
				<td align=center>Rp. ".number_format ($view_tabung['saldo'],2,",",".")."</td>
				<td align=center>$view_tabung[kelastab]</td>
				<td align=center>$tahn[tahun_ajaran]</td>
				<td align=center>$tgl</td>
				<td align=center>$petugas</td>");
			print("<td class=table-common-links>
			    <a href=javascript:KonfirmasiHapus('deletetabung.php?idn=$view_tabung[id_tabung]&nis=$nis&id=')>Delete</a>
				</td>
  		</tr>");
			
			$no++;
		}
		print("</table>");		
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM tabungan 
		INNER JOIN siswa ON siswa.nis = tabungan.nis 
		where tabungan.nis='$nis'"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		?>
    </div>
</div>

<?php
	include "menu.php";
?>