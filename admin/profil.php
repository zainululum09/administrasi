<?php
	include "header.php";
	$show_profil="SELECT * FROM profil WHERE id=1";
	$hasil_profil=mysqli_query($koneksi, $show_profil);
	$view_profil=mysqli_fetch_row($hasil_profil);
	error_reporting(0);
?>
<div id="content">
	<div id="subcontent-wide">
    <div class="subcontent-element">
	<p>&nbsp;</p>      
	<h1>PROFIL SEKOLAH</h1>
      <form name="form1" method="post" enctype="multipart/form-data" action="">
	  <table border="0" class="table-form">
        <tr>
          <td>Nama Sekolah</td>
          <td><input name="nama" type="text" value="<?php print($view_profil[1]);?>"/></td>
        </tr>
		<?php if(!empty($view_profil[2])){ ?>
		<tr>
          <td>Logo</td>
          <td><img src='../image/<?php print($view_profil[2]);?>' width=400 height=100> <br /><input name="fupload" type="file" /></td>
        </tr>
				<?php }else{ ?>
		<tr>
          <td>Logo</td>
          <td><input name="fupload" type="file" /></td>
        </tr>
				<?php } ?>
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
			function Uploadfoto($fupload_name){
				//direktori gambar
				  $vdir_upload = "../image/";
				  $vfile_upload = $vdir_upload . $fupload_name;
				  //Simpan gambar dalam ukuran sebenarnya
				  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
			}
			$nama=$_POST['nama'];
		
			$lokasi_file = $_FILES['fupload']['tmp_name'];
			$nama_file   = $_FILES['fupload']['name'];
			$acak           = rand(000000,999999);
			$nama_file_unik = $acak.$nama_file; 
				
			Uploadfoto($nama_file_unik);
			if (!empty($lokasi_file))
			{
				Uploadfoto($nama_file_unik);
				$edit_profil="UPDATE profil SET nama_sekolah='$nama', logo='$nama_file_unik' WHERE id=1";
				mysqli_query($koneksi, $edit_profil);
			}
			else
			{    
				$edit_profil="UPDATE profil SET nama_sekolah='$nama' WHERE id=1";
				mysqli_query($koneksi, $edit_profil);
			}
			
			header("Location:./profil.php");
		}
	
		
		?>
    </div>
</div>
<?php
	include "menu.php";
?>