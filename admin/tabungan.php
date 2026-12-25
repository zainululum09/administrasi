<?php
	include "connect.php";
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>TABUNGAN</h1>
	<p>
	<div class="subcontent-element2">
		<p><strong>CARI:</strong><br>
		<form name="form1" action="" method="post" name="pencarian" id="pencarian">
		  <input type="text" name="search" id="search">
		  <input type="submit" name="submit" id="submit" value="CARI">
		</form>

		<?php
		if ((isset($_POST['submit'])) AND ($_POST['search'] <> "")) {
		  $search = $_POST['search'];
		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa WHERE nis LIKE '%$search%'") or die(mysqli_error($GLOBALS["___mysqli_ston"]));
		  //menampilkan jumlah hasil pencarian
		  $jumlah = mysqli_num_rows($sql); 
		  if ($jumlah > 0) {
			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';
		   
				while ($res=mysqli_fetch_array($sql)) {
				$nomor++; echo $nomor.'. ';
				echo "<a href=intabungan.php?nis=$res[nis]> $res[nis] = $res[nama] Klik Jika ingin transaksi <br></a>";
			  }
		  }
		  else {
		   // menampilkan pesan zero data
			echo 'Maaf, hasil pencarian tidak ditemukan.';
		  }
		} 
		else { echo 'Masukkan NIS-nya';}
	echo '</div>';
	?>
	<div class="subcontent-element2">
		<p><strong>CARI:</strong><br>
		<form name="form1" action="" method="post" name="pencarian" id="pencarian">
		  <input type="text" name="search2" id="search2">
		  <input type="submit" name="submit2" id="submit2" value="CARI">
		</form>

		<?php
		if ((isset($_POST['submit2'])) AND ($_POST['search2'] <> "")) {
		  $search2 = $_POST['search2'];
		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa WHERE nama LIKE '%$search2%'") or die(mysqli_error($GLOBALS["___mysqli_ston"]));
		  //menampilkan jumlah hasil pencarian
		  $jumlah = mysqli_num_rows($sql); 
		  if ($jumlah > 0) {
			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';
		   
				while ($res=mysqli_fetch_array($sql)) {
				$nomor++; echo $nomor.'. ';
				echo "<a href=intabungan.php?nis=$res[nis]> $res[nis] = $res[nama] Klik Jika ingin transaksi <br></a>";
			  }
		  }
		  else {
		   // menampilkan pesan zero data
			echo 'Maaf, hasil pencarian tidak ditemukan.';
		  }
		} 
		else { echo 'Masukkan Nama-nya';}
	echo '</div>';
	
		print("<table width=700 border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Jenjang</th>
			<th >Kelas</th>
			<th >Saldo</th>
			<th >Angkatan</th>");
    	print("</tr>");
		
		$p      = new Paging;
		$batas  = 50;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
 		$show_siswa="SELECT * FROM siswa order by nama asc LIMIT $posisi, $batas";
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$show_kelas1="SELECT * FROM kelas where id_kelas = '$view_siswa[id_kelas]'";
		    $hasil_kelas1=mysqli_query($koneksi, $show_kelas1);
		    $kelas1=mysqli_fetch_row($hasil_kelas1);
			
			$show_saldo="SELECT * FROM saldo where nis = '$view_siswa[nis]'";
		    $hasil_saldo=mysqli_query($koneksi, $show_saldo);
		    $saldo=mysqli_fetch_array($hasil_saldo);
		
			
			$show_kls="SELECT * FROM kelas_siswa where nis = '$view_siswa[nis]' order by no desc";
		    $hasil_kls=mysqli_query($koneksi, $show_kls);
		    $kls=mysqli_num_rows($hasil_kls);
			$kelassiswa=mysqli_fetch_array($hasil_kls);
			
			if($kls > 0)
			{
				$kelassis =  $kelassiswa['nama_kelas'];
			}
			else
			{
				$kelassis = '-';
			}
			
			print("<tr>
						<td><center>$no</center></td>
						<td><center><a href=intabungan.php?nis=$view_siswa[nis]>$view_siswa[0]</a></center></td>
						<td>$view_siswa[nama]</td>
						<td><center>$kelas1[1]</center></td>
						<td><center>$kelassis</center></td>
						<td>Rp. ".number_format ($saldo['saldo'],2,",",".")."</td>
						<td><center>$view_siswa[angkatan]</center></td>");
					
  		print("</tr>");
		$no++;
			}
		
		print("</table>");
		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa"));
		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);
		echo "<div id=paging>$linkHalaman</div><br>";
		
		?>    
		<hr/>
		<br/>
		
	<br/>
	<legend>
						<b>Laporan Tabungan</b>
					</legend>
				<form method="get" action="tabungankelas.php" id="form-login"name="form1">	
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					<tr>
					  <td width="33%">
							Kelas
						</td>
						<td width="3%">
							:
						</td>
					  <td width="50%">
					  <select name="kelas" id="kelas" required>
						<option value="ALL">ALL</option>
					  <?php
					  $show_tahun="SELECT nama_kelas FROM kelas_siswa where nama_kelas not like '%alumni%' and nama_kelas not like '%mutasi%' GROUP by nama_kelas order by nama_kelas asc";
					  $hasil_tahun=mysqli_query($koneksi, $show_tahun);
					  while($tah=mysqli_fetch_row($hasil_tahun)){
					  ?>
					  <option value="<?php print($tah[0]);?>"
						<?php
						print(">$tah[0]</option>");
						}
						?>
					  </select>
					  </td>
					</tr>
					<tr>
					  <td width="33%">
							Bulan
						</td>
						<td width="3%">
							:
						</td>
					  <td>
					  <select name="bulan" id="bulan" required>
					  <option value="">--Pilih--</option>
					  <?php
					  $show_bulan="SELECT * FROM bulan order by id_bulan asc";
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
					  <td width="33%">
							Tahun Ajaran
						</td>
						<td width="3%">
							:
						</td>
					  <td>
					  <select name="tahun" id="tahun">
					  <?php
					  $show_tahun="SELECT * FROM tahun_ajaran order by id_tahun desc";
					  $hasil_tahun=mysqli_query($koneksi, $show_tahun);
					  while($tah=mysqli_fetch_row($hasil_tahun)){
					  ?>
					  <option value="<?php print($tah[0]);?>"
						<?php
						print(">$tah[1]</option>");
						}
						?>
					  </select>
					  </td>
					</tr>
					<tr>
						<td><br/>
							<input type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
				<br/>
		
		</div>
	</div>
<?php
	include "menu.php";
?>
