<?php
	include "header.php";
	//<a href='spptday.php' target='_blank'><input name="login" type="submit" value="Pembayaran SPP Hari Ini" class="button" /></a>
?>
<!--COntent -->
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN PEMBAYARAN SPP</h1>
	<br/>
					<legend>
						<b>Berdasarkan NIS</b>
					</legend>
				<form method="post" action="printsppnim.php" id="form-login" name="form1" >
			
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
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
	<br/>
					<legend>
						<b>Berdasarkan Kelas</b>
					</legend>
				<form method="get" action="sppkelas.php" id="form-login"name="form1">	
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
				<form method="post" action="spptgl.php" target="_blank">	
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					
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

					<!-- Form BUTTON SIMPAN-->
						<tr>
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
						</tr>
					</table>
				</form><hr/><br/>
      </div>
		</div>
	
 <?php
	include "menu.php";
?>
                
