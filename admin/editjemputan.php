<?php
	include "header.php";
	include "connect.php";
	$id=$_GET['id'];
	$show_user="SELECT * FROM mobil_jemputan WHERE id='$id'";
	$hasil_user=mysqli_query($koneksi, $show_user);
	$view_user=mysqli_fetch_row($hasil_user);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>
	<h1>Jemputan</h1>
	<form name="form1" method="post" action="updatejemputan.php">
	  <table border="0" class="table-form">
	  	<input name="id" type="hidden" readonly value="<?php print($view_user[0]);?>" />
       <tr>
          <td>Nama Lengkap</td>
          <td><input name="nama" type="text" value="<?php print($view_user[1]);?>" /></td>
        </tr>
        <tr>
          <td>Status</td>
          <td><?php
					if ($view_user[2]=='aktif'){
					echo "<input type=radio name='status' value='aktif' checked>aktif 
						  <input type=radio name='status' value='non-aktif'> non-aktif";
					}
					else{
						echo "<input type=radio name='status' value='aktif'>aktif
						  <input type=radio name='kelamin' value='non-aktif' checked> non-aktif";
					}
			  ?>
		  </td>
    </tr>
		 
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" />
		  <a href='jemputan.php'><input type="button" value="Batal" class="button" /></a></td>
        </tr>
      </table>      
      
      </form>
    <p>&nbsp;</p></td>
  </div>
 </div>
 <?php
	include "menu.php";
?>