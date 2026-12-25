<?php
	include "connect.php";
	include "header.php";
	include "fungsi_indotgl.php";
	
?>
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	<h1> DATA SISWA</h1><hr/>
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
				echo "<a href=lihatsiswa.php?nis=$res[nis]> $res[nis] = $res[nama] Klik untuk lihat detail</a><br/>";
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
				echo "<a href=lihatsiswa.php?nis=$res[nis]> $res[nis] = $res[nama] Klik untuk lihat detail <br></a>";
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
			<th >SPP</th>
			<th >Angkatan</th>
			");
			print("<th >Aksi</th>");
			
		print("</tr>");
		
		$p      = new Paging;
		$batas  = 10;
		$posisi = $p->cariPosisi($batas);
		$no = $posisi+1;
 		$show_siswa="SELECT * FROM siswa order by tglupload desc LIMIT $posisi,$batas";
		//<a href=nilai.php?nis=$view_siswa[nis]_$view_siswa[spp]>
		$hasil_siswa=mysqli_query($koneksi, $show_siswa);
		while($view_siswa=mysqli_fetch_array($hasil_siswa)){
			$tgl = tgl_indo($view_siswa['tglupload']);
			$show_kelas1="SELECT * FROM kelas where id_kelas = '$view_siswa[id_kelas]'";
		    $hasil_kelas1=mysqli_query($koneksi, $show_kelas1);
		    $kelas1=mysqli_fetch_row($hasil_kelas1);
						
			print("<tr>
				<td><center>$no</center></td>
    			<td><center>$view_siswa[nis]</a></center></td>
    			<td>$view_siswa[nama]</td>
				<td><center>$kelas1[1]</center></td>
				<td><center>$view_siswa[kelas]</center></td>
				<td>Rp. ".number_format ($view_siswa['spp'],2,",",".")."</td>
				<td><center>$view_siswa[angkatan]</center></td>
				");
					if($pilih_user['status'] == "bendahara")
					{
						print("	<td class=table-common-links><a href=editsiswa.php?nis=$view_siswa[0]>Edit</a></td>");
					}
					else
					{
						//print("	<td class=table-common-links>-</td>");
						print("	<td class=table-common-links><a href=lihatsiswa.php?nis=$view_siswa[0]>Detil</a></td>");
					}
					
				echo"</tr>";
				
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