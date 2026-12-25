<?php
	include "header.php";
?>
<!--COntent -->
<div id="content">
   <div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> LAPORAN KESELURUHAN</h1>
	<br/><h2>Laporan Total Harian</h2>
				<form method="post" action="laporantoday.php" id="form-login" name="form1" target="_blank">
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					
					<tr>
						<td width="33%">
							Tanggal
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"><input name="tanggal" type="date" required value="<?php print($tgl_sekarang);?>"/>
						</td>
					</tr>
					<tr>
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
	<br/><h2>Laporan Transaksi Harian</h2>
				<form method="post" action="laporanperday.php" id="form-login"name="form1" target="_blank">
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					
					<tr>
						<td width="33%">
							Tanggal
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"><input name="tanggal" type="date" required value="<?php print($tgl_sekarang);?>"/>
						</td>
					</tr>
					<tr>
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
	<br/><h2>Laporan Transaksi Periode</h2>
				<form method="post" action="laporanperperiode.php" id="form-login"name="form1" target="_blank">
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
						<td><br/>
							<input name="login" type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form><hr/>
	<br/><h2>Laporan Keseluruhan Bulanan</h2>
				<form method="get" action="laporan-khusus.php">
					<table width="70%" border="0" align="center" cellpadding="0" class="table-form">
					<tr>
						<td width="33%">
							Jenjang
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%">
							<select name="jenjang">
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
							Bulan
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%">
							<select name="bulan" id="bulan" required>	
								<option value='07'>Juli</option>
								<option value='08'>Agustus</option>
								<option value='09'>September</option>
								<option value='10'>Oktober</option>
								<option value='11'>November</option>
								<option value='12'>Desember</option>
								<option value='01'>Januari</option>
								<option value='02'>Februari</option>
								<option value='03'>Maret</option>
								<option value='04'>April</option>
								<option value='05'>Mei</option>
								<option value='06'>Juni</option>
							</select>
						</td>
					</tr>
					<tr>
						<td width="33%">
							Tahun
						</td>
						<td width="3%">
							:
						</td>
						<td width="50%"> 
						<select name="tahun" id="tahun">
						  <?php
						  $a=2017;
						  while($a <= date("Y")){
													  
						  ?>
						    <option value="<?php print($a);?>"
							<?php
							print(">$a</option>");
							$a++;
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
    </div>
</div>
	
 <?php
	include "menu.php";
?>
                
</div>