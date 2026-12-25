<?php
	include "header.php";
	//<a href='spptday.php' target='_blank'><input name="login" type="submit" value="Pembayaran SPP Hari Ini" class="button" /></a>
?>
<!--COntent -->
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN SISWA</h1>
	<br/>
					<legend>
						<b>Berdasarkan Kelas</b>
					</legend>
				<form method="get" action="lapsiswa.php" id="form-login"name="form1">	
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					<tr>
					  <td width="33%">
							Angkatan
						</td>
						<td width="3%">
							:
						</td>
					  <td width="50%">
					  <select name="angkatan">
					  <option value="ALL">ALL</option>
					  <?php
					  $show_tahun="SELECT angkatan FROM siswa GROUP by angkatan order by angkatan asc";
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
							Jenjang
						</td>
						<td width="3%">
							:
						</td>
					  <td width="50%">
							<select name="jenjang">
								<option value="ALL">ALL</option>
							  <?php
							  $show_kelas="SELECT * FROM kelas";
							  $hasil_kelas=mysqli_query($koneksi, $show_kelas);
							  while($kelas=mysqli_fetch_array($hasil_kelas)){
							  ?>
							  <option value="<?php print($kelas['id_kelas']);?>">
								<?php
								print("$kelas[kelas]</option>");
								}
								?>
							</select> 
						</td>
					</tr>
					<tr>
					  <td width="33%">
							Data 1
						</td>
						<td width="3%">
							:
						</td>
					  <td width="50%">
							<select name="data1">
								<option value="spp">SPP</option>
								<option value="nisn">NISN</option>
								<option value="ttl">TTL</option>
								<option value="kelamin">Kelamin</option>
								<option value="agama">Agama</option>
								<option value="status_kel">Status Keluarga</option>
								<option value="anak_ke">Anak-ke</option>
								<option value="alamat_siswa">Alamat Siswa</option>
								<option value="telepon_siswa">Telepon Siswa</option>
								<option value="sekolah_asal">Sekolah Asal</option>
								
							</select> 
						</td>
					</tr>
					<tr>
					  <td width="33%">
							Data 2
						</td>
						<td width="3%">
							:
						</td>
					  <td width="50%">
							<select name="data2">
								<option value="nama_ayah">Nama Ayah</option>
								<option value="nama_ibu">Nama Ibu</option>
								<option value="alamat_ortu">Alamat Orang Tua</option>
								<option value="telepon_ortu">Telepon Orang Tua</option>
								<option value="pekerjaan_ayah">Pekerjaan Ayah</option>
								<option value="pekerjaan_ibu">Pekerjaan Ibu</option>
								<option value="nama_wali">Nama Wali</option>
								<option value="alamat_wali">Alamat Wali</option>
								<option value="telepon_wali">Telepon Wali</option>
								<option value="pekerjaan_wali">Pekerjaan Wali</option>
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
                
