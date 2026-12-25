<?php
	include "header.php";
	$nis=$_GET['nis'];
	$show_siswa="SELECT * FROM siswa WHERE nis='$nis'";
	$hasil_siswa=mysqli_query($koneksi, $show_siswa);
	$view_siswa=mysqli_fetch_row($hasil_siswa);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM EDIT DATA SISWA</h1>
	<div class="subcontent-element2">
      <form name="form1" enctype="multipart/form-data" method="post" action="updatesiswa.php">
	  <input name="nis" type="hidden" id="nis" value="<?php print($view_siswa[0]);?>"/>
	  <table border="0" class="table-form">
        <tr>
          <td>NIS</td>
          <td><?php print($view_siswa[0]);?></td>
        </tr>
		<tr>
          <td>NISN</td>
          <td><input name="nisn" type="text" value="<?php print($view_siswa[6]);?>"/></td>
        </tr>
		<tr>
          <td>Nama</td>
          <td><input name="nama" type="text" value="<?php print($view_siswa[1]);?>" required/></td>
        </tr>
		<tr>
          <td>Jenis Kelamin</td>
          <td><?php
					if ($view_siswa[8]=='L'){
					echo "<input type=radio name='kelamin' value='L' checked>L  
						  <input type=radio name='kelamin' value='P'> P";
					}
					else{
						echo "<input type=radio name='kelamin' value='L'>L  
						  <input type=radio name='kelamin' value='P' checked> P";
					}
			  ?>
		  </td>
    </tr>
		<tr>
          <td>TTL</td>
          <td><input name="ttl" type="text" value="<?php print($view_siswa[7]);?>"/></td>
        </tr>
		<tr>
          <td>Agama</td>
          <td><input name="agama" type="text" value="<?php print($view_siswa[9]);?>"/></td>
        </tr>
		<tr>
          <td>Status Keluarga</td>
          <td><input name="status_kel" type="text" value="<?php print($view_siswa[10]);?>"/></td>
        </tr>
		<tr>
          <td>Anak ke-</td>
          <td><input name="anak_ke" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" value="<?php print($view_siswa[11]);?>"/></td>
        </tr>
		<tr>
          <td>Alamat Peserta Didik</td>
          <td><textarea name="alamat_siswa" rows="3" cols="22"><?php print($view_siswa[12]);?></textarea></td>
        </tr>
		<tr>
          <td>Telepon Peserta Didik</td>
          <td><input name="telepon_siswa" type="text" value="<?php print($view_siswa[13]);?>"/></td>
        </tr>
		<tr>
          <td>Sekolah Asal</td>
          <td><input name="sekolah_asal" type="text" value="<?php print($view_siswa[14]);?>"/></td>
        </tr>
		<tr>
          <td>Diterima di Sekolah Ini</td>
          <td><input name="diterima_di_sekolah" type="text" value="<?php print($view_siswa[15]);?>"/></td>
        </tr>
		<tr>
          <td>Di Kelas</td>
          <td><input name="di_kelas" type="text" value="<?php print($view_siswa[16]);?>"/></td>
        </tr>
		<tr>
          <td>Pada Tanggal</td>
          <td><input name="pada_tanggal" type="text" value="<?php print($view_siswa[17]);?>"/></td>
        </tr>
      </table>  
	  
      </div>
	<div class="subcontent-element2">
	  <table border="0" width="120%" class="table-form">
        <tr>
          <td>Nama Ayah</td>
          <td><input name="nama_ayah" type="text" value="<?php print($view_siswa[18]);?>"/></td>
        </tr>
        <tr>
          <td>Nama Ibu</td>
          <td><input name="nama_ibu" type="text" value="<?php print($view_siswa[19]);?>"/></td>
        </tr>
		<tr>
          <td>Alamat Orang Tua</td>
          <td><textarea name="alamat_ortu" rows="3" cols="22"><?php print($view_siswa[20]);?></textarea></td>
        </tr>
		<tr>
          <td>Telepon Orang Tua</td>
          <td><input name="telepon_ortu" type="text" value="<?php print($view_siswa[21]);?>"/></td>
        </tr>
		<tr>
          <td>Pekerjaan Ayah</td>
          <td><input name="pekerjaan_ayah" type="text" value="<?php print($view_siswa[22]);?>"/></td>
        </tr>
		<tr>
          <td>Pekerjaan Ibu</td>
          <td><input name="pekerjaan_ibu" type="text" value="<?php print($view_siswa[23]);?>"/></td>
        </tr>
		<tr>
          <td>Nama Wali</td>
          <td><input name="nama_wali" type="text" value="<?php print($view_siswa[24]);?>"/></td>
        </tr>
		<tr>
          <td>Alamat Wali</td>
          <td><textarea name="alamat_wali" rows="3" cols="22"><?php print($view_siswa[25]);?></textarea></td>
        </tr>
		<tr>
          <td>Telepon Wali</td>
          <td><input name="telepon_wali" type="text" value="<?php print($view_siswa[26]);?>"/></td>
        </tr><tr>
          <td>Pekerjaan Wali</td>
          <td><input name="pekerjaan_wali" type="text" value="<?php print($view_siswa[27]);?>"/></td>
        </tr>
		<tr>
          <td>Jenjang</td>
          <td>
		    <?php echo "<select name='kelas' id='kelas'>";
				   $tampil=mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY id_kelas asc");
				   while($w=mysqli_fetch_row($tampil)){
				   
				   if ($view_siswa[2]==$w[0]){
				   echo "<option value=$w[0] selected>$w[1]</option>";}
				   else{
				   echo "<option value=$w[0]>$w[1]</option></p> ";} }
				   echo "</select>";
			?>
		  </td>
		</tr>
		<tr>
          <td>SPP</td>
          <td><input name="spp" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" value="<?php print($view_siswa[3]);?>"/></td>
        </tr>
		<tr>
          <td>Angkatan</td>
          <td><input name="angkatan" type="text" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" value="<?php print($view_siswa[5]);?>"/></td>
        </tr>
		<?php if(!empty($view_siswa[29])){ ?>
		<tr>
          <td>Foto</td>
          <td><img src='../foto_siswa/<?php print($view_siswa[29]);?>' width=150 height=180> <br /><input name="fupload" type="file" /></td>
        </tr>
				<?php }else{ ?>
		<tr>
          <td>Foto</td>
          <td><input name="fupload" type="file" /></td>
        </tr>
				<?php } ?>
		
		
		<tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" />&nbsp;<a href="siswa.php"><input type="button" value="Batal" class="button" /></a></td>
        </tr>
      </table>      
    </form>
		</div>
		
	</div>
</div>
<?php
	include "menu.php";
?>