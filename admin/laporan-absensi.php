<?php
	include "header.php";
	//<a href='spptday.php' target='_blank'><input name="login" type="submit" value="Pembayaran SPP Hari Ini" class="button" /></a>
?>
<!--COntent -->
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN ABSENSI KELAS</h1>
	<br/>
				<form method="get" action="absensikelas.php" id="form-login"name="form1">	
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
					  <td width="33%">Semester</td>
					  <td width="3%">
							:
					  </td>
					  <td>
					  <select name="sem" required>
						<option value="1">1</option>
						<option value="2">2</option>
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
                
