<?php

	include "header.php";

	include "fungsi_indotgl.php";

	include "library.php";

?>

<div id="content">

	<div id="subcontent-wide">

    <div class="subcontent-element">

	<p>&nbsp;</p>   

	<h1>DATA KELAS SISWA</h1><br/>

	<legend>

		<b>Upload File Excel</b>

	</legend><br/>

	<form name="myForm" id="myForm" onSubmit="return validateForm()" action="kelassiswa.php" method="post" enctype="multipart/form-data">

		<input type="file" id="filepegawaiall" name="filepegawaiall" required/>

		<input type="submit" name="submit5" value="Import" /><br/>

	</form>



	<script type="text/javascript">

	//    validasi form (hanya file .xls yang diijinkan)

		function validateForm()

		{

			function hasExtension(inputID, exts) {

				var fileName = document.getElementById(inputID).value;

				return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);

			}



			if(!hasExtension('filepegawaiall', ['.xls'])){

				alert("Hanya file XLS (Excel 2003) yang diijinkan.");

				return false;

			}

		}

	</script>

<?php

	//memanggil file excel_reader

	require "excel_reader.php";
    //    require "PHPExcel.php";



	//jika tombol import ditekan

	if(isset($_POST['submit5'])){



		$target = basename($_FILES['filepegawaiall']['name']) ;

		move_uploaded_file($_FILES['filepegawaiall']['tmp_name'], $target);

		

		$data = new Spreadsheet_Excel_Reader($_FILES['filepegawaiall']['name'],false);

		

	//    menghitung jumlah baris file xls

		$baris = $data->rowcount($sheet_index=0);

		

		if($baris < 1)

		{

			echo "Data gagal diimpor, minimal 1 baris data.";

		}

		else

		{

			//    import data excel mulai baris ke-2 (karena tabel xls ada header pada baris 1)

			$gagal=0;

			for ($i=2; $i<=$baris; $i++)

			{

		//       membaca data (kolom ke-1 sd terakhir)

			  $nis          = $data->val($i, 1);

			  $thn_ajar   	= $data->val($i, 3);

			  $nama_kelas   = $data->val($i, 4);

			  $tgl_upload   = date("Y-m-d");

			  

			  $cek_nis="SELECT * FROM siswa where nis= '$nis'";

			  $hasil_cek=mysqli_query($koneksi, $cek_nis);

			  $adanis=mysqli_num_rows($hasil_cek);

			  if($adanis > 0)

			  {

				  $cek_kel="SELECT * FROM kelas_siswa where nis= '$nis' and nama_kelas='$nama_kelas'";

				  $hasil_kel=mysqli_query($koneksi, $cek_kel);

				  $adaniskel=mysqli_num_rows($hasil_kel);

				  if($adaniskel > 0)

				  {

					  echo "Data gagal diimpor, NIS $nis dengan kelas $nama_kelas sudah ada<br/>";

					  $gagal++;

				  }

				  else

				  {

					  //      setelah data dibaca, masukkan ke tabel pegawai sql

					  $query="INSERT INTO kelas_siswa(nis,tahun_ajar,nama_kelas,tgl_upload) 

									VALUES ('$nis','$thn_ajar','$nama_kelas','$tgl_upload')";	

					  $hasil = mysqli_query($koneksi, $query);

					  if(!$hasil){

						  echo "Data gagal diimpor, NIS $nis<br/>";

						  //echo mysql_error();

						  $gagal++;

					  }

					  else{

						    $edit_kelas="UPDATE siswa SET kelas=('$nama_kelas') WHERE nis='$nis'";

							mysqli_query($koneksi, $edit_kelas);

							$add_audit="INSERT INTO audit( id_guru,

												waktu,

												tanggal,

												aktifitas) 

										VALUES('$_SESSION[idguru]',

											   '$jam_sekarang',

											   '$tgl_sekarang',

											   'Input Kelas, NIS : $nis, Kelas : $nama_kelas')";	

							mysqli_query($koneksi, $add_audit);

							

					  }

				  }

				  

			  }

			  elseif($nis == "")

			  {

				  

			  }

			  else

			  {

				  $gagal++;

				  echo "Data gagal diimpor, NIS $nis belum terdaftar<br/>";

			  }

		

			}

			$delete_siswa="DELETE FROM kelas_siswa WHERE nis=''";

			mysqli_query($koneksi, $delete_siswa);

			if($gagal > 0){

		//          jika import gagal

				  //die(mysql_error());

				  echo "<br/>$gagal data gagal diimpor, silakan cek data terlebih dahulu.";

			}else{

		//          jika impor berhasil

				  echo "Data berhasil diimpor.";

			}

		}
		unlink($target);

	}



