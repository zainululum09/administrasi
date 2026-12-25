<?php

	include "header.php";

	include "fungsi_indotgl.php";

	include "library.php";

?>

<div id="content">

	<div id="subcontent-wide">

    <div class="subcontent-element">

	<p>&nbsp;</p>   

	<h1>DATA SISWA</h1><br/>

	<legend>

		<b>Upload File Excel</b>

	</legend><br/>

	<form name="myForm" id="myForm" onSubmit="return validateForm()" action="siswa.php" method="post" enctype="multipart/form-data">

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
    //require "PHPExcel.php";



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

			  $nis       = $data->val($i, 1);

			  $nama   	 = $data->val($i, 2);

			  $id_kelas  = $data->val($i, 3);

			  $spp   	 = $data->val($i, 4);

			  $angkatan  = $data->val($i, 5);

			  

			  $nisn  	 = $data->val($i, 6);

			  $ttltempat  	 = $data->val($i, 7);

			  $ttltanggal  	 = $data->val($i, 8);

			  

			  $kelamin   = $data->val($i, 9);

			  $agama   	 = $data->val($i, 10);

			  $status_kel	  = $data->val($i, 11);

			  $anak_ke   		 = $data->val($i, 12);

			  $alamat_siswa  = $data->val($i, 13);

			  $telepon_siswa  = $data->val($i, 14);

			  $sekolah_asal  = $data->val($i, 15);

			  $diterima_di_sekolah = $data->val($i, 16);

			  $di_kelas  	= $data->val($i, 17);

			  $pada_tanggal   	 = $data->val($i, 18);

			  $nama_ayah  = $data->val($i, 19);

			  $nama_ibu  = $data->val($i, 20);

			  $alamat_ortu  = $data->val($i, 21);

			  $telepon_ortu     = $data->val($i, 22);

			  $pekerjaan_ayah   = $data->val($i, 23);

			  $pekerjaan_ibu  = $data->val($i, 24);

			  $nama_wali   	 = $data->val($i, 25);

			  $alamat_wali  = $data->val($i, 26);

			  $telepon_wali  = $data->val($i, 27);

			  $pekerjaan_wali  = $data->val($i, 28);

			  //$kelas_saat  = $data->val($i, 28);

			  $text2 = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $nama);

			  $tglu 	 = $tgl_sekarang;

		//      setelah data dibaca, masukkan ke tabel pegawai sql

			  if(empty($nis))

			  {

				  

			  }

			  elseif(empty($id_kelas))

			  {

				  $text4 = stripslashes($text2);

				  echo "Data gagal diimpor, NIS $nis atas nama $text4. Jenjang wajib diisi.<br/>";

				  $gagal++;

			  }

			  else

			  {

				  $ttllengkap = $ttltempat.", ".$ttltanggal;

				  $query = "INSERT INTO siswa(nis,nama,id_kelas,spp,tglupload,angkatan,nisn,ttl,kelamin,agama,status_kel,

							anak_ke,alamat_siswa,telepon_siswa,sekolah_asal,diterima_di_sekolah,di_kelas,pada_tanggal,

							nama_ayah,nama_ibu,alamat_ortu,telepon_ortu,pekerjaan_ayah,pekerjaan_ibu,nama_wali,alamat_wali,

							telepon_wali,pekerjaan_wali,kelas) VALUES ('$nis','$text2','$id_kelas','$spp','$tgl_sekarang','$angkatan',

							'$nisn','$ttllengkap','$kelamin','$agama','$status_kel',

							'$anak_ke','$alamat_siswa','$telepon_siswa','$sekolah_asal','$diterima_di_sekolah','$di_kelas','$pada_tanggal',

							'$nama_ayah','$nama_ibu','$alamat_ortu','$telepon_ortu','$pekerjaan_ayah','$pekerjaan_ibu','$nama_wali','$alamat_wali',

							'$telepon_wali','$pekerjaan_wali','-')";

				  $hasil = mysqli_query($koneksi, $query);

				  if(!$hasil){

			//          jika import gagal

					  //die(mysql_error());

					  $text4 = stripslashes($text2);

					  echo "Data gagal diimpor, NIS $nis atas nama $text4. NIS sudah terdaftar.<br/>";

					  $gagal++;

				  }

				  else

				  {		

					  $add_audit="INSERT INTO audit( id_guru,

												waktu,

												tanggal,

												aktifitas) 

										VALUES('$_SESSION[idguru]',

											   '$jam_sekarang',

											   '$tgl_sekarang',

											   'Input Siswa, NIS : $nis')";	

					   mysqli_query($koneksi, $add_audit);

				  }

			  }

			  

			}

			$delete_siswa="DELETE FROM siswa WHERE nis=''";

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

		  $sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa WHERE nis LIKE '%$search%' order by nama asc") or die(mysqli_error($GLOBALS["___mysqli_ston"]));

		  //menampilkan jumlah hasil pencarian

		  $jumlah = mysqli_num_rows($sql); 

		  if ($jumlah > 0) {

			echo '<p>Ada '.$jumlah.' data yang sesuai.</p>';

		   

				while ($res=mysqli_fetch_array($sql)) {

				$nomor++; echo $nomor.'. ';

				echo "<a href=editsiswa.php?nis=$res[nis]> $res[nis] = $res[nama] Klik Jika ingin edit <br></a>";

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

				echo "<a href=editsiswa.php?nis=$res[nis]> $res[nis] = $res[nama] Klik Jika ingin edit <br></a>";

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

			<th >Angkatan</th>

			");

			print("<th >Aksi</th>");

			

		print("</tr>");

		

		$p      = new Paging;

		$batas  = 50;

		$posisi = $p->cariPosisi($batas);

 		$show_siswa="SELECT * FROM siswa order by nama asc LIMIT $posisi,$batas";

		$hasil_siswa=mysqli_query($koneksi, $show_siswa);

		$no = $posisi+1;

		while($view_siswa=mysqli_fetch_array($hasil_siswa)){

			$tgl = tgl_indo($view_siswa['tglupload']);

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

					

			$show_absensi="SELECT * FROM absensi where nis = '$view_siswa[nis]'";

		    $hasil_absensi=mysqli_query($koneksi, $show_absensi);

		    $absensi=mysqli_num_rows($hasil_absensi);

			

			$show_stor="SELECT * FROM stor where nis = '$view_siswa[nis]'";

		    $hasil_stor=mysqli_query($koneksi, $show_stor);

		    $stor=mysqli_num_rows($hasil_stor);

			

			$tes = $kls+$absensi+$stor;

			print("<tr>

				<td><center>$no</center></td>

    			<td><center>$view_siswa[nis]</a></center></td>

    			<td>$view_siswa[nama]</td>

				<td><center>$kelas1[1]</center></td>

				<td><center>$kelassis</center></td>

				<td>Rp. ".number_format ($view_siswa['spp'],2,",",".")."</td>

				<td><center>$view_siswa[angkatan]</center></td>

				");

					if($tes > 0)

					{

						print("	<td class=table-common-links><a href=editsiswa.php?nis=$view_siswa[0]>Edit</a></td>");

					}

					else

					{

						print("	<td class=table-common-links><a href=editsiswa.php?nis=$view_siswa[0]>Edit</a>

						<a href=javascript:KonfirmasiHapus('deletesiswa.php?nis','$view_siswa[0]')>Delete</a></td>");

					}

					

				echo"</tr>";

				

			$no++;

		}

		print("</table>");

		

		$jmldata = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM siswa"));

		$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);

		$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);

		echo "<div id=paging>$linkHalaman</div><br>";

				

		?>    <hr/><br/>

	<h1>FORM DATA SISWA</h1>

	<div class="subcontent-element2">

	<form enctype="multipart/form-data" name="form1" method="post" action="">

	  <table border="0" width="100%" class="table-form">

        <tr>

          <td>NIS</td>

          <td><input name="nis" type="text" id="nis" required/></td>

        </tr>

        <tr>

          <td>NISN</td>

          <td><input name="nisn" type="text"/></td>

        </tr>

		<tr>

          <td>Nama</td>

          <td><input name="nama" type="text" id="nama" required/></td>

        </tr>

		<tr>

          <td>Jenis Kelamin</td>

          <td><input type='radio' name='kelamin' value='L' >L 

			  <input type='radio' name='kelamin' value='P' > P

		  </td>

        </tr>

		<tr>

          <td>TTL</td>

          <td><input name="ttl" type="text" /></td>

        </tr>

		<tr>

          <td>Agama</td>

          <td><input name="agama" type="text" /></td>

        </tr>

		<tr>

          <td>Status Keluarga</td>

          <td><input name="status_kel" type="text" /></td>

        </tr>

		<tr>

          <td>Anak ke-</td>

          <td><input name="anak_ke" type="text" /></td>

        </tr>

		<tr>

          <td>Alamat Peserta Didik</td>

          <td><textarea name="alamat_siswa" rows="3" cols="22"></textarea></td>

        </tr>

		<tr>

          <td>Telepon Peserta Didik</td>

          <td><input name="telepon_siswa" type="text" /></td>

        </tr>

		<tr>

          <td>Sekolah Asal</td>

          <td><input name="sekolah_asal" type="text" /></td>

        </tr>

		<tr>

          <td>Diterima di Sekolah Ini</td>

          <td><input name="diterima_di_sekolah" type="text" /></td>

        </tr>

		<tr>

          <td>Di Kelas</td>

          <td><input name="di_kelas" type="text" /></td>

        </tr>

		<tr>

          <td>Pada Tanggal</td>

          <td><input name="pada_tanggal" type="text" /></td>

        </tr>

      </table>   

	</div>

	<div class="subcontent-element2">

	  <table border="0" width="110%" class="table-form">

        <tr>

          <td>Nama Ayah</td>

          <td><input name="nama_ayah" type="text" /></td>

        </tr>

        <tr>

          <td>Nama Ibu</td>

          <td><input name="nama_ibu" type="text" /></td>

        </tr>

		<tr>

          <td>Alamat Orang Tua</td>

          <td><textarea name="alamat_ortu" rows="3" cols="22"></textarea></td>

        </tr>

		<tr>

          <td>Telepon Orang Tua</td>

          <td><input name="telepon_ortu" type="text" /></td>

        </tr>

		<tr>

          <td>Pekerjaan Ayah</td>

          <td><input name="pekerjaan_ayah" type="text" /></td>

        </tr>

		<tr>

          <td>Pekerjaan Ibu</td>

          <td><input name="pekerjaan_ibu" type="text" /></td>

        </tr>

		<tr>

          <td>Nama Wali</td>

          <td><input name="nama_wali" type="text" /></td>

        </tr>

		<tr>

          <td>Alamat Wali</td>

          <td><textarea name="alamat_wali" rows="3" cols="22"></textarea></td>

        </tr>

		<tr>

          <td>Telepon Wali</td>

          <td><input name="telepon_wali" type="text" /></td>

        </tr>

		<tr>

          <td>Pekerjaan Wali</td>

          <td><input name="pekerjaan_wali" type="text" /></td>

        </tr>

		<tr>

          <td>Jenjang</td>

          <td><select name="kelas" id="kelas" required>

		  <option value=""><center>--Pilih--</center></option>

		  <?php

		  $show_kelas="SELECT * FROM kelas";

		  $hasil_kelas=mysqli_query($koneksi, $show_kelas);

		  while($kelas=mysqli_fetch_row($hasil_kelas)){

		  ?>

		  <option value="<?php print($kelas[0]);?>"

			<?php

			print(">$kelas[1]</option>");

			}

			?>

          </select>          </td>

		</tr>

		<tr>

          <td>SPP</td>

          <td><input name="spp" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" id="spp" required/></td>

        </tr>

		<tr>

          <td>Angkatan</td>

          <td><input name="angkatan" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>

        </tr>

		<tr>

          <td>Foto</td>

          <td><input name="fupload" type="file" /></td>

        </tr>

		<tr>

          <td>&nbsp;</td>

          <td><input type="submit" name="Submit" value="Tambah" class="button" /></td>

        </tr>

      </table>      

    </form>

	</div>

	<?php

		

		function Uploadfoto($fupload_name){

				//direktori gambar

				  $vdir_upload = "../foto_siswa/";

				  $vfile_upload = $vdir_upload . $fupload_name;

				  //Simpan gambar dalam ukuran sebenarnya

				  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

				}

		//if(isset($nis,$nama,$kelas,$spp)){

		if (isset($_POST['Submit'])) {

			$nis=$_POST['nis'];

			$textnama=$_POST['nama'];

			$nama = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $textnama);

			$kelas=$_POST['kelas'];

			$kelas_saat=$_POST['kelas_saat'];

			$spp=$_POST['spp'];

			$angkatan=$_POST['angkatan'];

			$nisn=$_POST['nisn'];

			$ttl=$_POST['ttl'];

			$kelamin=$_POST['kelamin'];

			$agama=$_POST['agama'];

			$status_kel=$_POST['status_kel'];

			$anak_ke=$_POST['anak_ke'];

			$alamat_siswa=$_POST['alamat_siswa'];

			$telepon_siswa=$_POST['telepon_siswa'];

			$sekolah_asal=$_POST['sekolah_asal'];

			$diterima_di_sekolah=$_POST['diterima_di_sekolah'];

			$di_kelas=$_POST['di_kelas'];

			$pada_tanggal=$_POST['pada_tanggal'];

			$nama_ayah=$_POST['nama_ayah'];

			$nama_ibu=$_POST['nama_ibu'];

			$alamat_ortu=$_POST['alamat_ortu'];

			$telepon_ortu=$_POST['telepon_ortu'];

			$pekerjaan_ayah=$_POST['pekerjaan_ayah'];

			$pekerjaan_ibu=$_POST['pekerjaan_ibu'];

			$nama_wali=$_POST['nama_wali'];

			$alamat_wali=$_POST['alamat_wali'];

			$telepon_wali=$_POST['telepon_wali'];

			$pekerjaan_wali=$_POST['pekerjaan_wali'];

			$cekdata="select nis from siswa where nis='$nis'"; 

			$ada=mysqli_query($GLOBALS["___mysqli_ston"], $cekdata) or die(mysqli_error($GLOBALS["___mysqli_ston"])); 

			if(mysqli_num_rows($ada)>0){ 

				//echo "<h3>Maaf, NIS telah Terdaftar! Silahkan diulangi.</h3>"; 

				echo "<script>alert('Maaf, NIS telah Terdaftar! Silahkan diulangi');window.location = 'javascript:history.go(-1)'</script>";



			}else{

				//upload foto

				$lokasi_file = $_FILES['fupload']['tmp_name'];

				$nama_file   = $_FILES['fupload']['name'];

				$acak           = rand(000000,999999);

				$nama_file_unik = $acak.$nama_file; 

				

				

				  if (!empty($lokasi_file))

				  {

					Uploadfoto($nama_file_unik);

				  }

				  else

				  {    

					$nama_file_unik = ""; 

				  }

				$tglus 	 = date("Y-m-d");

				$text1 = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $nama);

				$add_siswa="INSERT INTO siswa(nis,nama,id_kelas,spp,tglupload,angkatan,nisn,ttl,kelamin,agama,status_kel,

							anak_ke,alamat_siswa,telepon_siswa,sekolah_asal,diterima_di_sekolah,di_kelas,pada_tanggal,

							nama_ayah,nama_ibu,alamat_ortu,telepon_ortu,pekerjaan_ayah,pekerjaan_ibu,nama_wali,alamat_wali,

							telepon_wali,pekerjaan_wali,kelas,foto) VALUES ('$nis','$text1','$kelas','$spp','$tgl_sekarang','$angkatan',

							'$nisn','$ttl','$kelamin','$agama','$status_kel',

							'$anak_ke','$alamat_siswa','$telepon_siswa','$sekolah_asal','$diterima_di_sekolah','$di_kelas','$pada_tanggal',

							'$nama_ayah','$nama_ibu','$alamat_ortu','$telepon_ortu','$pekerjaan_ayah','$pekerjaan_ibu','$nama_wali','$alamat_wali',

							'$telepon_wali','$pekerjaan_wali','-','$nama_file_unik')";	

				mysqli_query($koneksi, $add_siswa);

				$add_audit2="INSERT INTO audit( id_guru,

												waktu,

												tanggal,

												aktifitas) 

										VALUES('$_SESSION[idguru]',

											   '$jam_sekarang',

											   '$tgl_sekarang',

											   'Input Siswa, NIS : $nis')";	

				mysqli_query($koneksi, $add_audit2);

				echo "<h3>Data berhasil ditambahkan.</h3>"; 

				echo "<script>alert('Data berhasil ditambahkan');window.location = 'siswa.php'</script>";

			}		

		}

	?>

	

	<h1>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h1>

	<hr/>

	

		</div>

	</div>

<?php

	include "menu.php";

?>