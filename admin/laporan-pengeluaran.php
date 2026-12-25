<?php
	include "header.php";
?>
<!--COntent -->
<div id="content">
   <div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN PENGELUARAN</h1>
	<br/>
				<form method="post" action="cetakpengeluaran.php" id="form-login"name="form1" target="_blank">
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
					<tr>
					  <td>Jenis Pengeluaran</td>
					  <td width="3%">
							:
						</td>
					  <td>
					  <select name="jenis" required>
						  <option value="ALL">ALL</option>
						  <?php
						  $show_bulan="SELECT * FROM jenis_keluar";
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
	<h1> LAPORAN PEMASUKAN</h1>
	<br/>
				<form method="post" action="cetakpemasukan.php" id="form-login"name="form1" target="_blank">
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
					<tr>
					  <td>Jenis Pemasukan</td>
					  <td width="3%">
							:
						</td>
					  <td>
					  <select name="jenis" required>
						  <option value="ALL">ALL</option>
						  <?php
						  $show_bulan="SELECT * FROM jenis_masuk";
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