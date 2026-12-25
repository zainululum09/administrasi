<?php
	include "header.php";
	$show_profil="SELECT * FROM profil WHERE id=2";
	$hasil_profil=mysqli_query($koneksi, $show_profil);
	$view_profil=mysqli_fetch_row($hasil_profil);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>KOP SURAT</h1>
      <form name="form1" method="post" enctype="multipart/form-data" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>Baris ke-1</td>
          <td><input name="baris1" type="text" style="width: 500px;" value="<?php print($view_profil[1]);?>"/></td>
        </tr>
		<tr>
          <td>Baris ke-2</td>
          <td><input name="baris2" type="text" style="width: 500px;" value="<?php print($view_profil[2]);?>"/></td>
        </tr>
		<tr>
          <td>Baris ke-3</td>
          <td><input name="baris3" type="text" style="width: 500px;" value="<?php print($view_profil[3]);?>"/></td>
        </tr>
		 <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="Submit" value="Edit" class="button" /></td>
        </tr>
      </table>      
      
      </form>
      <p>&nbsp;</p>
	<?php
			
		//if(isset($user,$password)){
		if (isset($_POST['Submit'])) {
			$baris1=$_POST['baris1'];
			$baris2=$_POST['baris2'];
			$baris3=$_POST['baris3'];
		
			$edit_profil="UPDATE profil SET nama_sekolah='$baris1', logo='$baris2', ket='$baris3' WHERE id=2";
			mysqli_query($koneksi, $edit_profil);
			
			header("Location:./kop.php");
		}
	
		
		?>
    </div>
</div>
<?php
	include "menu.php";
?>