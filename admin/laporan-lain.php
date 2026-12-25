<?php
	include "header.php";
?>
<!--COntent -->
<div id="content">
   <div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN PEMBAYARAN LAIN</h1>
	<br/>
					<legend>
						<b>Berdasarkan NIS</b>
					</legend>
				<form method="post" action="cetaklainnis.php" id="form-login" name="form1" target="_blank">
			
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					<tr>
						<td width="33%">
							NIS
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"><input type="text" id="nis" name="nis" required/>
						</td>
						</td>
					</tr>
					<tr>
					  <td>Jenis Pembayaran</td>
					  <td width="3%">
							:
						</td>
					  <td>
					  <select name="jenis" required>
						  <option value="ALL">ALL</option>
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
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
	<br/>
	<legend>
						<b>Berdasarkan Kelas</b>
					</legend>
				<form method="get" action="lainkelas.php" id="form-login"name="form1">	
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
					  <td>Jenis Pembayaran</td>
					  <td width="3%">
							:
						</td>
					  <td>
					  <select name="jenis" required>
						  <option value="ALL">ALL</option>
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
						<td><br/>
							<input type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
				<br/>
					<legend>
						<b>Berdasarkan Tanggal Bayar</b>
					</legend>
				<form method="post" action="cetaklainjen.php" id="form-login"name="form1" target="_blank">
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					
					<tr>
						<td width="33%">
							Jenjang
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%">
							<select name="kelas" id="kelas">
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
							Tanggal Mulai
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"><input name="tgl_mulai" type="date" required/>
						</td>
					</tr>
					<tr>
						<td width="33%">
							Tanggal Akhir
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"><input name="tgl_akhir" type="date" required/>
						</td>
					</tr>
					<tr>
					  <td>Jenis Pembayaran</td>
					  <td width="3%">
							:
						</td>
					  <td>
					  <select name="jenis" required>
						  <option value="ALL">ALL</option>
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
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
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
                
</div>