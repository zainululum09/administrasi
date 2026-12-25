<?php
	include "connect.php";
	include "header.php";
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>PEMBAYARAN SPP</h1>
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
		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa WHERE nis LIKE '%$search%' order by nama asc") or die(mysqli_error($GLOBALS["___mysqli_ston"]));
		  //menampilkan jumlah hasil pencarian
		  $jumlah = mysqli_num_rows($sql); 
		  if ($jumlah > 0) {
			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';
		   
				while ($res=mysqli_fetch_array($sql)) {
				$nomor++; echo $nomor.'. ';
				echo "<a href=nilai.php?nis=$res[nis]_$res[spp]> $res[nis] = $res[nama] Klik Jika ingin transaksi <br></a>";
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
		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa WHERE nama LIKE '%$search2%' order by nama asc") or die(mysqli_error($GLOBALS["___mysqli_ston"]));
		  //menampilkan jumlah hasil pencarian
		  $jumlah = mysqli_num_rows($sql); 
		  if ($jumlah > 0) {
			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';
		   
				while ($res=mysqli_fetch_array($sql)) {
				$nomor++; echo $nomor.'. ';
				echo "<a href=nilai.php?nis=$res[nis]_$res[spp]> $res[nis] = $res[nama] Klik Jika ingin transaksi <br></a>";
			  }
		  }
		  else {
		   // menampilkan pesan zero data
			echo 'Maaf, hasil pencarian tidak ditemukan.';
		  }
		} 
		else { echo 'Masukkan Nama-nya';}
	echo '</div>';
	
		print("<table width=100% border=1 class=table-common>
  		<tr>
			<th >No.</th>
			<th >NIS</th>
    		<th >Nama Siswa</th>
			<th >Jenjang</th>
			<th >Kelas</th>
			<th >SPP</th>
			<th >Angkatan</th>");
    	print("</tr>");
		
		$p      = new Paging;
		$batas  = 50;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
 		$show_siswa="SELECT * FROM siswa where kelas !='LULUS' order by angkatan desc, id_kelas desc, kelas asc,  nama asc LIMIT $posisi, $batas";
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$show_kelas1="SELECT * FROM kelas where id_kelas = '$view_siswa[id_kelas]'";
		    $hasil_kelas1=mysqli_query($koneksi, $show_kelas1);
		    $kelas1=mysqli_fetch_row($hasil_kelas1);
			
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
						<td><center><a href=nilai.php?nis=$view_siswa[nis]_$view_siswa[spp]>$view_siswa[0]</a></center></td>
						<td>$view_siswa[nama]</td>
						<td><center>$kelas1[1]</center></td>
						<td><center>$kelassis</center></td>
						<td>Rp. ".number_format ($view_siswa['spp'],2,",",".")."</td>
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
		</div>
	</div>
<?php
	include "menu.php";
?>
