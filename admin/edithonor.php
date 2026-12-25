<?php
	include "header.php";
	include "connect.php";
	$id=$_GET['id'];
	$show_user="SELECT * FROM honor WHERE id='$id'";
	$hasil_user=mysqli_query($koneksi, $show_user);
	$view_user=mysqli_fetch_row($hasil_user);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>
	<h1>Pengguna</h1>
	<form name="form1" method="post" action="updatehonor.php">
	  <table border="0" class="table-form">
        <input name="id" type="hidden" value="<?php print($view_user[0]);?>" />
        <tr>
          <td>Nama Lengkap</td>
          <td><input name="nama" type="text" value="<?php print($view_user[1]);?>" /></td>
        </tr>
        <tr>
          <td>Pangkat</td>
          <td><input name="pangkat" type="text" value="<?php print($view_user[2]);?>" /></td>
        </tr>
        <tr>
          <td>NIY</td>
          <td><input name="niy" type="text" value="<?php print($view_user[3]);?>" /></td>
        </tr>
        <tr>
          <td>Jabatan</td>
          <td><input name="jabatan" type="text" value="<?php print($view_user[4]);?>" /></td>
        </tr>
        <tr>
          <td>Golongan</td>
          <td><input name="golongan" type="text" value="<?php print($view_user[5]);?>" /></td>
        </tr>
        <tr>
          <td>Status</td>
          <td><input name="status" type="text" value="<?php print($view_user[6]);?>" /></td>
        </tr>
        <tr>
          <td>Gaji Pokok</td>
          <td><input name="gaji_pokok" type="text" value="<?php print($view_user[7]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Tunjangan Jabatan</td>
          <td><input name="tunjangan_jabatan" type="text" value="<?php print($view_user[8]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Tunjangan Masa Kerja</td>
          <td><input name="tunjangan_masa_kerja" type="text" value="<?php print($view_user[9]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Insentif Kehadiran</td>
          <td><input name="insentif_kehadiran" type="text" value="<?php print($view_user[10]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Lain-lain / Tugas Tambah</td>
          <td><input name="lain_lain" type="text" value="<?php print($view_user[11]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
        <tr>
          <td>Tunjangan Kesehatan</td>
          <td><input name="tunjangan_kesehatan" type="text" value="<?php print($view_user[12]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
		<tr>
          <td>Potongan Insentif Kehadiran</td>
          <td><input name="potongan_kehadiran" type="text" value="<?php print($view_user[13]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
		<tr>
          <td>Potongan Cicilan Pinjaman</td>
          <td><input name="potongan_cicilan" type="text" value="<?php print($view_user[14]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;"/></td>
        </tr>
		<tr>
          <td>Potongan Asuransi</td>
          <td><input name="potongan_asuransi" type="text" value="<?php print($view_user[15]);?>" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" /></td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" />
		  <a href='honor.php'><input type="button" name="Submit" value="Back" class="button" /></a></td>
        </tr>
      </table>      
      
      </form>
    <p>&nbsp;</p></td>
  </div>
 </div>
 <?php
	include "menu.php";
?>