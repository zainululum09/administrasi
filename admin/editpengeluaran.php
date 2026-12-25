<?php
	include "header.php";
	include "connect.php";
	$id=$_GET['id'];
	$show_nilai="SELECT * FROM pengeluaran where id_keluar='$id'";
	$hasil_nilai=mysqli_query($koneksi, $show_nilai);
	$view_nilai=mysqli_fetch_array($hasil_nilai);
	
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>FORM EDIT PENGELUARAN</h1>
      <form name="form1" method="post" action="updatepengeluaran.php" enctype="multipart/form-data">
	  <table border="0" class="table-form">
	  <input name="id" type="hidden" value="<?php print($view_nilai['id_keluar']);?>"/>
	  <input name="jenis_byr" type="hidden" value="<?php print($view_nilai['jenis']);?>"/>
        <tr>
          <td>Id Keluar</td>
          <td><?php print($id);?></td>
        </tr>
		<tr>
			 <td>Jenis Pengeluaran</td>
			 <td>
			<?php 
				$jenisba = "select * from jenis_keluar where id='$view_nilai[jenis]'";
				$hasil_jenis = mysqli_query($koneksi, $jenisba);
				$pilih_jenis=mysqli_fetch_array($hasil_jenis);
				$jenist=$pilih_jenis['nama'];
				print($jenist);
			?>
			<input name="jeniss" type="hidden"  value="<?php print($jenist);?>"/>
			 </td>
		</tr>
		<tr>
          <td>Nominal</td>
          <td><input name="nominal" type="text" id="nominal" onKeypress="if(event.keyCode < 48 || event.keyCode > 57) event.returnValue = false;" value="<?php print($view_nilai['bayar']);?>" required/>
		  </td>
        </tr>	
		<tr>
          <td>Keterangan</td>
          <td>
			<textarea name="ket" rows="3" cols="22"><?php print($view_nilai['keterangan']);?></textarea>
		  </td>
        </tr>
		<tr>
          <td>Tanggal keluar</td>
          <td><input name="tanggal" type="date" value="<?php print($view_nilai['tglupdate']);?>" required/>
		  </td>
        </tr>
		<tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" /></td>
        </tr>
      </table>      
      
      </form>
	  <br/>
	  <a href="pengeluaran.php"><input type="submit" value="Batal" class="button" /></a>
      <p>&nbsp;</p>
	</div>
</div>
<?php
	include "menu.php"
?>