?>

	<hr/>

	<div class="subcontent-element2">

		<p><strong>CARI:</strong><br>

		<form name="form1" action="" method="post" name="pencarian" id="pencarian">

		  <input type="text" name="search" id="search">

		  <input type="submit" name="submit" id="submit" value="CARI">

		</form>



		<?php

		if ((isset($_POST['submit'])) AND ($_POST['search'] <> "")) {

		  $search = $_POST['search'];

		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM kelas_siswa inner join siswa on kelas_siswa.nis=siswa.nis WHERE kelas_siswa.nis LIKE '%$search%' order by siswa.nama asc") or die(mysqli_error($GLOBALS["___mysqli_ston"]));

		  //menampilkan jumlah hasil pencarian

		  $jumlah = mysqli_num_rows($sql); 

		  if ($jumlah > 0) {

			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';

		   

				while ($res=mysqli_fetch_array($sql)) {

				$nomor++; echo $nomor.'. ';

				echo "<a href=javascript:KonfirmasiHapus('deletekelas.php?id','$res[no]')>$res[nis] = $res[nama] Kelas $res[nama_kelas] Klik Jika ingin delete <br></a>";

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

		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM kelas_siswa inner join siswa on kelas_siswa.nis=siswa.nis WHERE siswa.nama LIKE '%$search2%' order by siswa.nama asc") or die(mysqli_error($GLOBALS["___mysqli_ston"]));

		  //menampilkan jumlah hasil pencarian

		  $jumlah = mysqli_num_rows($sql); 

		  if ($jumlah > 0) {

			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';

		   

				while ($res=mysqli_fetch_array($sql)) {

				$nomor++; echo $nomor.'. ';

				echo "<a href=javascript:KonfirmasiHapus('deletekelas.php?id','$res[no]')>$res[nis] = $res[nama] Kelas $res[nama_kelas] Klik Jika ingin delete <br></a>";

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

			<th >Tahun Ajar</th>

			<th >Tgl. Upload</th>

			

			");

			print("<th >Aksi</th>");

			

		print("</tr>");

		

		$p      = new Paging;

		$batas  = 50;

		$posisi = $p->cariPosisi($batas);

		$no = $posisi+1;

 		$show_nilai="SELECT * FROM kelas_siswa inner join siswa on kelas_siswa.nis=siswa.nis order by siswa.nama asc LIMIT $posisi,$batas";

		

		$hasil_nilai=mysqli_query($koneksi, $show_nilai);

		while($view_nilai=mysqli_fetch_array($hasil_nilai)){

			$show_siswa="SELECT *,kelas.kelas as kel2 FROM siswa INNER JOIN kelas ON kelas.id_kelas = siswa.id_kelas where nis='$view_nilai[nis]'";

			$hasil_siswa=mysqli_query($koneksi, $show_siswa);

			$view_siswa=mysqli_fetch_array($hasil_siswa);

			$show_tahun="SELECT * FROM tahun_ajaran where id_tahun='$view_nilai[tahun_ajar]'";

			$hasil_tahun=mysqli_query($koneksi, $show_tahun);

			$view_tahun=mysqli_fetch_array($hasil_tahun);

			print("<tr>

				<td><center>$no</center></td>

				<td><center>$view_nilai[nis]</center></td>

				<td>$view_siswa[nama]</td>

				

				<td><center>$view_siswa[kelas]</center></td>

				<td><center>$view_nilai[nama_kelas]</center></td>

				<td align=center><center>$view_tahun[tahun_ajaran]</center></td>

				<td><center>$view_nilai[tgl_upload]</center></td>

				");

				print("	<td class=table-common-links>

				<a href=javascript:KonfirmasiHapus('deletekelas.php?id','$view_nilai[0]')>Delete</a></td>

					</tr>");

			print("</tr>");

			

			$no++;

		}

		print("</table>");

		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM kelas_siswa"));

		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);

		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);

		echo "<div id=paging>$linkHalaman</div><br>";

		?>    <hr/><br/>

	<h1>FORM KELAS SISWA</h1>

	<form enctype="multipart/form-data" name="form1" method="post" action="">

	  <table border="0" class="table-form">

        <tr>

          <td>NIS</td>

          <td><input name="nis" type="text" id="nis" required/></td>

        </tr>

        <tr>

          <td>Kelas</td>

          <td><input name="kelas" type="text" required/></td>

        </tr>

		<tr>

		  <td>Tahun Ajaran</td>

		  <td>

			  <select name="tahun" required>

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

          <td>&nbsp;</td>

          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>

        </tr>

      </table>   

	</form>

	<?php		

		//if(isset($nisf,$thn_ajarf,$nama_kelasf,$tgl_uploadf)){

		if (isset($_POST['Submit'])) {

			$nisf=$_POST['nis'];

			$thn_ajarf=$_POST['tahun'];

			$nama_kelasf=$_POST['kelas'];

			$tgl_uploadf   = date("Y-m-d");

			$cekdata="select nis from siswa where nis='$nisf'"; 

			$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 

			if(mysqli_num_rows($ada) < 1){ 

				echo "<script>alert('Maaf, NIS belum Terdaftar! Silahkan diulangi');window.location = 'kelassiswa.php'</script>";



			}else{

				  $cek_kel="SELECT * FROM kelas_siswa where nis= '$nisf' and nama_kelas='$nama_kelasf' and tahun_ajar='$thn_ajarf'";

				  $hasil_kel=mysqli_query($koneksi, $cek_kel);

				  $adaniskel=mysqli_num_rows($hasil_kel);

				  $cek_tah="SELECT * FROM kelas_siswa where nis= '$nisf' and tahun_ajar='$thn_ajarf'";

				  $hasil_tah=mysqli_query($koneksi, $cek_tah);

				  $adanistah=mysqli_num_rows($hasil_tah);

				  if($adaniskel > 0)

				  {

					  echo "<script>alert('Data gagal ditambahkan, data sudah ada');window.location = 'kelassiswa.php'</script>";

				  }

				  elseif($adanistah > 0)

				  {

					  echo "<script>alert('Data gagal ditambahkan, tahun ajaran harus beda');window.location = 'kelassiswa.php'</script>";

				  }

				  else

				  {

					  //      setelah data dibaca, masukkan ke tabel pegawai sql

					  $query="INSERT INTO kelas_siswa(nis,tahun_ajar,nama_kelas,tgl_upload) 

									VALUES ('$nisf','$thn_ajarf','$nama_kelasf','$tgl_uploadf')";	

					  $hasil = mysqli_query($koneksi, $query);

					  if(!$hasil){

						  echo "<script>alert('Data gagal ditambahkan, periksa koneksi Anda');window.location = 'kelassiswa.php'</script>";

					  }

					  else{

						  $edit_kelas="UPDATE siswa SET kelas=('$nama_kelasf') WHERE nis='$nisf'";

						  mysqli_query($koneksi, $edit_kelas);

						  $add_audit2="INSERT INTO audit( id_guru,

												waktu,

												tanggal,

												aktifitas) 

										VALUES('$_SESSION[idguru]',

											   '$jam_sekarang',

											   '$tgl_sekarang',

											   'Input Kelas, NIS : $nisf, Kelas : $nama_kelasf')";	

							mysqli_query($koneksi, $add_audit2);

						  echo "<script>alert('Data berhasil ditambahkan.');window.location = 'kelassiswa.php'</script>";

					  }

				  }

				

			}		

		}

	?>

	

	<hr/>

	

		</div>

	</div>

<?php

	include "menu.php";

?>