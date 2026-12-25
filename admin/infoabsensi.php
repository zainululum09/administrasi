<?php
	include "header.php";
	//<a href='spptday.php' target='_blank'><input name="login" type="submit" value="Pembayaran SPP Hari Ini" class="button" /></a>
?>
<!--COntent -->
<div id="content">
		<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p> 
	
	<h1> INFO ABSENSI SISWA</h1>
				<form method="get" action="absensi.php" id="form-login" name="form1" >
			
					<table width="30%" border="0" align="center" cellpadding="0" class="table-form">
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
						<td><br/>
							<input type="submit" value="Enter" class="button" />
						</td>
					</tr>
					</table>
				</form>
      </div>
		</div>
	
 <?php
	include "menu.php";
?>
                
